<div class="aiz-sidebar-wrap">
    <div class="aiz-sidebar left c-scrollbar">
        <div class="aiz-side-nav-logo-wrap">
            <a href="{{ route('admin.dashboard') }}" class="hq-admin-brand">
                <img src="{{ static_asset('assets/img/hamqadam-double-heart.svg') }}?v=20261023" alt="" aria-hidden="true">
                <span>{{ get_setting('website_name') ?: 'Hamqadam' }}</span>
            </a>
        </div>
        <div class="aiz-side-nav-wrap">
            <div class="hq-nav-search">
                <i class="las la-search" aria-hidden="true"></i>
                <input class="form-control form-control-sm" type="search" autocomplete="off"
                    placeholder="{{ translate('Search in menu') }}" aria-label="{{ translate('Search in menu') }}" id="menu-search"
                    oninput="menuSearch()">
            </div>
            <ul class="aiz-side-nav-list" id="search-menu">
            </ul>
            <ul class="aiz-side-nav-list" id="main-menu" data-toggle="aiz-side-menu">

                <li class="hq-nav-label" role="presentation">{{ translate('Overview') }}</li>
                <li class="aiz-side-nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="aiz-side-nav-link">
                        <i class="las la-home aiz-side-nav-icon"></i>
                        <span class="aiz-side-nav-text">{{ translate('Dashboard') }}</span>
                    </a>
                </li>

                <li class="aiz-side-nav-item">
                    <a href="{{ route('admin.completion.index') }}" class="aiz-side-nav-link {{ areActiveRoutes(['admin.completion.index']) }}">
                        <i class="las la-chart-line aiz-side-nav-icon"></i>
                        <span class="aiz-side-nav-text">{{ translate('Completion & Analytics') }}</span>
                    </a>
                </li>

                {{-- Client scope feature navigation: existing named, protected admin routes. --}}
                <li class="aiz-side-nav-item">
                    <a href="javascript:void(0);" class="aiz-side-nav-link">
                        <i class="las la-tasks aiz-side-nav-icon"></i>
                        <span class="aiz-side-nav-text">{{ translate('Client Features & Reporting') }}</span>
                        <span class="aiz-side-nav-arrow"></span>
                    </a>
                    <ul class="aiz-side-nav-list level-2">
                        <li class="aiz-side-nav-item"><a href="{{ route('admin.client.scope.dashboard') }}" class="aiz-side-nav-link"><span class="aiz-side-nav-text">{{ translate('Analytics, Rewards & Sponsored Ads') }}</span></a></li>
                        <li class="aiz-side-nav-item"><a href="{{ route('admin.client.scope.profiles') }}" class="aiz-side-nav-link"><span class="aiz-side-nav-text">{{ translate('Advanced Profile Search') }}</span></a></li>
                        <li class="aiz-side-nav-item"><a href="{{ route('admin.client.scope.outcomes.index') }}" class="aiz-side-nav-link"><span class="aiz-side-nav-text">{{ translate('Got Match Outcome Reviews') }}</span></a></li>
                        {{-- Support ticket management is in Customer Support. --}}
                    </ul>
                </li>

                <li class="hq-nav-label" role="presentation">{{ translate('Members') }}</li>
                <!-- Member Manage -->
                <li class="aiz-side-nav-item">
                    <a href="#" class="aiz-side-nav-link">
                        <i class="las la-user aiz-side-nav-icon"></i>
                        <span class="aiz-side-nav-text">{{ translate('Members') }}</span>
                        <span class="aiz-side-nav-arrow"></span>
                    </a>
                    <ul class="aiz-side-nav-list level-2">
                        @can('show_members')
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('unsubscribed.members.index') }}"
                                class="aiz-side-nav-link  {{ areActiveRoutes(['members.create', 'members.edit', 'members.show']) }}">
                                <span class="aiz-side-nav-text">{{ translate('Basic Members') }}</span>
                            </a>
                        </li>
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('free.members.index') }}"
                                class="aiz-side-nav-link  {{ areActiveRoutes(['members.create', 'members.edit', 'members.show']) }}">
                                <span class="aiz-side-nav-text">{{ translate('Free Members') }}</span>
                            </a>
                        </li>
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('premium.members.index') }}"
                                class="aiz-side-nav-link  {{ areActiveRoutes(['members.create', 'members.edit', 'members.show']) }}">
                                <span class="aiz-side-nav-text">{{ translate('Premium Members') }}</span>
                            </a>
                        </li>
                        @endcan

                        @can('approved_member_show')
                        <li class="aiz-side-nav-item">
                            <a href="{{  route('filterbyStatus', 'approved') }}"
                                class="aiz-side-nav-link  {{ areActiveRoutes(['members.edit', 'members.show']) }}">
                                <span class="aiz-side-nav-text">{{ translate('Approved Members') }}</span>
                            </a>
                        </li>
                        @endcan
                        @can('pending_member_show')
                        <li class="aiz-side-nav-item">
                            <a href="{{  route('filterbyStatus', 'pending') }}"
                                class="aiz-side-nav-link  {{ areActiveRoutes(['members.edit', 'members.show']) }}">
                                <span class="aiz-side-nav-text">{{ translate('Pending Members') }}</span>
                            </a>
                        </li>
                        @endcan
                        @can('view_user_activity')
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('member.activity.index') }}" class="aiz-side-nav-link {{ areActiveRoutes(['member.activity.index', 'member.activity']) }}">
                                <span class="aiz-side-nav-text">{{ translate('User Activity Tracking') }}</span>
                            </a>
                        </li>
                        @endcan
                        @can('bulk_member_add')
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('member_bulk_add.index') }}" class="aiz-side-nav-link">
                                <span class="aiz-side-nav-text">{{ translate('Bulk Member Add') }}</span>
                            </a>
                        </li>
                        @endcan
                        @can('deactvated_member_show')
                        <li class="aiz-side-nav-item">
                            <a href="{{  route('filterbyStatus','deactivated') }}"
                                class="aiz-side-nav-link  {{ areActiveRoutes(['members.edit', 'members.show']) }}">
                                <span class="aiz-side-nav-text">{{ translate('Deactivated Members') }}</span>
                            </a>
                        </li>
                        @endcan
                        @can('blocked_member_show')
                        <li class="aiz-side-nav-item">
                            <a href="{{  route('filterbyStatus', 'blocked') }}"
                                class="aiz-side-nav-link  {{ areActiveRoutes(['members.edit', 'members.show']) }}">
                                <span class="aiz-side-nav-text">{{ translate('Blocked Members') }}</span>
                            </a>
                        </li>
                        @endcan
                        @can('deleted_member_show')
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('deleted_members') }}" class="aiz-side-nav-link">
                                <span class="aiz-side-nav-text">{{ translate('Deleted Members') }}</span>
                            </a>
                        </li>
                        @endcan
                        @can('view_reported_profile')
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('reported_members', 'all') }}" class="aiz-side-nav-link">
                                <span class="aiz-side-nav-text">{{ translate('Reported Members') }}</span>
                            </a>
                        </li>
                        @endcan
                        @can('show_unapproved_profile_picrures')
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('unapproved_profile_pictures') }}" class="aiz-side-nav-link">
                                <span class="aiz-side-nav-text">{{ translate('Unapproved Profile Pictures') }}</span>
                            </a>
                        </li>
                        @endcan
                        <li class="aiz-side-nav-item">
                            <a href="#" class="aiz-side-nav-link">
                                <span class="aiz-side-nav-text">{{ translate('Profile Attributes') }}</span>
                                <span class="aiz-side-nav-arrow"></span>
                            </a>

                            <ul class="aiz-side-nav-list level-3">
                                @can('show_religions')
                                <li class="aiz-side-nav-item">
                                    <a href="{{ route('religions.index') }}" class="aiz-side-nav-link">
                                        <span class="aiz-side-nav-text">{{ translate('Religions') }}</span>
                                    </a>
                                </li>
                                @endcan

                                @can('show_castes')
                                <li class="aiz-side-nav-item">
                                    <a href="{{ route('castes.index') }}"
                                        class="aiz-side-nav-link {{ areActiveRoutes(['castes.edit']) }}">
                                        <span class="aiz-side-nav-text">{{ translate('Caste') }}</span>
                                    </a>
                                </li>
                                @endcan
                                @can('show_sub_castes')
                                <li class="aiz-side-nav-item">
                                    <a href="{{ route('sub-castes.index') }}"
                                        class="aiz-side-nav-link {{ areActiveRoutes(['sub-castes.edit']) }}">
                                        <span class="aiz-side-nav-text">{{ translate('Sub-Caste') }}</span>
                                    </a>
                                </li>
                                @endcan
                                @can('show_member_languages')
                                <li class="aiz-side-nav-item">
                                    <a href="{{ route('member-languages.index') }}" class="aiz-side-nav-link">
                                        <span class="aiz-side-nav-text">{{ translate('Member Language') }}</span>
                                    </a>
                                </li>
                                @endcan
                                @can('show_countries')
                                <li class="aiz-side-nav-item">
                                    <a href="{{ route('countries.index') }}" class="aiz-side-nav-link">
                                        <span class="aiz-side-nav-text">{{ translate('Country') }}</span>
                                    </a>
                                </li>
                                @endcan
                                @can('show_states')
                                <li class="aiz-side-nav-item">
                                    <a href="{{ route('states.index') }}"
                                        class="aiz-side-nav-link {{ areActiveRoutes(['states.edit']) }}">
                                        <span class="aiz-side-nav-text">{{ translate('State') }}</span>
                                    </a>
                                </li>
                                @endcan
                                @can('show_cities')
                                <li class="aiz-side-nav-item">
                                    <a href="{{ route('cities.index') }}"
                                        class="aiz-side-nav-link {{ areActiveRoutes(['cities.edit']) }}">
                                        <span class="aiz-side-nav-text">{{ translate('City') }}</span>
                                    </a>
                                </li>
                                @endcan
                                @can('show_on_behalves')
                                <li class="aiz-side-nav-item">
                                    <a href="{{ route('on-behalf.index') }}" class="aiz-side-nav-link">
                                        <span class="aiz-side-nav-text">{{ translate('On Behalf') }}</span>
                                    </a>
                                </li>
                                @endcan
                                @can('show_family_values')
                                <li class="aiz-side-nav-item">
                                    <a href="{{ route('family-values.index') }}" class="aiz-side-nav-link">
                                        <span class="aiz-side-nav-text">{{ translate('Family Values') }}</span>
                                    </a>
                                </li>
                                @endcan
                                @can('show_family_status')
                                <li class="aiz-side-nav-item">
                                    <a href="{{ route('family-status.index') }}" class="aiz-side-nav-link">
                                        <span class="aiz-side-nav-text">{{ translate('Family Status') }}</span>
                                    </a>
                                </li>
                                @endcan
                                @can('show_marital_status')
                                <li class="aiz-side-nav-item">
                                    <a href="{{ route('marital-statuses.index') }}" class="aiz-side-nav-link">
                                        <span class="aiz-side-nav-text">{{ translate('Marital Statuses') }}</span>
                                    </a>
                                </li>
                                @endcan
                                @can('show_annual_salary_ranges')
                                <li class="aiz-side-nav-item">
                                    <a href="{{ route('annual-salaries.index') }}" class="aiz-side-nav-link {{ areActiveRoutes(['annual-salaries.edit']) }}">
                                        <span class="aiz-side-nav-text">{{ translate('Annual Salary Ranges') }}</span>
                                    </a>
                                </li>
                                @endcan
                                @if(get_setting('additional_profile_section') == 'on' )
                                @can('show_additional_profile_attributes')
                                <li class="aiz-side-nav-item">
                                    <a href="{{ route('additional-attributes.index') }}" class="aiz-side-nav-link">
                                        <span class="aiz-side-nav-text">{{ translate('Additional Profile Attributes') }}</span>
                                    </a>
                                </li>
                                @endcan
                                @endif
                            </ul>
                        </li>
                        @can('manage_profile_sections')
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('member_profile_sections_configuration') }}" class="aiz-side-nav-link">
                                <span class="aiz-side-nav-text">{{ translate('Profile Sections') }}</span>
                            </a>
                        </li>
                        @endcan

                        @if(get_setting('member_verification'))
                        @can('manage_member_verification_form')
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('member_verification_form.index') }}" class="aiz-side-nav-link">
                                <span class="aiz-side-nav-text">{{ translate('Member Verification Form') }}</span>
                            </a>
                        </li>
                        @endcan
                        @endif

                    </ul>
                </li>

                <li class="aiz-side-nav-item">
                    <a href="#" class="aiz-side-nav-link">
                        <i class="las la-tasks aiz-side-nav-icon"></i>
                        <span class="aiz-side-nav-text">{{ translate('MVP Operations') }}</span>
                        <span class="aiz-side-nav-arrow"></span>
                    </a>
                    <ul class="aiz-side-nav-list level-2">
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('admin.mvp.payments') }}" class="aiz-side-nav-link {{ areActiveRoutes(['admin.mvp.payments']) }}">
                                <span class="aiz-side-nav-text">{{ translate('Payment Approvals') }}</span>
                            </a>
                        </li>
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('admin.mvp.relationship_statuses') }}" class="aiz-side-nav-link {{ areActiveRoutes(['admin.mvp.relationship_statuses']) }}">
                                <span class="aiz-side-nav-text">{{ translate('Relationship Statuses') }}</span>
                            </a>
                        </li>
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('admin.mvp.proposal_meetings') }}" class="aiz-side-nav-link {{ areActiveRoutes(['admin.mvp.proposal_meetings']) }}">
                                <span class="aiz-side-nav-text">{{ translate('Proposal Meetings') }}</span>
                            </a>
                        </li>

                        <li class="aiz-side-nav-item">
                            <a href="{{ route('admin.mvp.community') }}" class="aiz-side-nav-link {{ areActiveRoutes(['admin.mvp.community']) }}">
                                <span class="aiz-side-nav-text">{{ translate('Community Moderation') }}</span>
                            </a>
                        </li>
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('admin.mvp.content') }}" class="aiz-side-nav-link {{ areActiveRoutes(['admin.mvp.content']) }}">
                                <span class="aiz-side-nav-text">{{ translate('Content Manager') }}</span>
                            </a>
                        </li>
                    </ul>
                </li>



                <li class="hq-nav-label" role="presentation">{{ translate('Matchmaking') }}</li>
                <li class="aiz-side-nav-item">
                    <a href="{{ route('admin.v1_platform') }}" class="aiz-side-nav-link {{ areActiveRoutes(['admin.v1_platform']) }}">
                        <i class="las la-robot aiz-side-nav-icon"></i>
                        <span class="aiz-side-nav-text">{{ translate('AI Platform') }}</span>
                    </a>
                </li>

                <li class="aiz-side-nav-item">
                    <a href="{{ route('admin.v1_platform.matchmaking_settings') }}" class="aiz-side-nav-link {{ areActiveRoutes(['admin.v1_platform.matchmaking_settings']) }}">
                        <i class="las la-sliders-h aiz-side-nav-icon"></i>
                        <span class="aiz-side-nav-text">{{ translate('AI Matchmaking Settings') }}</span>
                    </a>
                </li>

                <li class="aiz-side-nav-item">
                    <a href="{{ route('admin.matchmaking_logs.index') }}" class="aiz-side-nav-link {{ areActiveRoutes(['admin.matchmaking_logs.index','admin.matchmaking_logs.show']) }}">
                        <i class="las la-file-code aiz-side-nav-icon"></i>
                        <span class="aiz-side-nav-text">{{ translate('AI Matchmaking API Logs') }}</span>
                    </a>
                </li>
                <li class="aiz-side-nav-item">
                    <a href="{{ route('admin.workflow.templates') }}" class="aiz-side-nav-link {{ request()->routeIs('admin.workflow.templates*') ? 'active' : '' }}">
                        <i class="las la-envelope-open-text aiz-side-nav-icon"></i>
                        <span class="aiz-side-nav-text">Interest & Proposal Templates</span>
                    </a>
                </li>

                <li class="hq-nav-label" role="presentation">{{ translate('Payments') }}</li>
                <!-- Earnings -->
                @can('show_package_payments')
                <li class="aiz-side-nav-item ">
                    <a href="{{ route('package-payments.index') }}" class="aiz-side-nav-link">
                        <i class="las la-money-bill-alt aiz-side-nav-icon"></i>
                        <span class="aiz-side-nav-text">{{ translate('Package Payments') }}</span>
                    </a>
                </li>
                @endcan

                <!-- Premium Packages -->
                @can('show_packages')
                <li class="aiz-side-nav-item">
                    <a href="{{ route('packages.index') }}"
                        class="aiz-side-nav-link {{ areActiveRoutes(['packages.create', 'packages.edit']) }}">
                        <i class="las la-crown aiz-side-nav-icon"></i>
                        <span class="aiz-side-nav-text">{{ translate('Premium Packages') }}</span>
                    </a>
                </li>
                @endcan

                @can('show_packages')
                <li class="aiz-side-nav-item">
                    <a href="{{ route('payment-coupons.index') }}" class="aiz-side-nav-link {{ areActiveRoutes(['payment-coupons.index']) }}">
                        <i class="las la-ticket-alt aiz-side-nav-icon"></i>
                        <span class="aiz-side-nav-text">{{ translate('Promo Codes') }}</span>
                    </a>
                </li>
                @endcan

                @can('show_package_payments')
                <li class="aiz-side-nav-item">
                    <a href="{{ route('admin.payment_refunds.index') }}" class="aiz-side-nav-link">
                        <i class="las la-file-invoice-dollar aiz-side-nav-icon"></i>
                        <span class="aiz-side-nav-text">{{ translate('Refund Requests') }}</span>
                    </a>
                </li>
                @endcan
                @can('show_package_payments')
                <li class="aiz-side-nav-item">
                    <a href="{{ route('admin.payment_audit.index') }}" class="aiz-side-nav-link {{ areActiveRoutes(['admin.payment_audit.index']) }}">
                        <i class="las la-chart-bar aiz-side-nav-icon"></i>
                        <span class="aiz-side-nav-text">{{ translate('Payment Reconciliation') }}</span>
                    </a>
                </li>
                @endcan
                @if (get_setting('wallet_system'))
                @if (auth()->user()->can('wallet_transaction_history') ||
                auth()->user()->can('offline_wallet_recharge_requests'))
                <li class="aiz-side-nav-item">
                    <a href="#" class="aiz-side-nav-link">
                        <i class="las la-dollar-sign aiz-side-nav-icon"></i>
                        <span class="aiz-side-nav-text">{{ translate('Wallet') }}</span>
                        <span class="aiz-side-nav-arrow"></span>
                    </a>
                    <ul class="aiz-side-nav-list level-2">
                        @can('wallet_transaction_history')
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('wallet_transaction_history_admin') }}"
                                class="aiz-side-nav-link">
                                <span
                                    class="aiz-side-nav-text">{{ translate('Wallet Transaction History') }}</span>
                            </a>
                        </li>
                        @endcan
                        @can('offline_wallet_recharge_requests')
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('manual_wallet_recharge_requests') }}"
                                class="aiz-side-nav-link">
                                <span
                                    class="aiz-side-nav-text">{{ translate('Manual Wallet Recharge Request') }}</span>
                            </a>
                        </li>
                        @endcan
                    </ul>
                </li>
                @endif
                @endif


                <!-- Uploader Manage -->

                <li class="aiz-side-nav-item">
                    <a href="#" class="aiz-side-nav-link">
                        <i class="las la-donate aiz-side-nav-icon"></i>
                        <span class="aiz-side-nav-text">{{ translate('Offline Payment System') }}</span>

                        <span class="aiz-side-nav-arrow"></span>
                    </a>
                    <ul class="aiz-side-nav-list level-2">
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('manual_payment_methods.index') }}"
                                class="aiz-side-nav-link {{ areActiveRoutes(['manual_payment_methods.index', 'manual_payment_methods.create', 'manual_payment_methods.edit']) }}">
                                <span class="aiz-side-nav-text">{{ translate('Manual Payment Methods') }}</span>
                            </a>
                        </li>
                    </ul>
                </li>

                @if (addon_activation('referral_system'))
                @if (auth()->user()->can('view_refferal_users') ||
                auth()->user()->can('view_refferal_earnings') ||
                auth()->user()->can('manage_wallet_withdraw_requests'))
                <li class="aiz-side-nav-item">
                    <a href="#" class="aiz-side-nav-link">
                        <i class="las la-money-bill aiz-side-nav-icon"></i>
                        <span class="aiz-side-nav-text">{{ translate('Referral') }}</span>
                        @if (env('DEMO_MODE') == 'On')
                        <span class="badge badge-inline badge-danger">{{ translate('Addon') }}</span>
                        @endif
                        <span class="aiz-side-nav-arrow"></span>
                    </a>
                    <ul class="aiz-side-nav-list level-2">
                        @can('view_refferal_users')
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('referals.users') }}" class="aiz-side-nav-link">
                                <span class="aiz-side-nav-text">{{ translate('Referral Users') }}</span>
                            </a>
                        </li>
                        @endcan
                        @can('view_refferal_earnings')
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('referal.earnings_admin') }}" class="aiz-side-nav-link">
                                <span class="aiz-side-nav-text">{{ translate('Referral Earnings') }}</span>
                            </a>
                        </li>
                        @endcan
                        @can('manage_wallet_withdraw_requests')
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('wallet-withdraw-requests.index') }}"
                                class="aiz-side-nav-link">
                                <span
                                    class="aiz-side-nav-text">{{ translate('Wallet Withdraw Request') }}</span>
                            </a>
                        </li>
                        @endcan
                    </ul>
                </li>
                @endif
                @endif

                <!-- Gifts -->
                @if(in_array(auth()->user()->user_type,['admin','staff'],true))
                <li class="aiz-side-nav-item">
                    <a href="{{ route('admin.gifts.index') }}" class="aiz-side-nav-link {{ request()->routeIs('admin.gifts.*') ? 'active' : '' }}">
                        <i class="las la-gift aiz-side-nav-icon"></i>
                        <span class="aiz-side-nav-text">{{ translate('Gifts') }}</span>
                    </a>
                </li>
                @endif

                <li class="hq-nav-label" role="presentation">{{ translate('Support & messages') }}</li>
                <!-- Customer Support -->
                <li class="aiz-side-nav-item">
                    <a href="javascript:void(0);" class="aiz-side-nav-link">
                        <i class="las la-headset aiz-side-nav-icon"></i>
                        <span class="aiz-side-nav-text">{{ translate('Customer Support') }}</span>
                        <span class="aiz-side-nav-arrow"></span>
                    </a>
                    <ul class="aiz-side-nav-list level-2">
                        @can('show_contact_us_queries')
                        <li class="aiz-side-nav-item"><a href="{{ route('admin.mvp.expert_questions') }}" class="aiz-side-nav-link {{ request()->routeIs('admin.mvp.expert_questions*') ? 'active' : '' }}"><i class="las la-comments aiz-side-nav-icon"></i><span class="aiz-side-nav-text">Advisor Consultation — Expert Queries</span></a></li>
                        <li class="aiz-side-nav-item"><a href="{{ route('admin.advisor_consultations.index') }}" class="aiz-side-nav-link"><i class="las la-calendar-check aiz-side-nav-icon"></i><span class="aiz-side-nav-text">Advisor Consultations</span></a></li>
                        @endcan
                        @can('show_contact_us_queries')
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('contact-us.index') }}"
                                class="aiz-side-nav-link {{ areActiveRoutes(['contact-us.index', 'contact-us.show']) }}">
                                <i class="las la-tty aiz-side-nav-icon"></i>
                                <span class="aiz-side-nav-text">{{ translate('Contact Us Queries') }}</span>
                            </a>
                        </li>
                        @endcan
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('support-tickets.index') }}" class="aiz-side-nav-link {{ areActiveRoutes(['support-tickets.index']) }}">
                                <i class="las la-ticket-alt aiz-side-nav-icon"></i>
                                <span class="aiz-side-nav-text">{{ translate('Support Ticket Management') }}</span>
                            </a>
                        </li>
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('admin.help-chat.index') }}"
                                class="aiz-side-nav-link {{ areActiveRoutes(['admin.help-chat.index', 'admin.help-chat.show']) }}">
                                <i class="las la-comments aiz-side-nav-icon"></i>
                                <span class="aiz-side-nav-text">{{ translate('Help Center Chats') }}</span>
                                @php
                                    $helpChatUnread = (int) \App\Models\HelpChatThread::query()->sum('admin_unread_count');
                                @endphp
                                @if ($helpChatUnread > 0)
                                    <span class="badge badge-danger badge-inline ml-1">{{ $helpChatUnread }}</span>
                                @endif
                            </a>
                        </li>
                    </ul>
                </li>


                <!-- Support Ticket Addon -->
                @if (addon_activation('support_tickets'))
                @if (auth()->user()->can('show_active_tickets') ||
                auth()->user()->can('show_my_tickets') ||
                auth()->user()->can('show_solved_tickets') ||
                auth()->user()->can('show_support_categories') ||
                auth()->user()->can('default_ticket_assigned_agent'))
                <li class="aiz-side-nav-item">
                    <a href="#" class="aiz-side-nav-link">
                        <i class="las la-people-carry aiz-side-nav-icon"></i>
                        <span class="aiz-side-nav-text">{{ translate('Support Ticket') }}</span>
                        @if (env('DEMO_MODE') == 'On')
                        <span class="badge badge-inline badge-danger">{{ translate('Addon') }}</span>
                        @endif
                        <span class="aiz-side-nav-arrow"></span>
                    </a>
                    <ul class="aiz-side-nav-list level-2">
                        @can('show_active_tickets')
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('support-tickets.active_ticket') }}"
                                class="aiz-side-nav-link {{ areActiveRoutes(['support-tickets.edit']) }}">
                                <span class="aiz-side-nav-text">{{ translate('Active Tickets') }}</span>
                            </a>
                        </li>
                        @endcan
                        @can('show_my_tickets')
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('support-tickets.my_ticket') }}"
                                class="aiz-side-nav-link {{ areActiveRoutes(['support-tickets.show']) }}">
                                <span class="aiz-side-nav-text">{{ translate('My tickets') }}</span>
                            </a>
                        </li>
                        @endcan
                        @can('show_solved_tickets')
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('support-tickets.solved_ticket') }}"
                                class="aiz-side-nav-link {{ areActiveRoutes(['support-tickets.show']) }}">
                                <span class="aiz-side-nav-text">{{ translate('Solved tickets') }}</span>
                            </a>
                        </li>
                        @endcan
                        @if (auth()->user()->can('show_support_categories') ||
                        auth()->user()->can('default_ticket_assigned_agent'))
                        <li class="aiz-side-nav-item">
                            <a href="#" class="aiz-side-nav-link">
                                <span class="aiz-side-nav-text">{{ translate('Support Settings') }}</span>
                                <span class="aiz-side-nav-arrow"></span>
                            </a>
                            <ul class="aiz-side-nav-list level-3">
                                @can('show_support_categories')
                                <li class="aiz-side-nav-item">
                                    <a href="{{ route('support-categories.index') }}"
                                        class="aiz-side-nav-link {{ areActiveRoutes(['support-categories.index', 'support-categories.edit']) }}">
                                        <span class="aiz-side-nav-text">{{ translate('Category') }}</span>
                                    </a>
                                </li>
                                @endcan
                                @can('default_ticket_assigned_agent')
                                <li class="aiz-side-nav-item">
                                    <a href="{{ route('default_ticket_assigned_agent') }}"
                                        class="aiz-side-nav-link">
                                        <span
                                            class="aiz-side-nav-text">{{ translate('Default Asssigned Agent') }}</span>
                                    </a>
                                </li>
                                @endcan
                            </ul>
                        </li>
                        @endif
                    </ul>
                </li>
                @endif
                @endif

                <!-- Messaging -->
                @can('newsletter')
                <li class="aiz-side-nav-item">
                    <a href="#" class="aiz-side-nav-link">
                        <i class="las la-bullhorn aiz-side-nav-icon"></i>
                        <span class="aiz-side-nav-text">{{ translate('Marketing') }}</span>
                        <span class="aiz-side-nav-arrow"></span>
                    </a>
                    <ul class="aiz-side-nav-list level-2">
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('newsletters.index') }}" class="aiz-side-nav-link">
                                <span class="aiz-side-nav-text">{{ translate('Newsletter') }}</span>
                            </a>
                        </li>
                    </ul>
                </li>
                @endcan

                {{-- Recorded notification deliveries; does not imply gateway-confirmed receipt. --}}
                <li class="aiz-side-nav-item">
                    <a href="{{ route('admin.notification_audit.index') }}" class="aiz-side-nav-link {{ areActiveRoutes(['admin.notification_audit.index']) }}">
                        <i class="las la-bell aiz-side-nav-icon"></i>
                        <span class="aiz-side-nav-text">{{ translate('Notification Delivery Audit') }}</span>
                    </a>
                </li>
                {{-- OTP addon --}}
                @if (addon_activation('otp_system'))
                @if (auth()->user()->can('manage_sms_templates') ||
                auth()->user()->can('manage_otp_credentials') ||
                auth()->user()->can('send_sms'))
                <li class="aiz-side-nav-item">
                    <a href="#" class="aiz-side-nav-link">
                        <i class="las la-phone aiz-side-nav-icon"></i>
                        <span class="aiz-side-nav-text">{{ translate('OTP System') }}</span>
                        @if (env('DEMO_MODE') == 'On')
                        <span class="badge badge-inline badge-danger">{{ translate('Addon') }}</span>
                        @endif
                        <span class="aiz-side-nav-arrow"></span>
                    </a>
                    <ul class="aiz-side-nav-list level-2">
                        @can('manage_sms_templates')
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('sms-templates.index') }}" class="aiz-side-nav-link">
                                <span class="aiz-side-nav-text">{{ translate('SMS Templates') }}</span>
                            </a>
                        </li>
                        @endcan
                        @can('manage_otp_credentials')
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('otp_credentials.index') }}" class="aiz-side-nav-link">
                                <span class="aiz-side-nav-text">{{ translate('Set OTP Credentials') }}</span>
                            </a>
                        </li>
                        @endcan
                        @can('send_sms')
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('bulk_sms.index') }}" class="aiz-side-nav-link">
                                <span class="aiz-side-nav-text">{{ translate('Send SMS') }}</span>
                            </a>
                        </li>
                        @endcan
                    </ul>
                </li>
                @endif
                @endif

                <li class="hq-nav-label" role="presentation">{{ translate('Website content') }}</li>
                {{-- Happy Stories --}}
                @can('show_happy_stories')
                <li class="aiz-side-nav-item ">
                    <a href="{{ route('happy-story.index') }}"
                        class="aiz-side-nav-link {{ areActiveRoutes(['happy-story.edit', 'happy-story.show']) }}">
                        <i class="las la-handshake aiz-side-nav-icon"></i>
                        <span class="aiz-side-nav-text">{{ translate('Happy Stories') }}</span>
                    </a>
                </li>
                @endcan

                <!--Blog System-->
                @if (auth()->user()->can('show_blog_categories') ||
                auth()->user()->can('show_blogs'))
                <li class="aiz-side-nav-item">
                    <a href="#" class="aiz-side-nav-link">
                        <i class="las la-blog aiz-side-nav-icon"></i>
                        <span class="aiz-side-nav-text">{{ translate('Blog System') }}</span>
                        <span class="aiz-side-nav-arrow"></span>
                    </a>
                    <ul class="aiz-side-nav-list level-2">
                        @can('show_blogs')
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('blog.index') }}"
                                class="aiz-side-nav-link {{ areActiveRoutes(['blog.create', 'blog.edit']) }}">
                                <span class="aiz-side-nav-text">{{ translate('All Posts') }}</span>
                            </a>
                        </li>
                        @endcan
                        @can('show_blog_categories')
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('blog-category.index') }}"
                                class="aiz-side-nav-link {{ areActiveRoutes(['blog-category.create', 'blog-category.edit']) }}">
                                <span class="aiz-side-nav-text">{{ translate('Categories') }}</span>
                            </a>
                        </li>
                        @endcan
                    </ul>
                </li>
                @endif

                @can('edit_pages')
                <li class="aiz-side-nav-item"><a href="{{ route('website.public_editorial.edit','blogs') }}" class="aiz-side-nav-link"><i class="las la-newspaper aiz-side-nav-icon"></i><span class="aiz-side-nav-text">Blog Page Design</span></a></li>
                <li class="aiz-side-nav-item"><a href="{{ route('website.public_editorial.edit','stories') }}" class="aiz-side-nav-link"><i class="las la-heart aiz-side-nav-icon"></i><span class="aiz-side-nav-text">Success Stories Design</span></a></li>
                @endcan

                @can('edit_pages')
                <li class="aiz-side-nav-item"><a href="{{ route('website.team_members.index') }}" class="aiz-side-nav-link {{ areActiveRoutes(['website.team_members.index']) }}"><i class="las la-users aiz-side-nav-icon"></i><span class="aiz-side-nav-text">Our Team Members</span></a></li>
                @endcan
                <!-- Uploader Manage -->
                @can('show_uploaded_files')
                <li class="aiz-side-nav-item">
                    <a href="{{ route('uploaded-files.index') }}"
                        class="aiz-side-nav-link {{ areActiveRoutes(['uploaded-files.create']) }}">
                        <i class="las la-folder-open aiz-side-nav-icon"></i>
                        <span class="aiz-side-nav-text">{{ translate('Uploaded Files') }}</span>
                    </a>
                </li>
                @endcan

                <!-- Website Setup -->
                @if (auth()->user()->can('header') ||
                auth()->user()->can('footer') ||
                auth()->user()->can('edit_pages') ||
                auth()->user()->can('appearances'))
                <li class="aiz-side-nav-item">
                    <a href="#" class="aiz-side-nav-link">
                        <i class="las la-desktop aiz-side-nav-icon"></i>
                        <span class="aiz-side-nav-text">{{ translate('Website Setup') }}</span>
                        <span class="aiz-side-nav-arrow"></span>
                    </a>
                    <ul class="aiz-side-nav-list level-2">
                        @can('header')
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('website.header_settings') }}" class="aiz-side-nav-link">
                                <span class="aiz-side-nav-text">{{ translate('Header') }}</span>
                            </a>
                        </li>
                        @endcan
                        @can('footer')
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('website.footer_settings') }}" class="aiz-side-nav-link">
                                <span class="aiz-side-nav-text">{{ translate('Footer') }}</span>
                            </a>
                        </li>
                        @endcan
                        @can('edit_pages')
                         <li class="aiz-side-nav-item"><a href="{{ route('website.member_ad_sliders.index') }}" class="aiz-side-nav-link {{ request()->routeIs('website.member_ad_sliders.*') ? 'active' : '' }}"><span class="aiz-side-nav-text"><i class="las la-images mr-1"></i> Member Ad Sliders</span></a></li>
                        <li class="aiz-side-nav-item"><a href="{{ route('website.home_content.edit') }}" class="aiz-side-nav-link {{ areActiveRoutes(['website.home_content.edit']) }}"><span class="aiz-side-nav-text">Home Page Content</span></a></li>
                        <li class="aiz-side-nav-item"><span class="aiz-side-nav-link text-muted"><i class="las la-balance-scale mr-1"></i><span class="aiz-side-nav-text">Legal &amp; Support Pages</span></span></li>
                        <li class="aiz-side-nav-item"><a class="aiz-side-nav-link {{ request()->routeIs('website.legal.refund.*') ? 'active' : '' }}" href="{{ route('website.legal.refund.edit') }}"><span class="aiz-side-nav-text">Refund Policy</span></a></li>
                        <li class="aiz-side-nav-item"><a class="aiz-side-nav-link {{ request()->routeIs('website.help.*') ? 'active' : '' }}" href="{{ route('website.help.manage') }}"><span class="aiz-side-nav-text">Help Center / FAQs</span></a></li>
                        @foreach(['about'=>'About Us','team'=>'Our Team','privacy'=>'Privacy Policy','terms'=>'Terms & Conditions'] as $hqKey=>$hqLabel)
                        <li class="aiz-side-nav-item"><a class="aiz-side-nav-link" href="{{ route('website.editorial.edit',$hqKey) }}"><span class="aiz-side-nav-text">{{ $hqLabel }}</span></a></li>
                        @endforeach
                        @endcan
                        @can('appearances')
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('website.login_page') }}" class="aiz-side-nav-link {{ areActiveRoutes(['website.login_page']) }}">
                                <span class="aiz-side-nav-text">{{ translate('Login Page') }}</span>
                            </a>
                        </li>
                        @endcan
                        @can('appearances')
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('website.appearances') }}" class="aiz-side-nav-link">
                                <span class="aiz-side-nav-text">{{ translate('Appearance') }}</span>
                            </a>
                        </li>
                        @endcan
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('website.dropdown_data.index') }}" class="aiz-side-nav-link {{ areActiveRoutes(['website.dropdown_data.index']) }}">
                                <i class="las la-list aiz-side-nav-icon"></i>
                                <span class="aiz-side-nav-text">{{ translate('Dropdowns Data') }}</span>
                            </a>
                        </li>                    </ul>
                </li>
                @endif


                <li class="hq-nav-label" role="presentation">{{ translate('System') }}</li>
                <!-- General settings -->
                @if (in_array(auth()->user()->user_type, ['admin', 'staff'], true) ||
                auth()->user()->can('general_settings') ||
                auth()->user()->can('coin_charge_settings') ||
                auth()->user()->can('show_languages') ||
                auth()->user()->can('show_currencies') ||
                auth()->user()->can('payment_methods') ||
                auth()->user()->can('smtp_settings') ||
                auth()->user()->can('email_templates') ||
                auth()->user()->can('third_party_settings') ||
                auth()->user()->can('chat_realtime_settings') ||
                auth()->user()->can('social_media_login_settings'))
                <li class="aiz-side-nav-item">
                    <a href="#" class="aiz-side-nav-link">
                        <i class="las la-cog aiz-side-nav-icon"></i>
                        <span class="aiz-side-nav-text">{{ translate('Settings') }}</span>
                        <span class="aiz-side-nav-arrow"></span>
                    </a>
                    <ul class="aiz-side-nav-list level-2">
                        @can('general_settings')
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('general_settings') }}" class="aiz-side-nav-link">
                                <span class="aiz-side-nav-text">{{ translate('General Settings') }}</span>
                            </a>
                        </li>
                        @endcan
                        @can('coin_charge_settings')
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('coin_charge_settings') }}" class="aiz-side-nav-link">
                                <span class="aiz-side-nav-text">{{ translate('Coin Charge Settings') }}</span>
                            </a>
                        </li>
                        @endcan
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('admin.referrals.settings') }}"
                               class="aiz-side-nav-link {{ request()->routeIs('admin.referrals.settings', 'set_referral_commission') ? 'active' : '' }}">
                                <span class="aiz-side-nav-text">Referral Settings</span>
                            </a>
                        </li>
                        @can('show_languages')
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('languages.index') }}"
                                class="aiz-side-nav-link {{ areActiveRoutes(['languages.show']) }}">
                                <span class="aiz-side-nav-text">{{ translate('Language') }}</span>
                            </a>
                        </li>
                        @endcan
                        @can('show_currencies')
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('currencies.index') }}" class="aiz-side-nav-link">
                                <span class="aiz-side-nav-text">{{ translate('Currency') }}</span>
                            </a>
                        </li>
                        @endcan
                        @can('payment_methods')
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('payment_method_settings') }}" class="aiz-side-nav-link">
                                <span class="aiz-side-nav-text">{{ translate('Payment Methods') }}</span>
                            </a>
                        </li>
                        @endcan
                        @can('smtp_settings')
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('smtp_settings') }}" class="aiz-side-nav-link">
                                <span class="aiz-side-nav-text">{{ translate('SMTP Settings') }}</span>
                            </a>
                        </li>
                        @endcan
                        @can('email_templates')
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('email-templates.index') }}" class="aiz-side-nav-link">
                                <span class="aiz-side-nav-text">{{ translate('Email Templates') }}</span>
                            </a>
                        </li>
                        @endcan
                        @can('third_party_settings')
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('third_party_settings') }}" class="aiz-side-nav-link">
                                <span class="aiz-side-nav-text">{{ translate('Third Party Settings') }}</span>
                            </a>
                        </li>
                        @endcan
                        @can('social_media_login_settings')
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('social_media_login') }}" class="aiz-side-nav-link">
                                <span class="aiz-side-nav-text">{{ translate('Social Media Login') }}</span>
                            </a>
                        </li>
                        @endcan
                        @can('firebase_push_notification')
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('settings.fcm') }}" class="aiz-side-nav-link">
                                <span
                                    class="aiz-side-nav-text">{{ translate('Firebase Push Notification') }}</span>
                            </a>
                        </li>
                        @endcan
                        @can('chat_realtime_settings')
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('chat_realtime_settings') }}" class="aiz-side-nav-link">
                                <span class="aiz-side-nav-text">{{ translate('Pusher / Realtime Chat') }}</span>
                            </a>
                        </li>
                        @endcan
                    </ul>
                </li>
                @endif

                <!-- Staff -->
                @if (auth()->user()->can('show_staffs') ||
                auth()->user()->can('show_staff_roles'))
                <li class="aiz-side-nav-item">
                    <a href="#" class="aiz-side-nav-link">
                        <i class="las la-user-tie aiz-side-nav-icon"></i>
                        <span class="aiz-side-nav-text">{{ translate('Moderators') }}</span>
                        <span class="aiz-side-nav-arrow"></span>
                    </a>
                    <ul class="aiz-side-nav-list level-2">
                        @can('show_staffs')
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('staffs.index') }}"
                                class="aiz-side-nav-link {{ areActiveRoutes(['staffs.index', 'staffs.create', 'staffs.edit']) }}">
                                <span class="aiz-side-nav-text">{{ translate('All Moderators') }}</span>
                            </a>
                        </li>
                        @endcan
                        @can('show_staff_roles')
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('roles.index') }}"
                                class="aiz-side-nav-link {{ areActiveRoutes(['roles.index', 'roles.create', 'roles.edit']) }}">
                                <span class="aiz-side-nav-text">{{ translate('Moderator Roles') }}</span>
                            </a>
                        </li>
                        @endcan
                    </ul>
                </li>
                @endif

                <!-- System -->
                @if (auth()->user()->can('system_update') ||
                auth()->user()->can('server_status'))
                <li class="aiz-side-nav-item">
                    <a href="#" class="aiz-side-nav-link">
                        <i class="las la-dharmachakra aiz-side-nav-icon"></i>
                        <span class="aiz-side-nav-text">{{ translate('System') }}</span>
                        <span class="aiz-side-nav-arrow"></span>
                    </a>
                    <ul class="aiz-side-nav-list level-2">
                        @can('system_update')
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('system_update') }}" class="aiz-side-nav-link">
                                <span class="aiz-side-nav-text">{{ translate('Update') }}</span>
                            </a>
                        </li>
                        @endcan
                        @can('server_status')
                        <li class="aiz-side-nav-item">
                            <a href="{{ route('system_server') }}" class="aiz-side-nav-link">
                                <span class="aiz-side-nav-text">{{ translate('Server status') }}</span>
                            </a>
                        </li>
                        @endcan
                    </ul>
                </li>
                @endif

                <!-- Addon Manager -->
                @can('addon_manager')
                <li class="aiz-side-nav-item">
                    <a href="{{ route('addons.index') }}"
                        class="aiz-side-nav-link {{ areActiveRoutes(['addons.index', 'addons.create']) }}">
                        <i class="las la-wrench aiz-side-nav-icon"></i>
                        <span class="aiz-side-nav-text">{{ translate('Addon Manager') }}</span>
                    </a>
                </li>
                @endcan

            </ul><!-- .aiz-side-nav -->
        </div><!-- .aiz-side-nav-wrap -->
    </div><!-- .aiz-sidebar -->
    <div class="aiz-sidebar-overlay"></div>
</div><!-- .aiz-sidebar -->
