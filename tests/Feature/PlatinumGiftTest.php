<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Member;
use App\Models\Package;
use App\Models\PackagePayment;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/** Needs a migrated database: DB_CONNECTION=mysql DB_DATABASE=<test db> php artisan test --filter=PlatinumGift */
class PlatinumGiftTest extends TestCase
{
    use DatabaseTransactions;

    private Package $platinum;

    protected function setUp(): void
    {
        parent::setUp();
        if (! Schema::hasTable('packages') || ! Schema::hasTable('package_payments')) {
            $this->markTestSkipped('Requires the application schema.');
        }

        // No real email or push leaves the test run.
        Notification::fake();
        Http::preventStrayRequests();
        config(['platinum_gift' => ['enabled' => true, 'limit' => 500, 'registered_from' => now()->subDay()->toDateString(), 'package_id' => null]]);
        PackagePayment::withTrashed()->where('payment_method', 'platinum_gift')->forceDelete();

        $this->platinum = new Package();
        $this->platinum->forceFill([
            'name' => 'Platinum', 'price' => 2000, 'active' => 1, 'validity' => 30,
            'express_interest' => 100, 'photo_gallery' => 10, 'contact' => 20,
            'profile_viewers_view' => 30, 'profile_image_view' => 5, 'gallery_image_view' => 5,
        ])->save();
    }

    private function member(bool $verified = false, array $user = []): User
    {
        $u = new User();
        $u->forceFill($user + [
            'first_name' => 'Gift', 'last_name' => 'Tester', 'email' => uniqid('gift') . '@example.test',
            'password' => bcrypt('x'), 'user_type' => 'member', 'approved' => 1, 'membership' => 1,
            'code' => uniqid(), 'email_verified_at' => now(),
        ])->save();
        $m = new Member();
        $m->forceFill([
            'user_id' => $u->id, 'gender' => 1, 'remaining_interest' => 5,
            'verification_status' => $verified ? 'verified' : 'submitted',
        ])->save();

        return $u->fresh(['member']);
    }

    private function claim(User $user)
    {
        return $this->actingAs($user, 'sanctum')->postJson('/api/v1/rewards/platinum-gift/claim');
    }

    private function offers(User $user): int
    {
        return DB::table('notifications')->where('notifiable_id', $user->id)->where('type', 'platinum_package_offer')->count();
    }

    public function test_unverified_member_sees_the_offer_but_cannot_claim(): void
    {
        $user = $this->member();
        $this->actingAs($user, 'sanctum')->getJson('/api/v1/rewards/platinum-gift')
            ->assertOk()->assertJsonPath('data.available', true)->assertJsonPath('data.claimable', false);
        $this->claim($user)->assertStatus(403);
        $this->assertSame(0, $this->offers($user));
    }

    public function test_verification_notifies_once_and_claim_activates_platinum_once(): void
    {
        $user = $this->member();
        $user->member->forceFill(['verification_status' => 'verified'])->save();
        $this->assertSame(1, $this->offers($user), 'A brand-new member gets the offer on the first verification.');
        $user->member->forceFill(['ai_verification_status' => 'approved'])->save();
        $this->assertSame(1, $this->offers($user));

        $this->claim($user->fresh(['member']))->assertOk()
            ->assertJsonPath('data.claimed', true)->assertJsonPath('data.remaining', 499);

        $member = Member::where('user_id', $user->id)->first();
        $this->assertSame((int) $this->platinum->id, (int) $member->current_package_id);
        $this->assertSame(105, (int) $member->remaining_interest);
        $this->assertSame(now()->addDays(30)->toDateString(), substr((string) $member->package_validity, 0, 10));
        $this->assertSame(2, (int) User::find($user->id)->membership);

        $this->claim($user->fresh(['member']))->assertStatus(409);
        $this->assertSame(105, (int) $member->fresh()->remaining_interest);
        $this->assertSame(1, PackagePayment::where('user_id', $user->id)->where('payment_method', 'platinum_gift')->count());
    }

    public function test_offer_closes_when_every_slot_is_claimed(): void
    {
        config(['platinum_gift.limit' => 1]);
        $this->claim($this->member(true))->assertOk();

        $late = $this->member();
        $late->member->forceFill(['verification_status' => 'verified'])->save();
        $this->assertSame(0, $this->offers($late));
        $this->claim($late->fresh(['member']))->assertStatus(409);
    }

    public function test_members_registered_before_the_offer_are_excluded(): void
    {
        $old = $this->member(true, ['created_at' => now()->subYear()]);
        $this->actingAs($old, 'sanctum')->getJson('/api/v1/rewards/platinum-gift')->assertJsonPath('data.available', false);
        $this->claim($old)->assertStatus(403);
    }

    public function test_website_card_and_claim_button(): void
    {
        $user = $this->member(true);
        $this->actingAs($user);
        $card = fn () => view('frontend.member.partials.platinum_gift', ['errors' => new \Illuminate\Support\ViewErrorBag()])->render();
        $this->assertStringContainsString('Claim free Platinum', $card());

        $this->post(route('member.platinum_gift.claim'))->assertRedirect(route('dashboard') . '#platinum-gift')->assertSessionHas('success');
        $this->actingAs($user->fresh(['member']));
        $this->assertStringContainsString('package is active', $card());
    }
}
