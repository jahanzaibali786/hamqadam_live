@php
    $referenceFooterPhone = get_setting('header_helpline_no') ?: '+92 307 5298715';
    $referenceFooterEmail = get_setting('footer_email') ?: 'info@hamqadam.com';
    $referenceFooterAddress = get_setting('footer_address') ?: 'Office # 2B, Jamshed Market, Pakistani Bazar, Baghbanpura, Lahore, Pakistan';
    $referenceSiteName = get_setting('website_name') ?: 'Hamqadam';
    $unseen_notification = 0;
    $unseen_chat_thread_count = 0;
@endphp

<footer class="hq-reference-footer mt-auto">
    <div class="container">
        <div class="hq-footer-grid">
            <div class="hq-footer-about">
                <a href="{{ route('home') }}" class="hq-footer-brand">
                    <span class="hq-footer-brand-mark"><img src="{{ static_asset('assets/img/hamqadam-double-heart.svg') }}?v=20261023" alt="" aria-hidden="true"></span>{{ $referenceSiteName }}
                </a>
                <p>{{ get_setting('about_us_description') ? strip_tags(get_setting('about_us_description')) : translate('Find Your Perfect Partner With Trust & Care. Hamqadam is a dignified, secure matrimonial platform committed to verified profiles, family respect, and lasting lifelong unions.') }}</p>
                @php
                    // Use standard Blade loops; the inline destructuring/one-line
                    // @php syntax formerly produced an unclosed compiled directive.
                    $footerSocialLinks = [
                        ['setting' => 'hq_social_facebook', 'label' => 'Facebook', 'icon' => 'lab la-facebook-f'],
                        ['setting' => 'hq_social_instagram', 'label' => 'Instagram', 'icon' => 'lab la-instagram'],
                        ['setting' => 'hq_social_tiktok', 'label' => 'TikTok', 'icon' => 'tiktok', 'default' => 'https://www.tiktok.com/@hamqadam_app'],
                        ['setting' => 'hq_social_x', 'label' => 'X', 'icon' => 'lab la-twitter'],
                        ['setting' => 'hq_app_store_url', 'label' => 'Apple App Store', 'icon' => 'lab la-apple'],
                        ['setting' => 'hq_play_store_url', 'label' => 'Google Play Store', 'icon' => 'lab la-google-play'],
                    ];
                @endphp
                <div class="hq-footer-social" aria-label="Social media and mobile applications" style="display:flex;flex-wrap:wrap;gap:10px;margin:14px 0">
                    @foreach ($footerSocialLinks as $footerSocialLink)
                        @php
                            $socialUrl = trim((string) (get_setting($footerSocialLink['setting']) ?: ($footerSocialLink['default'] ?? '')));
                            $isValidSocialUrl = filter_var($socialUrl, FILTER_VALIDATE_URL)
                                && strtolower((string) parse_url($socialUrl, PHP_URL_SCHEME)) === 'https';
                        @endphp
                        @if ($isValidSocialUrl)
                            <a href="{{ $socialUrl }}" target="_blank" rel="noopener noreferrer"
                               aria-label="{{ $footerSocialLink['label'] }}" title="{{ $footerSocialLink['label'] }}"
                               style="display:inline-flex;align-items:center;justify-content:center;width:38px;height:38px;border:1px solid #a84469;border-radius:50%;color:#a84469">
                                @if ($footerSocialLink['icon'] === 'tiktok')
                                    {{-- Line Awesome has no TikTok glyph --}}
                                    <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M16.6 5.82A4.28 4.28 0 0 1 15.54 3h-3.09v12.4a2.59 2.59 0 1 1-2.59-2.59c.27 0 .53.04.77.12V9.79a5.7 5.7 0 1 0 4.91 5.64V9.01a7.35 7.35 0 0 0 4.3 1.38V7.3a4.28 4.28 0 0 1-3.24-1.48z"/></svg>
                                @else
                                    <i class="{{ $footerSocialLink['icon'] }}" aria-hidden="true" style="font-size:20px"></i>
                                @endif
                            </a>
                        @endif
                    @endforeach
                </div>
                <div class="hq-footer-trust">
                    <span><i class="las la-shield-alt"></i>{{ get_setting('hq_footer_verified_label') ?: translate('100% Verified Profiles') }}</span>
                    <span><i class="las la-lock"></i>{{ get_setting('hq_footer_ssl_label') ?: translate('256-Bit SSL Protection') }}</span>
                </div>
            </div>

            <div>
                <h4>{{ get_setting('hq_footer_discovery_heading') ?: 'Discovery' }}</h4>
                @foreach(\App\Support\PublicNavigation::items('footer') as $item)
                  <a href="{{ \App\Support\PublicNavigation::link($item['url']) }}">{{ $item['label'] }}</a>
                @endforeach
            </div>

            <div>
                <h4>{{ get_setting('hq_footer_trust_heading') ?: translate('Trust & Safety') }}</h4>
                @foreach(\App\Support\PublicNavigation::items('footer_trust') as $item)
                  <a href="{{ \App\Support\PublicNavigation::link($item['url']) }}">{{ $item['label'] }}</a>
                @endforeach
            </div>

            <div class="hq-footer-assistance">
                <h4>{{ get_setting('hq_footer_assistance_heading') ?: translate('Assistance') }}</h4>
                <p>{{ get_setting('hq_footer_support_label') ?: translate('Direct Dedicated Support') }}</p>
                <a class="hq-footer-phone" href="tel:{{ preg_replace('/[^0-9+]/', '', $referenceFooterPhone) }}">
                    <i class="las la-phone mr-1"></i>{{ $referenceFooterPhone }}
                </a>
                <a class="hq-footer-email" href="mailto:{{ $referenceFooterEmail }}"><i class="las la-envelope"></i><span>{{ $referenceFooterEmail }}</span></a>
                <div class="mt-2 text-muted fs-12">
                    <i class="las la-map-marker mr-1"></i>{{ strip_tags($referenceFooterAddress) }}
                </div>
                <small class="d-block mt-2">{{ get_setting('hq_footer_assistance_note') ?: translate('Available 24/7 for Family Consultations') }}</small>
            </div>
        </div>

        <div class="hq-footer-bottom">
            <span></span>
            <div>
                @foreach(\App\Support\PublicNavigation::items('footer_bottom') as $item)
                  <a href="{{ \App\Support\PublicNavigation::link($item['url']) }}">{{ $item['label'] }}</a>
                @endforeach
            </div>
        </div>
        {{-- Fixed company & policy line (payment-gateway checklist): always shown, whatever the admin menu holds. --}}
        <div class="hq-footer-legal" style="border-top:1px solid rgba(155,98,122,.18);margin-top:14px;padding:14px 0 6px;font-size:13px;line-height:1.9;text-align:center">
            <div>Hamqadam App (Private) Limited (SECP CUIN 0354378 · NTN J858270) · Office # 2B, Jamshed Market, Pakistani Bazar, Baghbanpura, Lahore, Pakistan · <a href="tel:+923075298715">0307-5298715</a> · <a href="mailto:info@hamqadam.com">info@hamqadam.com</a></div>
            <div>
                <a href="{{ url('/about-us') }}">About Us</a> ·
                <a href="{{ url('/our-team') }}">Our Team</a> ·
                <a href="{{ url('/contact-us') }}">Contact Us</a> ·
                <a href="{{ url('/terms-conditions') }}">Terms &amp; Conditions</a> ·
                <a href="{{ url('/privacy-policy') }}">Privacy Policy</a> ·
                <a href="{{ url('/refund-policy') }}">Refund Policy</a> ·
                <a href="{{ url('/complaints-policy') }}">Complaints</a> ·
                <a href="{{ url('/delivery-cancellation-policy') }}">Delivery &amp; Cancellation</a> ·
                <a href="{{ url('/packages') }}">Packages &amp; Prices</a>
            </div>
            <div style="margin-top:8px;opacity:.85">{{ get_setting('footer_copyright_text') ? strip_tags(get_setting('footer_copyright_text')) : '© ' . date('Y') . ' Hamqadam App (Private) Limited. All rights reserved.' }}</div>
        </div>
    </div>
