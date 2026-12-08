{{-- Compact card used by both Dashboard and Matched Profiles, with the same
     reference-based density, all existing actions and role-specific colors. --}}
@php
    $cardMember = $person->member;
    $cardAddress = $person->addresses->firstWhere('type', 'present');
    $cardAge = $cardMember?->birthday ? \Carbon\Carbon::parse($cardMember->birthday)->age : null;
    $cardReligion = $person->spiritual_backgrounds?->religion?->name;
    $cardEducation = $person->education->last()?->degree;
    $cardVerified = app(\App\Services\BadgeService::class)->isVerified($cardMember);
    $cardOnline = \Illuminate\Support\Facades\Cache::has('user-is-online-' . $person->id);
    $cardMatchPercentage = max(0, min(100, round((float) $match->match_percentage)));
    $matchActions = \App\Support\MemberMatchCardActions::between(auth()->user(), $person);
@endphp
<article class="{{ $cardContext === 'dashboard' ? 'hm-dash26-person' : 'hm-four-profile hm-matched-card' }} hm-unified-profile-card">
    <a href="{{ $detailUrl }}" class="{{ $cardContext === 'dashboard' ? 'hm-dash26-photo' : 'hm-four-photo' }}" aria-label="View {{ $person->first_name }} profile">
        <img src="{{ $photo }}" onerror="this.onerror=null;this.src='{{ $fallback }}'" loading="lazy" alt="{{ $person->first_name }} profile">
        @include('frontend.member.partials.badge_frame', ['person' => $person])
        <span class="hm-card-presence {{ $cardOnline ? 'is-online' : 'is-offline' }}" title="{{ $cardOnline ? 'Online now' : 'Not currently online' }}" aria-label="{{ $cardOnline ? 'Online now' : 'Not currently online' }}"></span>
        <b class="hm-card-match hm-card-match--v2"><i class="las la-heart" aria-hidden="true"></i>{{ $cardMatchPercentage }}%<small>Match</small></b>
        @if($cardVerified)
            <span class="hm-card-verified"><i class="las la-check-circle" aria-hidden="true"></i> Verified</span>
        @endif
    </a>
    <div class="hm-card-body hm-card-body--v2">
        <div class="hm-card-headline">
            <strong class="hm-card-name">{{ trim($person->first_name.' '.$person->last_name) }}</strong>
            @if($cardVerified)<i class="las la-check-circle hm-card-name-tick" title="Verified" aria-hidden="true"></i>@endif
        </div>
        <div class="hm-card-chips">
            @if($cardAge)<span><i class="las la-birthday-cake" aria-hidden="true"></i>{{ $cardAge }} yrs</span>@endif
            @if($cardReligion)<span><i class="las la-moon" aria-hidden="true"></i>{{ $cardReligion }}</span>@endif
            @if($cardAddress?->city?->name)<span><i class="las la-map-marker" aria-hidden="true"></i>{{ $cardAddress->city->name }}</span>@endif
        </div>
        <dl class="hm-card-facts">
            <div><dt><i class="las la-briefcase" aria-hidden="true"></i></dt><dd>{{ $cardMember?->job_title ?: 'Profession not shared' }}</dd></div>
            <div><dt><i class="las la-graduation-cap" aria-hidden="true"></i></dt><dd>{{ $cardEducation ?: 'Education not shared' }}</dd></div>
        </dl>
        @include('frontend.member.partials.match_actions', ['person' => $person, 'detailUrl' => $detailUrl, 'matchActions' => $matchActions])
    </div>
</article>
