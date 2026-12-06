{{-- Round badge ring for the signed-in member's own circular photo — same tiers as the
     mobile app's profile ring (profile_view.dart): blue "verified" when identity is
     verified, gold "trusted" when the Trust Badge is earned, pink "basic" otherwise.
     Usage: @include(open) <img ...> @include('frontend.member.partials.badge_ring_close') --}}
@php
    $brUser = $ringUser ?? auth()->user();
    $brMember = $brUser?->member;
    $brTier = app(\App\Services\BadgeService::class)->isVerified($brMember)
        ? 'verified'
        : (($brMember?->trust_badge ?? false) ? 'trusted' : 'basic');
@endphp
<span class="hm-badge-ring hm-badge-ring--{{ $brTier }}">
