@extends('admin.layouts.app')
@section('content')
    @can('admin_dashboard')
        @php
            $admin = auth()->user();
            $total = max(1, $analytics['total_members']);
            $share = fn ($count) => round($count / $total * 100).'%';

            $tiles = [
                ['label' => translate('Total members'), 'value' => number_format($analytics['total_members']), 'icon' => 'la-users', 'strong' => '+'.number_format($analytics['new_members_this_month']), 'note' => translate('joined this month')],
                ['label' => translate('Premium members'), 'value' => number_format($memberCounts['premium']), 'icon' => 'la-crown', 'strong' => $share($memberCounts['premium']), 'note' => translate('of all members')],
                ['label' => translate('Active this week'), 'value' => number_format($analytics['active_members_last_7_days']), 'icon' => 'la-user-check', 'strong' => $share($analytics['active_members_last_7_days']), 'note' => translate('of all members')],
                ['label' => translate('Total earnings'), 'value' => single_price($earnings['total']), 'icon' => 'la-wallet', 'strong' => single_price($earnings['last_30_days']), 'note' => translate('in the last 30 days')],
            ];

            $months = collect(range(1, 12))->map(fn ($m) => \Carbon\Carbon::create(null, $m, 1)->translatedFormat('M'))->all();
            $charts = [
                ['id' => 'members', 'type' => 'bar', 'title' => translate('New members'), 'sub' => translate('Registrations by month'), 'values' => $monthly['members'], 'text' => array_map(fn ($v) => number_format($v), $monthly['members']), 'foot' => number_format($analytics['new_members_this_month']).' '.translate('joined this month')],
                ['id' => 'earnings', 'type' => 'line', 'title' => translate('Earnings'), 'sub' => translate('Paid packages by month'), 'values' => $monthly['earnings'], 'text' => array_map(fn ($v) => single_price($v), $monthly['earnings']), 'foot' => number_format($analytics['paid_subscriptions']).' '.translate('package payments so far')],
                ['id' => 'interests', 'type' => 'line', 'title' => translate('Interests sent'), 'sub' => translate('Interests and proposals by month'), 'values' => $monthly['interests'], 'text' => array_map(fn ($v) => number_format($v), $monthly['interests']), 'foot' => number_format($analytics['interests_this_month']).' '.translate('sent this month')],
            ];

            $queueItems = collect([
                ['can' => $admin->can('pending_member_show'), 'count' => $queues['pending_members'], 'label' => translate('Members to review'), 'icon' => 'la-user-check', 'url' => route('filterbyStatus', 'pending')],
                ['can' => $admin->can('show_unapproved_profile_picrures'), 'count' => $queues['pending_photos'], 'label' => translate('Photos to approve'), 'icon' => 'la-image', 'url' => route('unapproved_profile_pictures')],
                ['can' => true, 'count' => $queues['help_chats'], 'label' => translate('Unread help messages'), 'icon' => 'la-comments', 'url' => route('admin.help-chat.index')],
                ['can' => $admin->can('show_package_payments'), 'count' => $queues['refund_requests'], 'label' => translate('Refund requests'), 'icon' => 'la-file-invoice-dollar', 'url' => route('admin.payment_refunds.index')],
                ['can' => $admin->can('view_reported_profile'), 'count' => $analytics['reports'], 'label' => translate('Profile reports'), 'icon' => 'la-flag', 'url' => route('reported_members', 'all')],
            ])->where('can', true);

            $stats = [
                translate('Pending interests') => $analytics['pending_interests'],
                translate('Accepted matches') => $analytics['accepted_matches'],
                translate('Closed or rejected') => $analytics['rejected_or_closed_interests'],
                translate('Shortlisted profiles') => $analytics['shortlisted_profiles'],
                translate('Profile views') => $analytics['profile_views'],
                translate('Free members') => $memberCounts['free'],
                translate('Blocked members') => $memberCounts['blocked'],
                translate('Approved happy stories') => \App\Models\HappyStory::where('approved', 1)->count(),
            ];
        @endphp

        @if(env('MAIL_USERNAME') == null && env('MAIL_PASSWORD') == null)
            <div class="alert alert-danger">
                {{ translate('Please Configure SMTP Setting to work all email sending functionality') }},
                <a class="alert-link ml-1" href="{{ route('smtp_settings') }}">{{ translate('Configure Now') }}</a>
            </div>
        @endif

        <header class="hq-dash-head">
            <div>
                <h1>{{ translate('Dashboard') }}</h1>
                <p>{{ translate('Members, earnings and matchmaking at a glance.') }}</p>
            </div>
            @can('create_member')
                <a href="{{ route('members.create') }}" class="btn btn-primary"><i class="las la-plus mr-1" aria-hidden="true"></i>{{ translate('Add New Member') }}</a>
            @endcan
        </header>

        <div class="hq-grid hq-grid-4">
            @foreach ($tiles as $tile)
                <section class="card hq-kpi">
                    <div class="hq-kpi-top"><span>{{ $tile['label'] }}</span><strong>{{ $tile['value'] }}</strong></div>
                    <i class="las {{ $tile['icon'] }} hq-kpi-icon" aria-hidden="true"></i>
                    <div class="hq-kpi-foot"><b>{{ $tile['strong'] }}</b> {{ $tile['note'] }}</div>
                </section>
            @endforeach
        </div>

        <div class="hq-grid hq-grid-3">
            @foreach ($charts as $chart)
                <section class="card hq-chart-card">
                    <h2>{{ $chart['title'] }}</h2>
                    <p>{{ $chart['sub'] }}, {{ now()->year }}</p>
                    <div class="hq-chart"><canvas id="chart-{{ $chart['id'] }}" aria-hidden="true"></canvas></div>
                    <div class="sr-only"><table>
                        <caption>{{ $chart['title'] }} {{ now()->year }}</caption>
                        @foreach ($months as $i => $month)
                            <tr><th scope="row">{{ $month }}</th><td>{{ $chart['text'][$i] }}</td></tr>
                        @endforeach
                    </table></div>
                    <div class="hq-chart-foot"><i class="las la-clock" aria-hidden="true"></i>{{ $chart['foot'] }}</div>
                </section>
            @endforeach
        </div>

        <div class="hq-grid hq-grid-main">
            @can('show_members')
                <section class="card">
                    <div class="hq-panel-head">
                        <div>
                            <h2>{{ translate('New members') }}</h2>
                            <p>{{ translate('The latest people to register.') }}</p>
                        </div>
                        @can('approved_member_show')
                            <a href="{{ route('filterbyStatus', 'approved') }}">{{ translate('View all') }}</a>
                        @endcan
                    </div>
                    <div class="table-responsive">
                        <table class="table hq-members mb-0">
                            <thead><tr><th>{{ translate('Member') }}</th><th>{{ translate('Package') }}</th><th>{{ translate('Verification') }}</th><th>{{ translate('Joined') }}</th><th><span class="sr-only">{{ translate('Options') }}</span></th></tr></thead>
                            <tbody>
                                @foreach ($recentMembers as $member)
                                    <tr>
                                        <td>
                                            <div class="hq-member">
                                                <img src="{{ uploaded_asset($member->photo) ?: static_asset('assets/img/avatar-place.png') }}" alt="" loading="lazy" onerror="this.onerror=null;this.src='{{ static_asset('assets/img/avatar-place.png') }}';">
                                                <div>{{ trim($member->first_name.' '.$member->last_name) }}<small>{{ $member->code }}</small></div>
                                            </div>
                                        </td>
                                        <td>{{ $member->membership == 2 ? translate('Premium') : translate('Free') }}</td>
                                        <td><span class="badge badge-inline badge-{{ $member->approved == 1 ? 'success' : 'warning' }}">{{ $member->approved == 1 ? translate('Approved') : translate('Pending') }}</span></td>
                                        <td class="text-muted text-nowrap">{{ $member->created_at?->diffForHumans() }}</td>
                                        <td class="text-right">
                                            @can('view_member_profile')
                                                <a href="{{ route('members.show', encrypt($member->id)) }}">{{ translate('View') }}</a>
                                            @endcan
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>
            @endcan

            <section class="card">
                <div class="hq-panel-head">
                    <div>
                        <h2>{{ translate('Needs your attention') }}</h2>
                        <p>{{ number_format($queueItems->sum('count')) }} {{ translate('waiting in total') }}</p>
                    </div>
                </div>
                <ul class="hq-timeline">
                    @foreach ($queueItems as $item)
                        <li>
                            <a href="{{ $item['url'] }}" class="{{ $item['count'] > 0 ? 'has-work' : '' }}">
                                <i class="las {{ $item['icon'] }}" aria-hidden="true"></i>
                                <span><strong>{{ $item['label'] }}</strong><small>{{ $item['count'] > 0 ? number_format($item['count']).' '.translate('waiting') : translate('Nothing waiting') }}</small></span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </section>
        </div>

        <section class="card">
            <div class="hq-panel-head"><div><h2>{{ translate('Matchmaking and accounts') }}</h2><p>{{ translate('Totals since launch.') }}</p></div></div>
            <dl class="hq-stats">
                @foreach ($stats as $label => $value)
                    <div><dt>{{ $label }}</dt><dd>{{ number_format($value) }}</dd></div>
                @endforeach
            </dl>
        </section>
    @endcan
