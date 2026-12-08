{{-- Discover-card badges, same rules as the mobile app (BadgeFrame + discover_view):
     - frame: blue "verified" for identity-verified members, pink "basic" for everyone else
       (verified = verification_status 'verified' OR ai_verification_status 'approved')
     - blue check icon top-left, verified members only
     - extra-photos pill bottom-left: gallery photos beyond the profile photo, hidden at 0
     Include inside the photo's link/container, right after the <img>. --}}
@php
    $bfMember = $person->member ?? null;
    $bfVerified = app(\App\Services\BadgeService::class)->isVerified($bfMember);
    $bfGallery = $bfMember?->private_gallery;
    if (is_string($bfGallery)) { $bfGallery = json_decode($bfGallery, true); }
    $bfExtra = is_array($bfGallery) ? count($bfGallery) : 0;
    $bfTier = $bfVerified ? 'verified' : 'basic';
@endphp
{{-- Photo frames removed from the website (2026-12-08): plain photo, badges only. --}}
@if($bfVerified)
    @php
        $bfAiOk = ($bfMember?->ai_verification_status ?? null) === 'approved';
        $bfDocOk = ($bfMember?->verification_status ?? null) === 'verified';
        $bfVerifiedAt = $bfMember?->ai_verified_at ?? ($bfMember?->verified_at ?? null);
        $bfVerifyData = [
            'name' => trim(($person->first_name ?? '').' '.($person->last_name ?? '')),
            'since' => $bfVerifiedAt ? \Carbon\Carbon::parse($bfVerifiedAt)->format('M Y') : null,
            'items' => [
                ['label' => 'Identity card (CNIC)', 'ok' => $bfAiOk || $bfDocOk],
                ['label' => 'Live selfie & face match', 'ok' => $bfAiOk || $bfDocOk],
                ['label' => 'Profile reviewed by HamQadam', 'ok' => (bool) ($person->approved ?? false)],
                ['label' => 'Email address', 'ok' => ! empty($person->email_verified_at)],
            ],
        ];
    @endphp
    <button type="button" class="hm-badge-verified-icon hm-verify-trigger" data-verify="{{ json_encode($bfVerifyData) }}"
            title="{{ translate('See what is verified') }}" aria-haspopup="dialog">
        <i class="las la-check" aria-hidden="true"></i><span class="sr-only">{{ translate('Verified — see details') }}</span>
    </button>
@endif
@if($bfExtra > 0)
    <span class="hm-badge-photos" title="{{ $bfExtra }} {{ translate('more photos') }}"><i class="las la-images" aria-hidden="true"></i>{{ $bfExtra }}</span>
@endif
