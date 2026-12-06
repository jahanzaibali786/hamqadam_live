@php
    $guardianLinks = \App\Models\FamilyGuardianLink::with(['profile.member.package'])
        ->where('guardian_user_id', Auth::id())
        ->where('status', 'approved')
        ->whereNull('revoked_at')
        ->whereNull('paused_at')
        ->get();
    $isDedicatedGuardian = \App\Models\FamilyGuardianLink::where('guardian_user_id', Auth::id())
        ->where('status', 'approved')
        ->whereNull('revoked_at')
        ->exists() && (Auth::user()->member == null || empty(Auth::user()->member->birthday));
    $firstManagedLink = $guardianLinks->first();
    $isPausedGuardian = $isDedicatedGuardian && $guardianLinks->isEmpty();
    $pausedLink = $isPausedGuardian ? \App\Models\FamilyGuardianLink::with(['profile.member'])->where('guardian_user_id', Auth::id())->where('status', 'approved')->whereNull('revoked_at')->whereNotNull('paused_at')->first() : null;

    $guardianPermissions = [];
    if ($firstManagedLink) {
        $guardianPermissions = \Illuminate\Support\Facades\DB::table('guardian_permissions')
            ->where('guardian_link_id', $firstManagedLink->id)
            ->where('is_allowed', 1)
            ->pluck('permission_key')
            ->toArray();
        if (empty($guardianPermissions) && !empty($firstManagedLink->permissions)) {
            $guardianPermissions = (array) $firstManagedLink->permissions;
        }
        if (empty($guardianPermissions)) {
            $guardianPermissions = array_map(fn($c) => $c->value, \App\Enums\GuardianPermission::DEFAULTS);
        }
    }
@endphp

