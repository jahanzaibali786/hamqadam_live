@extends('admin.layouts.app')
@section('content')
    @can('admin_dashboard')
        @php
            $admin = auth()->user();
            $hour = now()->hour;
            $greeting = $hour < 12 ? translate('Good morning') : ($hour < 17 ? translate('Good afternoon') : translate('Good evening'));

            $memberTiles = [
                ['label' => translate('Total Members'), 'value' => $analytics['total_members'], 'icon' => 'la-users', 'tone' => 'plum', 'note' => number_format($analytics['new_members_this_month']).' '.translate('joined this month'), 'url' => null],
                ['label' => translate('Premium Members'), 'value' => $memberCounts['premium'], 'icon' => 'la-crown', 'tone' => 'gold', 'note' => translate('On a paid or gifted package'), 'url' => $admin->can('show_members') ? route('premium.members.index') : null],
                ['label' => translate('Free Members'), 'value' => $memberCounts['free'], 'icon' => 'la-user', 'tone' => 'teal', 'note' => translate('No premium package yet'), 'url' => $admin->can('show_members') ? route('free.members.index') : null],
                ['label' => translate('Blocked Members'), 'value' => $memberCounts['blocked'], 'icon' => 'la-user-slash', 'tone' => 'slate', 'note' => translate('Cannot use their account'), 'url' => $admin->can('blocked_member_show') ? route('filterbyStatus', 'blocked') : null],
            ];

            $queueItems = collect([
                ['can' => $admin->can('pending_member_show'), 'count' => $queues['pending_members'], 'label' => translate('Members to review'), 'icon' => 'la-user-check', 'url' => route('filterbyStatus', 'pending')],
                ['can' => $admin->can('show_unapproved_profile_picrures'), 'count' => $queues['pending_photos'], 'label' => translate('Photos to approve'), 'icon' => 'la-image', 'url' => route('unapproved_profile_pictures')],
                ['can' => $admin->can('view_reported_profile'), 'count' => $analytics['reports'], 'label' => translate('Profile reports'), 'icon' => 'la-flag', 'url' => route('reported_members', 'all')],
                ['can' => $admin->can('show_package_payments'), 'count' => $queues['refund_requests'], 'label' => translate('Refund requests'), 'icon' => 'la-file-invoice-dollar', 'url' => route('admin.payment_refunds.index')],
                ['can' => true, 'count' => $queues['help_chats'], 'label' => translate('Unread help messages'), 'icon' => 'la-comments', 'url' => route('admin.help-chat.index')],
            ])->where('can', true);

            $matchStats = [
                [translate('Interests sent'), $analytics['total_interests'], number_format($analytics['interests_this_month']).' '.translate('sent this month')],
                [translate('Pending requests'), $analytics['pending_interests'], translate('Waiting for a response')],
                [translate('Accepted matches'), $analytics['accepted_matches'], translate('Successful proposal outcomes')],
                [translate('Closed or rejected'), $analytics['rejected_or_closed_interests'], translate('Rejected, withdrawn, cancelled, or expired')],
                [translate('Shortlisted profiles'), $analytics['shortlisted_profiles'], translate('Total shortlist actions')],
                [translate('Profile views'), $analytics['profile_views'], translate('Discovery activity recorded')],
                [translate('Active members'), $analytics['active_members_last_7_days'], translate('Logged in during the last 7 days')],
                [translate('Paid subscriptions'), $analytics['paid_subscriptions'], translate('Successful package payments')],
            ];

            $months = collect(range(1, 12))->map(fn ($m) => \Carbon\Carbon::create(null, $m, 1)->translatedFormat('M'))->all();
            $happy_stories = \App\Models\HappyStory::with('user')->where('approved', 1)->latest()->limit(4)->get();
            $approvedStories = \App\Models\HappyStory::where('approved', 1)->count();
            $pendingStories = \App\Models\HappyStory::where('approved', 0)->count();
        @endphp

        @if(env('MAIL_USERNAME') == null && env('MAIL_PASSWORD') == null)
            <div class="alert alert-danger">
                {{ translate('Please Configure SMTP Setting to work all email sending functionality') }},
                <a class="alert-link ml-1" href="{{ route('smtp_settings') }}">{{ translate('Configure Now') }}</a>
            </div>
        @endif

        <header class="hq-dash-head">
            <div>
                <h1>{{ $greeting }}, {{ $admin->first_name }}</h1>
                <p>{{ now()->translatedFormat('l, j F Y') }}</p>
            </div>
            <div class="hq-dash-actions">
                <a href="{{ route('admin.v1_platform') }}" class="btn btn-soft-primary">{{ translate('AI control center') }}</a>
                @can('create_member')
                    <a href="{{ route('members.create') }}" class="btn btn-primary"><i class="las la-plus mr-1"></i>{{ translate('Add New Member') }}</a>
                @endcan
            </div>
        </header>

        <section class="hq-grid hq-grid-4" aria-label="{{ translate('Members') }}">
            @foreach ($memberTiles as $tile)
                <{{ $tile['url'] ? 'a' : 'div' }} class="hq-tile hq-tone-{{ $tile['tone'] }}" @if($tile['url']) href="{{ $tile['url'] }}" @endif>
                    <span class="hq-tile-icon"><i class="las {{ $tile['icon'] }}" aria-hidden="true"></i></span>
                    <span class="hq-tile-label">{{ $tile['label'] }}</span>
                    <strong class="hq-tile-value">{{ number_format($tile['value']) }}</strong>
                    <span class="hq-tile-note">{{ $tile['note'] }}</span>
                </{{ $tile['url'] ? 'a' : 'div' }}>
            @endforeach
        </section>

        <div class="hq-grid hq-grid-main">
            <section class="card">
                <div class="card-header">
                    <h2 class="h6 mb-0">{{ translate('Earnings') }} {{ now()->year }}</h2>
                </div>
                <div class="card-body">
                    <div class="hq-earn">
                        <div class="hq-earn-main"><span>{{ translate('Total earnings') }}</span><strong>{{ single_price($earnings['total']) }}</strong></div>
                        <div><span>{{ translate('Last 30 days') }}</span><strong>{{ single_price($earnings['last_30_days']) }}</strong></div>
                        <div><span>{{ translate('Last 6 months') }}</span><strong>{{ single_price($earnings['last_6_months']) }}</strong></div>
                        <div><span>{{ translate('Last 12 months') }}</span><strong>{{ single_price($earnings['last_12_months']) }}</strong></div>
                    </div>
                    <div class="hq-chart"><canvas id="chart-1" role="img" aria-label="{{ translate('Monthly earnings') }} {{ now()->year }}"></canvas></div>
                    <details class="hq-chart-table">
                        <summary>{{ translate('View as table') }}</summary>
                        <table class="table table-sm mb-0">
                            <thead><tr><th>{{ translate('Month') }}</th><th class="text-right">{{ translate('Earnings') }}</th></tr></thead>
                            <tbody>
                                @foreach ($months as $i => $month)
                                    <tr><td>{{ $month }}</td><td class="text-right">{{ single_price($monthlyEarnings[$i]) }}</td></tr>
                                @endforeach
                            </tbody>
                        </table>
                    </details>
                </div>
            </section>

            <section class="card">
                <div class="card-header"><h2 class="h6 mb-0">{{ translate('Needs your attention') }}</h2></div>
                <div class="hq-queue">
                    @foreach ($queueItems as $item)
                        <a href="{{ $item['url'] }}" class="{{ $item['count'] > 0 ? 'has-work' : '' }}">
                            <i class="las {{ $item['icon'] }}" aria-hidden="true"></i>
                            <span>{{ $item['label'] }}</span>
                            <strong>{{ number_format($item['count']) }}</strong>
                            <i class="las la-angle-right" aria-hidden="true"></i>
                        </a>
                    @endforeach
                </div>
            </section>
        </div>

        <section class="card">
            <div class="card-header"><h2 class="h6 mb-0">{{ translate('Matchmaking activity') }}</h2></div>
            <div class="hq-stats">
                @foreach ($matchStats as [$label, $value, $note])
                    <div><span>{{ $label }}</span><strong>{{ number_format($value) }}</strong><small>{{ $note }}</small></div>
                @endforeach
            </div>
        </section>

        <section class="card">
            <div class="card-header">
                <h2 class="h6 mb-0">{{ translate('Happy Stories') }}</h2>
                <span class="text-muted">{{ number_format($approvedStories) }} {{ translate('approved') }}, {{ number_format($pendingStories) }} {{ translate('pending') }}</span>
            </div>
            <div class="card-body">
                @if ($happy_stories->isEmpty())
                    <p class="text-muted mb-0">{{ translate('Approved stories will appear here.') }}</p>
                @else
                    <div class="hq-grid hq-grid-4 mb-0">
                        @foreach ($happy_stories as $happy_story)
                            <a href="{{ route('story_details', $happy_story->id) }}" class="hq-story">
                                <img src="{{ uploaded_asset(explode(',', (string) $happy_story->photos)[0]) }}" alt="" loading="lazy" onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                                <strong>{{ trim(($happy_story->user?->first_name ?? '').' & '.$happy_story->partner_name, ' &') }}</strong>
                                <span>{{ $happy_story->title }}</span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    @endcan
