@php
    $brUserC = $ringUser ?? auth()->user();
    $brMemberC = $brUserC?->member;
    $brTierC = app(\App\Services\BadgeService::class)->isVerified($brMemberC)
        ? 'verified'
        : (($brMemberC?->trust_badge ?? false) ? 'trusted' : 'basic');
@endphp
<img class="hm-badge-ring__art" src="{{ static_asset('assets/img/badges/ring_'.$brTierC.'.png') }}" alt="" aria-hidden="true"><i class="hm-badge-ring__glow" aria-hidden="true"></i></span>