@endsection

@section('script')
@can('admin_dashboard')
<script type="text/javascript">
    (function () {
        var months = @json($months), charts = @json($charts), font = 'Inter, sans-serif', wine = '#a5134f';
        charts.forEach(function (chart) {
            var line = chart.type === 'line';
            AIZ.plugins.chart('#chart-' + chart.id, {
                type: chart.type,
                data: {
                    labels: months,
                    datasets: [{
                        data: chart.values,
                        backgroundColor: line ? 'transparent' : wine,
                        hoverBackgroundColor: line ? 'transparent' : '#7d0c3a',
                        borderColor: wine, borderWidth: line ? 2 : 0, lineTension: 0,
                        pointRadius: line ? 3 : 0, pointHoverRadius: 5, pointBackgroundColor: wine, pointBorderColor: '#fff', pointHitRadius: 14
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    legend: { display: false },
                    layout: { padding: { top: 6, right: 6 } },
                    hover: { mode: 'index', intersect: false },
                    tooltips: {
                        mode: 'index', intersect: false, displayColors: false, backgroundColor: '#2a1c23',
                        titleFontFamily: font, bodyFontFamily: font, xPadding: 12, yPadding: 9, cornerRadius: 8,
                        callbacks: { label: function (item) { return chart.text[item.index]; } }
                    },
                    scales: {
                        xAxes: [{ maxBarThickness: 18, gridLines: { display: false }, ticks: { fontFamily: font, fontColor: '#75666d', fontSize: 11, maxRotation: 0, autoSkip: true, autoSkipPadding: 6 } }],
                        yAxes: [{
                            gridLines: { color: '#f1e9ec', drawBorder: false, zeroLineColor: '#dccfd5' },
                            ticks: { beginAtZero: true, suggestedMax: 4, maxTicksLimit: 5, precision: 0, padding: 8, fontFamily: font, fontColor: '#75666d', fontSize: 11,
                                callback: function (v) { return Number(v).toLocaleString(); } }
                        }]
                    }
                }
            });
        });
    }());
</script>
@endcan
@endsection