<div class="aiz-user-sidenav-wrap hq-member-scroll-shell {{ $isDedicatedGuardian ? 'hm-guardian-nav' : 'hm-regular-nav' }} c-scrollbar-light position-relative z-1 shadow-none">
    <div class="absolute-top-left d-xl-none">
        <button class="btn btn-sm p-2" data-toggle="class-toggle" data-target=".aiz-mobile-side-nav"
            data-same=".mobile-side-nav-thumb">
            <i class="las la-times la-2x"></i>
        </button>
    </div>
    <div class="aiz-user-sidenav rounded overflow-hidden">
        <div class="sidemnenu hq-member-side-scroll mb-3" id="hq-member-side-scroll" tabindex="0" role="region" aria-label="Member dashboard navigation">
            <ul class="aiz-side-nav-list" data-toggle="aiz-side-menu">

                @if ($isDedicatedGuardian)
                    {{-- Dedicated Guardian Menu aligned with granted permissions --}}
                    <li class="aiz-side-nav-item">
                        <a href="{{ route('guardian_panel.index') }}" class="aiz-side-nav-link {{ areActiveRoutes(['guardian_panel.index']) }}">
                            <i class="las la-user-shield aiz-side-nav-icon"></i>
                            <span class="aiz-side-nav-text">{{ translate('Guardian Dashboard') }}</span>
                        </a>
                    </li>

                    {{-- Review Matches: view_recommended_matches or view_basic_profile --}}
                    @if ($firstManagedLink && (in_array('view_recommended_matches', $guardianPermissions) || in_array('view_basic_profile', $guardianPermissions)))
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('guardian_panel.matches', ['profile_user_id' => $firstManagedLink->profile_user_id]) }}" class="aiz-side-nav-link {{ areActiveRoutes(['guardian_panel.matches']) }}">
                                <i class="las la-user-friends aiz-side-nav-icon"></i>
                                <span class="aiz-side-nav-text">{{ translate('Review Matches') }}</span>
                            </a>
                        </li>
                    @endif

                    {{-- Shortlist: shortlist_match --}}
                    @if (in_array('shortlist_match', $guardianPermissions))
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('my_shortlists') }}" class="aiz-side-nav-link {{ areActiveRoutes(['my_shortlists']) }}">
                                <i class="las la-list aiz-side-nav-icon"></i>
                                <span class="aiz-side-nav-text">{{ translate('Shortlist') }}</span>
                            </a>
                        </li>
                    @endif

                    {{-- Interests & Proposals: send_interest or review_proposal --}}
                    @if (in_array('send_interest', $guardianPermissions) || in_array('review_proposal', $guardianPermissions))
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('my_interests.index') }}" class="aiz-side-nav-link {{ areActiveRoutes(['my_interests.index', 'interest_requests']) }}">
                                <i class="la la-heart-o aiz-side-nav-icon"></i>
                                <span class="aiz-side-nav-text">{{ translate('Interests & Proposals') }}</span>
                            </a>
                        </li>
                    @endif

                    {{-- Family Introductions: approve_family_intro or review_proposal --}}
                    @if (in_array('approve_family_intro', $guardianPermissions) || in_array('review_proposal', $guardianPermissions))
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('guardian_mode.introductions') }}" class="aiz-side-nav-link {{ areActiveRoutes(['guardian_mode.introductions']) }}">
                                <i class="las la-handshake aiz-side-nav-icon"></i>
                                <span class="aiz-side-nav-text">{{ translate('Family Introductions') }}</span>
                            </a>
                        </li>
                    @endif

                    {{-- Gallery & Photos: view_photo or view_private_photos --}}
                    @if (in_array('view_photo', $guardianPermissions) || in_array('view_private_photos', $guardianPermissions))
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('gallery-image.index') }}" class="aiz-side-nav-link {{ areActiveRoutes(['gallery-image.index']) }}">
                                <i class="las la-image aiz-side-nav-icon"></i>
                                <span class="aiz-side-nav-text">{{ translate('Gallery & Photos') }}</span>
                            </a>
                        </li>
                    @endif

                    {{-- Chat & Messaging: view_private_chat --}}
                    @if (in_array('view_private_chat', $guardianPermissions))
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('all.messages') }}" class="aiz-side-nav-link {{ areActiveRoutes(['all.messages']) }}">
                                <i class="las la-envelope aiz-side-nav-icon"></i>
                                <span class="aiz-side-nav-text">{{ translate('Messaging') }}</span>
                            </a>
                        </li>
                    @endif

                    {{-- Package & Coins Usage: view_payments --}}
                    @if (in_array('view_payments', $guardianPermissions))
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('package_usage_history') }}" class="aiz-side-nav-link {{ areActiveRoutes(['package_usage_history', 'package_purchase_history']) }}">
                                <i class="las la-coins aiz-side-nav-icon"></i>
                                <span class="aiz-side-nav-text">{{ translate('Package & Usage History') }}</span>
                            </a>
                        </li>
                    @endif

                    {{-- Manage Other Guardians: manage_other_guardians --}}
                    @if (in_array('manage_other_guardians', $guardianPermissions))
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('guardian_mode.index') }}" class="aiz-side-nav-link {{ areActiveRoutes(['guardian_mode.index', 'guardian_mode.permissions.edit']) }}">
                                <i class="las la-users aiz-side-nav-icon"></i>
                                <span class="aiz-side-nav-text">{{ translate('Manage Guardians') }}</span>
                            </a>
                        </li>
                    @endif

                    {{-- Activity Audit Log --}}
                    <li class="aiz-side-nav-item">
                        <a href="{{ route('guardian_mode.activity') }}" class="aiz-side-nav-link {{ areActiveRoutes(['guardian_mode.activity']) }}">
                            <i class="las la-history aiz-side-nav-icon"></i>
                            <span class="aiz-side-nav-text">{{ translate('Activity Audit Log') }}</span>
                        </a>
                    </li>

                    {{-- Change Password --}}
                    <li class="aiz-side-nav-item">
                        <a href="{{ route('member.change_password') }}" class="aiz-side-nav-link {{ areActiveRoutes(['member.change_password']) }}">
                            <i class="las la-key aiz-side-nav-icon"></i>
                            <span class="aiz-side-nav-text">{{ translate('Change Password') }}</span>
                        </a>
                    </li>
                @else
                    {{-- Grouped member menu: every feature stays visible, organised into labelled sections. --}}
                    @php
                      $m = auth()->user()->member;
                      $navGroups = [
                        'Overview' => [
                          ['dashboard','Dashboard','la-home'],
                          ['member.v1_dashboard','AI Dashboard','la-brain'],
                          ['frontend.notifications','Notifications','la-bell'],
                        ],
                        'Profile' => [
                          ['profile_settings','My Profile','la-user'],
                          ['__public_profile__','Public Profile','la-id-card'],
                          ['gallery-image.index','Gallery & Photos','la-images'],
                          ['member.verification','Verification','la-shield-alt'],
                        ],
                        'Matches' => array_values(array_filter([
                          ($m?->auto_profile_match == 1) ? ['my_matched_profiles','Matched Profiles','la-user-friends'] : null,
                          ['member.listing','Advanced Search','la-search'],
                          ($m?->auto_horoscope_profile_match == 1) ? ['horoscope_matched_profiles','Horoscope Match','la-moon'] : null,
                          ['profile-viewers.index','Profile Viewers','la-eye'],
                          ['my_shortlists','Shortlist','la-bookmark'],
                          ['my_ignored_list','Ignored Members','la-ban'],
                        ])),
                        'Connections' => [
                          ['all.messages','Messaging','la-comment-dots'],
                          ['my_interests.index','My Interest','la-heart'],
                          ['interest_requests','Proposals','la-ring'],
                          ['member.superlikes.history','Super Likes','la-star'],
                          ['member.gifts.index','Virtual Gifts','la-gift'],
                          ['member.reference.meetings','Meeting Scheduling','la-calendar-alt'],
                        ],
                        'Family' => [
                          ['guardian_mode.index','Guardian Mode','la-users'],
                          ['guardian_panel.index','Guardian Panel','la-user-shield'],
                        ],
                        'Plans & Billing' => array_values(array_filter([
                          ['member.reference.packages','Packages & Plans','la-crown'],
                          get_setting('wallet_system') ? ['wallet.index','My Wallet','la-wallet'] : null,
                          ['package_purchase_history','Purchase History','la-receipt'],
                          ['package_usage_history','Package Usage History','la-history'],
                          ['member.payment_refunds.index','Payments & Refunds','la-file-invoice-dollar'],
                          ['member.referrals.index','Referral Program','la-user-plus'],
                        ])),
                        'Community' => [
                          ['member.reference.stories','Happy Stories','la-heart'],
                          ['happy_story.member','My Submitted Stories','la-edit'],
                          ['member.reference.blogs','Blogs & Articles','la-book-open'],
                        ],
                        'Help' => [
                          ['member.reference.assistant','AI Assistant','la-robot'],
                          ['member.expert.index','Ask an Expert','la-user-md'],
                          ['client.scope.support','Support & Feedback','la-headset'],
                          ['client.scope.satisfaction','Rate Hamqadam','la-star'],
                        ],
                        'Settings' => [
                          ['member.reference.settings','Settings','la-cog'],
                          ['client.scope.notifications','Notification Preferences','la-sliders-h'],
                          ['member.change_password','Change Password','la-key'],
                        ],
                      ];
                    @endphp

                    @foreach($navGroups as $groupLabel => $groupItems)
                      <li class="hm-nav-group" role="presentation"><span>{{ translate($groupLabel) }}</span></li>
                      @foreach($groupItems as $navItem)
                        @php
                          $targetRoute = $navItem[0];
                          $isActiveNav = $targetRoute==='__public_profile__' ? request()->routeIs('member_profile') : request()->routeIs($targetRoute);
                          $navUrl = $targetRoute==='__public_profile__' ? route('member_profile', Auth::id()) : route($targetRoute);
                        @endphp
                        <li class="aiz-side-nav-item">
                          <a href="{{ $navUrl }}" class="aiz-side-nav-link {{ $isActiveNav?'active':'' }}"
                            @if($isActiveNav) aria-current="page" @endif>
                            <i class="las {{ $navItem[2] }} aiz-side-nav-icon" aria-hidden="true"></i>
                            <span class="aiz-side-nav-text">{{ translate($navItem[1]) }}</span>
                            @if($targetRoute==='member.expert.index')
                              @php($advisorUnread = app(\App\Services\AdvisorReplyUnreadService::class)->unread((int)Auth::id()))
                              @if($advisorUnread > 0)<span class="badge badge-primary ml-auto" aria-label="{{ $advisorUnread }} unread advisor replies">{{ $advisorUnread > 99 ? '99+' : $advisorUnread }}</span>@endif
                            @endif
                            @if($targetRoute==='all.messages')
                              <span class="badge badge-primary badge-circle ml-auto unseen-chat-badge-sidebar" style="display:none">0</span>
                            @endif
                          </a>
                        </li>
                      @endforeach
                    @endforeach
                    @if (get_setting('profile_picture_privacy') == 'only_me')
                      <li class="aiz-side-nav-item">
                        <a href="{{ route('profile-picture-view-request.index') }}" class="aiz-side-nav-link {{ request()->routeIs('profile-picture-view-request.*')?'active':'' }}">
                          <i class="las la-image aiz-side-nav-icon"></i><span class="aiz-side-nav-text">Picture View Requests</span>
                        </a>
                      </li>
                    @endif
                    @if (get_setting('gallery_image_privacy') == 'only_me')
                      <li class="aiz-side-nav-item">
                        <a href="{{ route('gallery-image-view-request.index') }}" class="aiz-side-nav-link {{ request()->routeIs('gallery-image-view-request.*')?'active':'' }}">
                          <i class="las la-images aiz-side-nav-icon"></i><span class="aiz-side-nav-text">Gallery View Requests</span>
                        </a>
                      </li>
                    @endif
                @endif
            </ul>
        </div>

        <div class="hm-member-sidebar-logout mb-3 px-3">
            <form action="{{ route('user.logout') }}" method="POST">
              @csrf
              <button type="submit" class="btn btn-block btn-primary"><i class="las la-sign-out-alt"></i> {{ translate('Logout') }}</button>
            </form>
        </div>
    </div>
</div>
