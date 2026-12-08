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
    <span class="hm-badge-verified-icon" title="{{ translate('Identity verified') }}"><i class="las la-check" aria-hidden="true"></i><span class="sr-only">{{ translate('Verified') }}</span></span>
@endif
@if($bfExtra > 0)
    <span class="hm-badge-photos" title="{{ $bfExtra }} {{ translate('more photos') }}"><i class="las la-images" aria-hidden="true"></i>{{ $bfExtra }}</span>
@endif
