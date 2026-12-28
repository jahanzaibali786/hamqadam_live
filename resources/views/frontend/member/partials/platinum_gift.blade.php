@php($gift = app(\App\Services\Api\V1\Rewards\PlatinumGiftService::class)->status(auth()->user()))
@error('platinum_gift')<div class="alert alert-danger">{{ $message }}</div>@enderror
@if($gift['available'])
<section id="platinum-gift" class="hm-ref26-card" style="display:flex;flex-wrap:wrap;align-items:center;gap:16px;padding:18px;margin-bottom:16px">
 <i class="las la-gift" style="font-size:38px;color:#9f1239"></i>
 <div style="flex:1 1 240px">
 @if($gift['claimed'])
  <h2 style="font-size:17px;margin:0 0 4px">{{ translate('Your free Platinum package is active') }}</h2>
  <p style="margin:0">{{ translate('Valid until') }} {{ \Carbon\Carbon::parse($gift['expires_at'])->format('d M Y') }}</p>
 @else
  <h2 style="font-size:17px;margin:0 0 4px">{{ translate('Free Platinum package for you') }}</h2>
  <p style="margin:0">{{ $gift['package']['validity_days'] }} {{ translate('days') }} · {{ $gift['package']['coins'] }} {{ translate('coins') }} · {{ $gift['package']['contact_views'] }} {{ translate('contact views') }}</p>
  <small>{{ translate('First') }} {{ number_format($gift['limit']) }} {{ translate('members only') }} · {{ number_format($gift['remaining']) }} {{ translate('left') }}</small>
 @endif
 </div>
 @if($gift['claimable'])
  <form method="POST" action="{{ route('member.platinum_gift.claim') }}" onsubmit="this.querySelector('button').disabled=true">@csrf<button type="submit" class="hm-ref26-primary">{{ translate('Claim free Platinum') }}</button></form>
 @elseif(!$gift['claimed'])
  <a class="hm-ref26-primary" href="{{ route('member.verification') }}">{{ translate('Verify profile to unlock') }}</a>
 @endif
</section>
@endif