</footer>

{{-- Navigation destinations require authentication. Guests do not see a fixed
     bottom navigation or its notification/message links. --}}
@auth
<div class="aiz-mobile-bottom-nav d-xl-none fixed-bottom bg-white shadow-lg border-top rounded-top" style="box-shadow: 0px -1px 10px rgb(0 0 0 / 15%)!important; ">
    <div class="row align-items-center gutters-5 text-center">
        <div class="col">
            <a href="{{ route('home') }}" class="text-reset d-block flex-grow-1 text-center py-2">
                <i class="las la-home fs-18 opacity-60 {{ areActiveRoutes(['home'],'opacity-100')}}"></i>
                <span class="d-block fs-10 opacity-60 {{ areActiveRoutes(['home'],'opacity-100 fw-600')}}">{{ translate('Home') }}</span>
            </a>
        </div>
        <div class="col">
            <a href="{{ route('frontend.notifications') }}" class="text-reset d-block flex-grow-1 text-center py-2">
                <span class="d-inline-block position-relative px-2">
                    <i class="las la-bell fs-18 opacity-60 {{ areActiveRoutes(['frontend.notifications'],'opacity-100')}}"></i>
                    @php
                        $unseen_notification = (Auth::check() && Auth::user()->user_type == 'member')
                            ? \App\Models\Notification::where('notifiable_id', Auth::user()->id)->whereNull('read_at')->count()
                            : 0;
                    @endphp
                    @if(isset($unseen_notification) && $unseen_notification > 0)
                        <span class="badge badge-sm badge-circle badge-primary position-absolute absolute-top-right">{{ $unseen_notification }}</span>
                    @endif
                </span>
                <span class="d-block fs-10 opacity-60 {{ areActiveRoutes(['frontend.notifications'],'opacity-100 fw-600')}}">{{ translate('Notifications') }}</span>
            </a>
        </div>
        <div class="col">
          <a href="{{ route('all.messages') }}" class="text-reset d-block flex-grow-1 text-center py-2 {{ areActiveRoutes(['all.messages'],'opacity-100')}}">
              <span class="d-inline-block position-relative px-2">
                  <i class="las la-comment-dots fs-18 opacity-60 {{ areActiveRoutes(['all.messages'],'opacity-100')}}"></i>
                    @php
                        $unseen_chat_thread_count = (Auth::check() && Auth::user()->user_type == 'member')
                            ? count(chat_threads())
                            : 0;
                    @endphp
                    <span class="badge badge-sm badge-circle badge-primary position-absolute absolute-top-right chat-footer-badge" @if($unseen_chat_thread_count <= 0) style="display:none" @endif>{{ $unseen_chat_thread_count }}</span>
              </span>
              <span class="d-block fs-10 opacity-60 {{ areActiveRoutes(['all.messages'],'opacity-100 fw-600')}}">{{ translate('Messages') }}</span>
          </a>
        </div>
        @if (Auth::check())
            @if(Auth::user()->user_type == 'member')
                <div class="col">
                    <a href="javascript:void(0)" class="text-reset d-block flex-grow-1 text-center py-2 mobile-side-nav-thumb" data-toggle="class-toggle" data-target=".aiz-mobile-side-nav">
                        <span class="d-block mx-auto mb-1 opacity-60">
                            <img src="{{ uploaded_asset(Auth::user()->photo)}}" class="rounded-circle size-20px" onerror="this.onerror=null;this.src='{{ static_asset('assets/img/avatar-place.png') }}';">
                        </span>
                        <span class="d-block fs-10 opacity-60">{{ translate('Account') }}</span>
                    </a>
                </div>
            @else
                <div class="col">
                    <a href="{{ route('admin.dashboard') }}" class="text-reset d-block flex-grow-1 text-center py-2">
                        <span class="d-block mx-auto mb-1 opacity-60">
                            <img src="{{ uploaded_asset(Auth::user()->photo)}}" class="rounded-circle size-20px" onerror="this.onerror=null;this.src='{{ static_asset('assets/img/avatar-place.png') }}';">
                        </span>
                        <span class="d-block fs-10 opacity-60">{{ translate('Account') }}</span>
                    </a>
                </div>
            @endif
        @else
            <div class="col">
                <a href="{{ route('login') }}" class="text-reset d-block flex-grow-1 text-center py-2">
                    <span class="d-block mx-auto mb-1 opacity-60 {{ areActiveRoutes(['login'],'opacity-100')}}">
                        <img src="{{ static_asset('assets/img/avatar-place.png') }}" class="rounded-circle size-20px">
                    </span>
                    <span class="d-block fs-10 opacity-60 {{ areActiveRoutes(['login'],'opacity-100 fw-600')}}">{{ translate('Account') }}</span>
                </a>
            </div>
        @endif
    </div>
</div>
@endauth

@if (Auth::check() && Auth::user()->user_type == 'member')
    <div class="aiz-mobile-side-nav collapse-sidebar-wrap sidebar-xl d-xl-none z-1035">
        <div class="overlay dark c-pointer overlay-fixed" data-toggle="class-toggle" data-target=".aiz-mobile-side-nav" data-same=".mobile-side-nav-thumb"></div>
        <div class="collapse-sidebar bg-white">
            @include('frontend.member.sidebar')
        </div>
    </div>
@endif
