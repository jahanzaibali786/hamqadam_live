<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Profile;

use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Requests\Api\V1\Profile\UpdatePrivacyRequest;
use App\Http\Requests\Api\V1\Profile\UpdateProfileRequest;
use App\Http\Requests\Api\V1\Profile\UpdateVisibilityRequest;
use App\Http\Resources\Api\V1\Profile\ProfilePrivacyResource;
use App\Http\Resources\Api\V1\Profile\ProfileResource;
use App\Http\Resources\Api\V1\Search\SearchProfileResource;
use App\Models\AiVerificationAttempt;
use App\Models\ProfileVerificationRequest;
use App\Models\ProfileMatch;
use App\Models\User;
use App\Services\Api\V1\Matching\CompatibilityScoringService;
use App\Services\Api\V1\Matching\MatchmakingIntegrationService;
use App\Services\Api\V1\Profile\ProfileService;
use App\Services\Api\V1\Profile\ProfileViewService;
use App\Services\Api\V1\Profile\TrustChecklist;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProfileController extends ApiController
{    public function __construct(
        private readonly ProfileService $profiles,
        private readonly CompatibilityScoringService $compatibility,
        private readonly MatchmakingIntegrationService $sidecar,
        private readonly ProfileViewService $profileViews,
    )
    {
    }

    public function show(Request $request): JsonResponse
    {
        return $this->success(new ProfileResource($this->profiles->getProfile($request->user())));
    }

    public function update(UpdateProfileRequest $request): JsonResponse
    {
        $profile = $this->profiles->updateProfile($request->user(), $request->validated());

        return $this->success(new ProfileResource($profile), 'Profile updated successfully.');
    }

    public function updatePrivacy(UpdatePrivacyRequest $request): JsonResponse
    {
        $privacy = $this->profiles->updatePrivacy($request->user(), $request->validated());

        return $this->success(new ProfilePrivacyResource($privacy), 'Privacy settings updated successfully.');
    }

    public function updateVisibility(UpdateVisibilityRequest $request): JsonResponse
    {
        $profile = $this->profiles->updateVisibility($request->user(), (bool) $request->boolean('hide_profile'));

        return $this->success(new ProfileResource($profile), 'Profile visibility updated successfully.');
    }

    public function deactivate(Request $request): JsonResponse
    {
        $this->profiles->deactivate($request->user());

        return $this->success(message: 'Profile deactivated successfully.');
    }

    public function publicProfile(Request $request, int $profile): JsonResponse
    {
        $result = $this->profileViews->view($request->user(), $profile);

        return $this->success(
            new SearchProfileResource($result['profile']),
            'Profile fetched successfully.',
            200,
            [
                'profile_view' => [
                    'consumed' => $result['consumed'],
                    'already_viewed' => $result['already_viewed'],
                    'remaining_profile_viewer_view' => $result['remaining_profile_viewer_view'],
                    'package_validity' => $result['package_validity'],
                    'is_active' => $result['is_active'],
                ],
            ]
        );
    }

    public function trust(Request $request, int $profile): JsonResponse
    {
        // Lightweight card for the Discover blue-tick tap. Reads the SAME
        // records the identity-verification flows read, but deliberately does
        // NOT go through ProfileViewService::view — no coin is consumed just
        // for glancing at someone's verification badges.
        $candidate = User::query()
            ->with(['member'])
            ->where('user_type', 'member')
            ->where('blocked', 0)
            ->where('deactivated', 0)
            ->whereKey($profile)
            ->firstOrFail();

        $latestAttempt = AiVerificationAttempt::where('user_id', $candidate->id)
            ->orderByDesc('id')
            ->first();
        $verificationRequest = ProfileVerificationRequest::with('documents')
            ->where('user_id', $candidate->id)
            ->orderByDesc('id')
            ->first();

        return $this->success([
            'user_id' => $candidate->id,
            'name' => trim(($candidate->first_name ?? '').' '.($candidate->last_name ?? '')),
            'photo' => $candidate->photo ? uploaded_asset($candidate->photo) : null,
            // Overall verdict for the sheet's "✓ Verified Profile" header —
            // true only when the identity check itself passed.
            'identity_verified' => ($candidate->member?->verification_status === 'verified')
                || ($candidate->member?->ai_verification_status === 'approved'),
            // QA-required "Last verified: [Date]" line. The newest of the
            // moderator approval and the AI approval stamps; null hides the row.
            'last_verified_at' => optional(
                collect([
                    $candidate->member?->verification_badge_earned_at,
                    $candidate->member?->ai_verified_at,
                ])->filter()->max()
            )?->toISOString(),
            'checks' => TrustChecklist::compute($candidate->member, $candidate, $latestAttempt, $verificationRequest),
        ]);
    }

    public function compatibility(Request $request, int $profile): JsonResponse
    {
        // The same weighted partner-preference score the Discover card and the
        // AI Top 5 were ranked by, so the number never changes between screens.
        $scorer = app(\App\Services\Api\V1\Matching\PreferenceMatchService::class);
        $viewer = $request->user()->loadMissing(\App\Services\Api\V1\Matching\PreferenceMatchService::RELATIONS);
        $candidate = User::with(\App\Services\Api\V1\Matching\PreferenceMatchService::RELATIONS)
            ->where('user_type', 'member')
            ->whereKey($profile)
            ->firstOrFail();

        return $this->success([
            'profile_id' => $candidate->id,
            ...$scorer->forApi($scorer->scorePair($viewer, $candidate)),
            'calculated_at' => now()->toISOString(),
            'source' => 'partner_preferences',
        ], 'Compatibility fetched successfully.');
    }
}
