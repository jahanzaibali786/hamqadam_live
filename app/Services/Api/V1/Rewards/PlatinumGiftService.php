<?php

declare(strict_types=1);

namespace App\Services\Api\V1\Rewards;

use App\Enums\ApiErrorCode;
use App\Exceptions\ApiException;
use App\Models\Member;
use App\Models\Package;
use App\Models\PackagePayment;
use App\Models\PackageUsage;
use App\Models\User;
use App\Services\BadgeService;
use App\Services\NotificationHelper;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Free Platinum package for the first N verified new members.
 *
 * Each claim is a zero-amount `package_payments` row with its own payment
 * method. Those rows are both the once-per-account guard and the slot counter,
 * so no extra table is needed. A slot is taken when a member claims.
 */
class PlatinumGiftService
{
    public const METHOD = 'platinum_gift';

    public function __construct(private readonly BadgeService $badges)
    {
    }

    /** State the website card and the app both render from. */
    public function status(User $user): array
    {
        $package = $this->package();
        $claim = $this->claimOf((int) $user->id);
        $remaining = $this->remaining();
        $open = $package !== null && $remaining > 0 && $this->isInOffer($user);
        $verified = $this->badges->isVerified($user->member);

        return [
            // Nothing to show when the member is outside the offer or it is full.
            'available' => $claim !== null || $open,
            'eligible' => $open && $verified,
            'claimed' => $claim !== null,
            'claimable' => $claim === null && $open && $verified,
            'claimed_at' => $claim?->paid_at?->toISOString(),
            'expires_at' => $claim?->subscription_ends_at?->toISOString(),
            'limit' => $this->limit(),
            'remaining' => $remaining,
            'package' => $package === null ? null : [
                'id' => (int) $package->id,
                'name' => (string) $package->name,
                'price' => (float) $package->price,
                'validity_days' => (int) $package->validity,
                'coins' => (int) $package->express_interest,
                'contact_views' => (int) $package->contact,
                'profile_views' => (int) $package->profile_viewers_view,
                'gallery_uploads' => (int) $package->photo_gallery,
            ],
        ];
    }

    public function claim(User $user): array
    {
        $package = $this->package();
        if ($package === null || ! $this->isInOffer($user)) {
            throw new ApiException('This gift is not available for your account.', 403, ApiErrorCode::Forbidden->value);
        }

        DB::transaction(function () use ($user, $package): void {
            // Every claim locks the same package row, so claims run one at a
            // time: no double-tap credit and no 501st gift.
            Package::query()->whereKey($package->id)->lockForUpdate()->firstOrFail();

            if ($this->claimOf((int) $user->id) !== null) {
                throw new ApiException('You have already claimed your Platinum gift.', 409, ApiErrorCode::Conflict->value);
            }
            if ($this->remaining() <= 0) {
                throw new ApiException('All free Platinum packages have been claimed.', 409, ApiErrorCode::Conflict->value);
            }

            $member = Member::query()->where('user_id', $user->id)->lockForUpdate()->first();
            if (! $this->badges->isVerified($member)) {
                throw new ApiException('Your Platinum gift unlocks once your profile is verified.', 403, ApiErrorCode::Forbidden->value);
            }

            $this->activate($user, $member, $package);
        }, 3);

        NotificationHelper::event($user, 'subscription_activated', ['event_id' => self::METHOD]);

        return $this->status($user->fresh(['member']));
    }

    /** Tell a newly verified member the gift is waiting. Sent once per member. */
    public function notifyIfClaimable(User $user): void
    {
        $status = $this->status($user);
        if (! $status['claimable']) {
            return;
        }

        NotificationHelper::event($user, 'platinum_package_offer', [
            'event_id' => self::METHOD,
            'plan' => $status['package']['name'],
            'days' => $status['package']['validity_days'],
            'limit' => $status['limit'],
        ]);
    }

    private function activate(User $user, Member $member, Package $package): void
    {
        $endsAt = now()->addDays((int) $package->validity);

        // Never shorten time the member already paid for.
        $current = $member->package;
        if ($current && (float) $current->price > 0 && $member->package_validity) {
            $endsAt = $endsAt->max(Carbon::parse($member->package_validity));
        }

        $member->current_package_id = $package->id;
        foreach ([
            'remaining_interest' => 'express_interest',
            'remaining_photo_gallery' => 'photo_gallery',
            'remaining_contact_view' => 'contact',
            'remaining_profile_viewer_view' => 'profile_viewers_view',
            'remaining_profile_image_view' => 'profile_image_view',
            'remaining_gallery_image_view' => 'gallery_image_view',
        ] as $memberColumn => $packageColumn) {
            $member->{$memberColumn} = (int) $member->{$memberColumn} + (int) $package->{$packageColumn};
        }
        $member->auto_profile_match = $package->auto_profile_match;
        $member->auto_horoscope_profile_match = $package->auto_horoscope_profile_match;
        $member->package_validity = $endsAt->toDateString();
        $member->save();

        User::query()->whereKey($user->id)->update(['membership' => 2]);

        PackagePayment::create([
            'payment_code' => 'GIFT-' . now()->format('ymd-His') . '-' . random_int(1000, 9999),
            'user_id' => $user->id,
            'package_id' => $package->id,
            'payment_method' => self::METHOD,
            'payment_status' => 'Paid',
            'payment_details' => json_encode(['source' => self::METHOD]),
            'amount' => 0,
            'discount_amount' => (float) $package->price,
            'payable_amount' => 0,
            'currency' => 'PKR',
            'offline_payment' => 0,
            'gateway_status' => 'paid',
            'gateway_reference' => self::METHOD . ':' . $user->id,
            'paid_at' => now(),
            'subscription_ends_at' => $endsAt,
            'metadata' => ['activation_type' => self::METHOD, 'activation_status' => 'activated'],
        ]);

        PackageUsage::record(
            (int) $user->id,
            self::METHOD,
            'Free ' . $package->name . ' Gift',
            (int) $package->express_interest,
            Package::class,
            (int) $package->id,
            'Free ' . $package->name . ' package claimed.',
        );
    }

    private function package(): ?Package
    {
        $id = (int) config('platinum_gift.package_id');

        return Package::query()
            ->where('active', 1)
            ->when($id > 0, fn ($q) => $q->whereKey($id), fn ($q) => $q->where('name', 'Platinum'))
            ->latest('id')
            ->first();
    }

    private function isInOffer(User $user): bool
    {
        return (bool) config('platinum_gift.enabled')
            && $user->user_type === 'member'
            && $user->created_at !== null
            && $user->created_at->gte(Carbon::parse((string) config('platinum_gift.registered_from')));
    }

    private function limit(): int
    {
        return (int) config('platinum_gift.limit');
    }

    private function remaining(): int
    {
        // Trashed rows still count: a removed record must not reopen a slot.
        return max(0, $this->limit() - PackagePayment::withTrashed()->where('payment_method', self::METHOD)->count());
    }

    private function claimOf(int $userId): ?PackagePayment
    {
        return PackagePayment::withTrashed()
            ->where('user_id', $userId)
            ->where('payment_method', self::METHOD)
            ->first();
    }
}