@endsection

@section('script')
@can('admin_dashboard')
<script type="text/javascript">
    (function () {
        var labels = @json($months), money = @json(array_map(fn ($v) => single_price($v), $monthlyEarnings));
        var font = "'Plus Jakarta Sans', sans-serif";
        AIZ.plugins.chart('#chart-1', {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    data: @json($monthlyEarnings),
                    backgroundColor: '#a5134f',
                    hoverBackgroundColor: '#7d0c3a'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                legend: { display: false },
                hover: { mode: 'index', intersect: false },
                tooltips: {
                    mode: 'index', intersect: false, displayColors: false,
                    backgroundColor: '#2b1a22', titleFontFamily: font, bodyFontFamily: font, xPadding: 12, yPadding: 10, cornerRadius: 8,
                    callbacks: { label: function (item) { return money[item.index]; } }
                },
                scales: {
                    xAxes: [{ maxBarThickness: 24, gridLines: { display: false }, ticks: { fontFamily: font, fontColor: '#74636b', fontSize: 11, maxRotation: 0, autoSkip: true, autoSkipPadding: 8 } }],
                    yAxes: [{
                        gridLines: { color: '#f1e8ec', drawBorder: false, zeroLineColor: '#dccdd4' },
                        ticks: { beginAtZero: true, maxTicksLimit: 5, padding: 8, fontFamily: font, fontColor: '#74636b', fontSize: 11,
                            callback: function (v) { return Number(v).toLocaleString(); } }
                    }]
                }
            }
        });
    }());
</script>
@endcan
@endsection
