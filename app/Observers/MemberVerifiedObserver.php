<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\Member;
use App\Models\User;
use App\Services\Api\V1\Rewards\PlatinumGiftService;
use Illuminate\Contracts\Events\ShouldHandleEventsAfterCommit;
use Illuminate\Support\Facades\Log;

/** Offers the Platinum gift whichever path (admin, API moderator, AI) verified the member. */
final class MemberVerifiedObserver implements ShouldHandleEventsAfterCommit
{
    public function updated(Member $member): void
    {
        if (! $member->wasChanged(['verification_status', 'ai_verification_status'])) {
            return;
        }

        try {
            $user = User::with('member')->find($member->user_id);
            if ($user) {
                app(PlatinumGiftService::class)->notifyIfClaimable($user);
            }
        } catch (\Throwable $e) {
            // A promotion must never break the verification itself.
            Log::warning('Platinum gift notification failed.', ['user_id' => $member->user_id, 'error' => $e->getMessage()]);
        }
    }
}
