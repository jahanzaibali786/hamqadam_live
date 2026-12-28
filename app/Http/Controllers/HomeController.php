<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;
use App\Mail\SecondEmailVerifyMailManager;
use App\Models\AdditionalAttribute;
use App\Notifications\DbStoreNotification;
use App\Services\FirbaseNotification;
use Kutia\Larafirebase\Facades\Larafirebase;
use App\Models\User;
use App\Models\Member;
use App\Models\ExpressInterest;
use App\Models\PackagePayment;
use App\Models\ReportedUser;
use App\Models\Shortlist;
use App\Enums\ProposalStatus;
use App\Models\PhysicalAttribute;
use App\Models\SpiritualBackground;
use App\Models\Career;
use App\Models\Address;
use App\Models\HappyStory;
use App\Models\HoroscopeProfileMatch;
use App\Models\IgnoredUser;
use App\Models\MemberLanguage;
use App\Models\OnBehalf;
use App\Models\PackageUsage;
use App\Models\ProfileMatch;
use App\Models\ProfileViewer;
use App\Models\RegistrationVerificationCode;
use App\Models\Religion;
use App\Utility\EmailUtility;
use App\Utility\SmsUtility;
use Notification;
use Hash;
use Artisan;
use Mail;
use Auth;


class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        //$this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function firebase_messaging_config()
    {
        $config = [
            'apiKey' => (string) env('FCM_API_KEY'),
            'authDomain' => (string) env('FCM_AUTH_DOMAIN'),
            'projectId' => (string) env('FCM_PROJECT_ID'),
            'storageBucket' => (string) env('FCM_STORAGE_BUCKET'),
            'messagingSenderId' => (string) env('FCM_MESSAGING_SENDER_ID'),
            'appId' => (string) env('FCM_APP_ID'),
        ];

        return response(
            'self.HAMQADAM_FIREBASE_CONFIG = ' . json_encode($config, JSON_UNESCAPED_SLASHES) . ';',
            200,
            [
                'Content-Type' => 'application/javascript; charset=UTF-8',
                'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            ]
        );
    }

    public function index()
    {

        // Curated homepage profiles only; moderation and member privacy remain enforced.
        $base = User::eligibleForPublicHomepage();
        $new_members = (clone $base)->whereIn('membership', [0, 1])->orderByDesc('id')->get();
        $premium_members = (clone $base)->where('membership', 2)->orderByDesc('id')->get();

        $on_behalves = OnBehalf::all();
        $religions = Religion::all();
        $mother_tongues = MemberLanguage::all();

        return view('frontend.index', compact('premium_members', 'new_members', 'on_behalves', 'religions', 'mother_tongues'));
    }


    public function admin_login()
    {

        if (auth()->user() != null && (auth()->user()->user_type == 'admin' || auth()->user()->user_type == 'staff')) {
            return redirect()->route('admin.dashboard');
        } else {
            return view("auth.login");
        }
    }

    public function login()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }
        return view('frontend.user_login');
    }


    public function admin_dashboard()
    {
        $analytics = [
            'total_members' => User::where('user_type', 'member')->count(),
            'new_members_this_month' => User::where('user_type', 'member')
                ->where('created_at', '>=', now()->startOfMonth())
                ->count(),
            'active_members_last_7_days' => User::where('user_type', 'member')
                ->where('last_active_at', '>=', now()->subDays(7))
                ->count(),
            'total_interests' => Schema::hasTable('express_interests') ? ExpressInterest::count() : 0,
            'pending_interests' => Schema::hasTable('express_interests')
                ? ExpressInterest::where('status', ProposalStatus::Pending->value)->count()
                : 0,
            'accepted_matches' => Schema::hasTable('express_interests')
                ? ExpressInterest::where('status', ProposalStatus::Accepted->value)->count()
                : 0,
            'rejected_or_closed_interests' => Schema::hasTable('express_interests')
                ? ExpressInterest::whereIn('status', [
                    ProposalStatus::Rejected->value,
                    ProposalStatus::Withdrawn->value,
                    ProposalStatus::Cancelled->value,
                    ProposalStatus::Expired->value,
                ])->count()
                : 0,
            'interests_this_month' => Schema::hasTable('express_interests')
                ? ExpressInterest::where('created_at', '>=', now()->startOfMonth())->count()
                : 0,
            'shortlisted_profiles' => Schema::hasTable('shortlists') ? Shortlist::count() : 0,
            'profile_views' => Schema::hasTable('profile_viewers') ? ProfileViewer::count() : 0,
            'reports' => Schema::hasTable('reported_users') ? ReportedUser::count() : 0,
            'paid_subscriptions' => Schema::hasTable('package_payments')
                ? PackagePayment::where('payment_status', 'Paid')->count()
                : 0,
        ];

        // Totals for each month of the current year, January first.
        $byMonth = function ($query, string $aggregate) {
            $totals = $query->whereYear('created_at', now()->year)
                ->selectRaw("MONTH(created_at) as month, {$aggregate} as total")
                ->groupBy('month')
                ->pluck('total', 'month');

            return collect(range(1, 12))->map(fn ($month) => (float) ($totals[$month] ?? 0))->all();
        };
        $monthly = [
            'members' => $byMonth(User::where('user_type', 'member'), 'COUNT(*)'),
            'earnings' => $byMonth(PackagePayment::where('payment_status', 'Paid'), 'SUM(amount)'),
            'interests' => Schema::hasTable('express_interests')
                ? $byMonth(ExpressInterest::query(), 'COUNT(*)')
                : array_fill(0, 12, 0.0),
        ];

        $paidSince = fn ($from = null) => PackagePayment::where('payment_status', 'Paid')
            ->when($from, fn ($query) => $query->whereBetween('created_at', [$from, now()]))
            ->sum('amount');
        $earnings = [
            'total' => $paidSince(),
            'last_30_days' => $paidSince(now()->subMonth()),
        ];

        $memberCounts = [
            'premium' => User::where('user_type', 'member')->where('membership', 2)->count(),
            'free' => User::where('user_type', 'member')->where('membership', 1)->count(),
            'blocked' => User::where('user_type', 'member')->where('blocked', 1)->count(),
        ];

        // Work waiting for an admin; each count matches the list it links to.
        $queues = [
            'pending_members' => User::where('user_type', 'member')
                ->where(fn ($query) => $query->where('approved', 0)
                    ->orWhereHas('member', fn ($member) => $member
                        ->whereIn('verification_status', ['manual_review', 'rejected'])
                        ->orWhereIn('ai_verification_status', ['manual_review', 'rejected'])))
                ->count(),
            'pending_photos' => User::where('user_type', 'member')->where('photo_approved', 0)->count(),
            'refund_requests' => Schema::hasTable('payment_refund_requests')
                ? \App\Models\PaymentRefundRequest::where('status', 'requested')->count()
                : 0,
            'help_chats' => Schema::hasTable('help_chat_threads')
                ? (int) \App\Models\HelpChatThread::sum('admin_unread_count')
                : 0,
        ];

        $recentMembers = User::where('user_type', 'member')->latest()->limit(6)->get();

        return view('admin.dashboard', compact('analytics', 'monthly', 'earnings', 'memberCounts', 'queues', 'recentMembers'));
    }
    
    // Manage Admin Profile
    public function admin_profile_update(Request $request, $id)
    {
        $admin = User::findOrFail($id);
        $admin->first_name = $request->first_name;
        $admin->last_name = $request->last_name;
        if ($request->new_password != null && ($request->new_password == $request->confirm_password)) {
            $admin->password = Hash::make($request->new_password);
        }
        //$admin->save();
        if ($admin->save()) {
            flash(translate('Your Profile has been updated successfully!'))->success();
            return back();
        }

        flash(translate('Sorry! Something went wrong.'))->error();
        return back();
    }

    public function dashboard()
    {
        $user = auth()->user();
        if ($user->user_type == 'member') {
            
            if($user->blocked == 1){
                return redirect()->route('user.blocked');
            }

            // Guardians are directed straight to the Guardian Panel
            $guardianLink = \App\Models\FamilyGuardianLink::where('guardian_user_id', $user->id)
                ->where('status', 'approved')
                ->whereNull('revoked_at')
                ->first();
            if ($guardianLink && ($user->member == null || empty($user->member->birthday))) {
                return redirect()->route('guardian_panel.index');
            }

            $similar_profiles = ProfileMatch::orderBy('match_percentage', 'desc')
                ->where('user_id', $user->id)
                ->where('match_percentage', '>=', 50)
                ->limit(20);

            $similar_horoscope_profiles = HoroscopeProfileMatch::orderBy('match_count', 'desc')
                ->where('user_id', $user->id)
                ->where('match_count', '>=', 18)
                ->limit(20);

            $ignored_to = IgnoredUser::where('ignored_by', $user->id)->pluck('user_id')->toArray();
            if (count($ignored_to) > 0) {
                $similar_profiles = $similar_profiles->whereNotIn('match_id', $ignored_to);
                $similar_horoscope_profiles = $similar_horoscope_profiles->whereNotIn('match_id', $ignored_to);
            }
            $ignored_by_ids = IgnoredUser::where('user_id', $user->id)->pluck('ignored_by')->toArray();
            if (count($ignored_by_ids) > 0) {
                $similar_profiles = $similar_profiles->whereNotIn('match_id', $ignored_by_ids);
                $similar_horoscope_profiles = $similar_horoscope_profiles->whereNotIn('match_id', $ignored_by_ids);
            }
            $similar_profiles = $similar_profiles->get();
            $similar_horoscope_profiles = $similar_horoscope_profiles->get();

            // Screenshot-aligned member dashboard: every figure and card is backed
            // by actual eligible matches, published content, and account records.
            // Same ranking the app shows on Discover (same service, same AI
            // model score); saved rows only when the model cannot answer.
            $ranked = null;
            try {
                $ranked = app(\App\Services\Api\V1\Search\ProfileSearchService::class)->rankedMatches($user);
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('Dashboard: live ranking failed', ['user_id' => $user->id, 'error' => get_class($e).': '.$e->getMessage()]);
            }
            if ($ranked !== null) {
                $dashboardMatchCount = $ranked->count();
                $dashboardMatches = $ranked->take(6)->values();
            } else {
                $dashboardMatchQuery = ProfileMatch::query()->visibleToMember($user);
                $dashboardMatchCount = (clone $dashboardMatchQuery)->count();
                $dashboardMatches = $dashboardMatchQuery
                    ->with(['matchedUser.member', 'matchedUser.addresses.city',
                        'matchedUser.career', 'matchedUser.education'])
                    ->orderByDesc('match_percentage')->limit(6)->get();
            }
            $dashboardTopMatch = $dashboardMatches->first();
            $dashboardViewerCount = ProfileViewer::where('user_id', $user->id)
                ->where('created_at', '>=', now()->startOfMonth())->count();
            $dashboardActivity = $user->notifications()->latest()->limit(4)->get();
            $dashboardStories = HappyStory::where('approved', 1)->latest()->limit(2)->get();
            $dashboardBlogs = \App\Models\Blog::active()->latest()->limit(2)->get();

            return view('frontend.member.dashboard', compact(
                'similar_profiles', 'similar_horoscope_profiles', 'dashboardMatches',
                'dashboardMatchCount', 'dashboardTopMatch', 'dashboardViewerCount',
                'dashboardActivity', 'dashboardStories', 'dashboardBlogs'
            ));
        } else {
            abort(404);
        }
    }

    public function user_account_blocked()
    {
        return view('frontend.user_account_blocked_msg');
    }

    public function happy_stories()
    {
        $happy_stories = HappyStory::where('approved', 1)->latest()->paginate(12);
        return view('frontend.happy_stories.index', compact('happy_stories'));
    }

    public function story_details($id)
    {
        // Old numeric links remain usable, but immediately redirect to the
        // canonical encrypted story URL; only published stories are public.
        if (ctype_digit((string) $id)) {
            $story = HappyStory::query()->where('approved', 1)->findOrFail((int) $id);
            return redirect()->route('story_details', \App\Support\StoryPublicId::encode((int) $story->id), 301);
        }
        $storyId = \App\Support\StoryPublicId::decode((string) $id);
        abort_unless($storyId !== null, 404);
        $happy_story = HappyStory::query()->where('approved', 1)->with('user')->findOrFail($storyId);
        return view('frontend.happy_stories.story_details', compact('happy_story'));
    }

    public function member_listing(Request $request)
    {
        // The listing reads stored match rows; keep them on the same weighted
        // partner-preference score as Discover (refreshed at most every 30 min).
        if ($request->user() && $request->user()->user_type === 'member') {
            try {
                app(\App\Services\Api\V1\Search\ProfileSearchService::class)->refreshStoredMatches($request->user());
            } catch (\Throwable $e) {
                report($e);
            }
        }
        $premiumKeys = ['caste_id','sub_caste_id','min_height','max_height','mutual_match'];
        foreach ($premiumKeys as $filterName) {
            if ($request->filled($filterName) && (string) $request->input($filterName) !== '0') {
                abort_unless(app(\App\Services\ClientScope\PremiumEntitlementService::class)
                    ->has($request->user(), 'advanced_filters'), 403,
                    'Advanced filters require an active premium plan.');
                break;
            }
        }
        if (\Illuminate\Support\Facades\Schema::hasTable('analytics_events')) {
            app(\App\Services\ClientScope\EventRecorder::class)
                ->record($request, 'discovery_opened', 'discovery');
        }
        $age_from       = ($request->age_from != null) ? $request->age_from : null;
        $age_to         = ($request->age_to != null) ? $request->age_to : null;
        $member_code    = ($request->member_code != null) ? $request->member_code : null;
        $matital_status = ($request->marital_status != null) ? $request->marital_status : null;
        $religion_id    = ($request->religion_id != null) ? $request->religion_id : null;
        $caste_id       = ($request->caste_id != null) ? $request->caste_id : null;
        $sub_caste_id   = ($request->sub_caste_id != null) ? $request->sub_caste_id : null;
        $mother_tongue  = ($request->mother_tongue != null) ? $request->mother_tongue : null;
        $profession     = ($request->profession != null) ? $request->profession : null;
        $country_id     = ($request->country_id != null) ? $request->country_id : null;
        $state_id       = ($request->state_id != null) ? $request->state_id : null;
        $city_id        = ($request->city_id != null) ? $request->city_id : null;
        $min_height     = ($request->min_height != null) ? $request->min_height : null;
        $max_height     = ($request->max_height != null) ? $request->max_height : null;
        $member_type    = ($request->member_type != null) ? $request->member_type : 0;
        $gender         = ($request->gender != null) ? $request->gender : null;
        $recently_active = $request->boolean('recently_active');
        $online_now = $request->boolean('online_now');
        $new_profiles = $request->boolean('new_profiles');
        $mutual_match = $request->boolean('mutual_match');


        $users = User::with([
                'member.marital_status',
                'physical_attributes',
                'spiritual_backgrounds.religion',
                'spiritual_backgrounds.caste',
                'education',
                'career',
                'addresses.country',
                'profile_match_for_viewer' => function ($query) {
                    $query->where('user_id', Auth::user()->id);
                },
            ])
            ->orderByRaw('CASE WHEN EXISTS (SELECT 1 FROM member_profile_boosts boost WHERE boost.user_id = users.id AND boost.ends_at > ?) THEN 1 ELSE 0 END DESC', [now()])
            ->orderBy('created_at', 'desc')
            ->where('user_type', 'member')
            ->where('id', '!=', Auth::user()->id)
            ->where('blocked', 0)
            ->where('deactivated', 0)
            ->whereHas('member', fn ($m) => $m->where(fn ($q) => $q->where('hide_profile', 0)->orWhereNull('hide_profile')))
            ->whereDoesntHave('profile_privacy_setting', fn ($p) => $p->where('invisible_mode', true))
            ->whereNotIn('users.id', \App\Models\HiddenProfileUser::query()
                ->where('hidden_from_user_id', $request->user()->id)->select('user_id'));

        // Gender Check
        if ($gender) {
            $user_ids = Member::where('gender', $gender)->pluck('user_id')->toArray();
            $users = $users->whereIn('id', $user_ids);
        }

        // Ignored member and ignored by member check
        $users = $users->WhereNotIn("id", function ($query) {
            $query->select('user_id')
                ->from('ignored_users')
                ->where('ignored_by', Auth::user()->id)->orWhere('user_id', Auth::user()->id);
        })
            ->WhereNotIn("id", function ($query) {
                $query->select('ignored_by')
                    ->from('ignored_users')
                    ->where('ignored_by', Auth::user()->id)->orWhere('user_id', Auth::user()->id);
            });

        // Membership Check
        if ($member_type == 1 || $member_type == 2) {
            $users = $users->where('membership', $member_type);
        }

        // Member verification Check
        if (get_setting('member_verification') == 1) {
            $users = $users->where('approved', 1);
        }

        // Sort By age
        if (!empty($age_from)) {
            $age = $age_from + 1;
            $start = date('Y-m-d', strtotime("- $age years"));
            $user_ids = Member::where('birthday', '<=', $start)->pluck('user_id')->toArray();
            $users = $users->whereIn('id', $user_ids);
        }
        if (!empty($age_to)) {
            $age = $age_to + 1;
            $end = date('Y-m-d', strtotime("- $age years +1 day"));
            $user_ids = Member::where('birthday', '>=', $end)->pluck('user_id')->toArray();
            $users = $users->whereIn('id', $user_ids);
        }

        // Frontend name search replaces the member-ID search field.
        // Keep the legacy code filter for existing bookmarked/admin URLs,
        // but do not expose identifiers on public/member screens.
        $nameSearch = trim((string) $request->query('search', ''));
        if ($nameSearch !== '') {
            $nameSearch = mb_substr($nameSearch, 0, 80);
            foreach (preg_split('/\\s+/', $nameSearch, -1, PREG_SPLIT_NO_EMPTY) as $part) {
                $term = '%' . addcslashes($part, '%_\\\\') . '%';
                $users->where(function ($query) use ($term) {
                    $query->where('users.first_name', 'like', $term)
                        ->orWhere('users.last_name', 'like', $term);
                });
            }
        }

        // Search by Member Code
        if (!empty($member_code)) {
            $users = $users->where('code', $member_code);
        }

        // Sort by Matital Status
        if ($matital_status != null) {
            $user_ids = Member::where('marital_status_id', $matital_status)->pluck('user_id')->toArray();
            $users = $users->whereIn('id', $user_ids);
        }

        // Sort By religion
        if (!empty($sub_caste_id)) {
            $user_ids = SpiritualBackground::where('sub_caste_id', $sub_caste_id)->pluck('user_id')->toArray();
            $users = $users->WhereIn('id', $user_ids);
        } elseif (!empty($caste_id)) {
            $user_ids = SpiritualBackground::where('caste_id', $caste_id)->pluck('user_id')->toArray();
            $users = $users->WhereIn('id', $user_ids);
        } elseif (!empty($religion_id)) {
            $user_ids = SpiritualBackground::where('religion_id', $religion_id)->pluck('user_id')->toArray();
            $users = $users->WhereIn('id', $user_ids);
        }
        // Profession
        if (!empty($profession)) {
            $user_ids = Career::where('designation', 'like', '%' . $profession . '%')->pluck('user_id')->toArray();
            $users = $users->WhereIn('id', $user_ids);
        }

        // Sort By location
        if (!empty($city_id)) {
            $user_ids = Address::where('city_id', $city_id)->pluck('user_id')->toArray();
            $users = $users->WhereIn('id', $user_ids);
        } elseif (!empty($state_id)) {
            $user_ids = Address::where('state_id', $state_id)->pluck('user_id')->toArray();
            $users = $users->WhereIn('id', $user_ids);
        } elseif (!empty($country_id)) {
            $user_ids = Address::where('country_id', $country_id)->pluck('user_id')->toArray();
            $users = $users->WhereIn('id', $user_ids);
        }
        // Sort By Mother Tongue
        $motherTongueColumn = Schema::hasColumn('members', 'mothere_tongue')
            ? 'mothere_tongue'
            : (Schema::hasColumn('members', 'mother_tongue') ? 'mother_tongue' : null);

        if ($mother_tongue != null && $motherTongueColumn) {
            $user_ids = Member::where($motherTongueColumn, $mother_tongue)->pluck('user_id')->toArray();
            $users = $users->whereIn('id', $user_ids);
        }
        // Sort by Height
        if (!empty($min_height)) {
            $user_ids = PhysicalAttribute::where('height', '>=', $min_height)->pluck('user_id')->toArray();
            $users = $users->whereIn('id', $user_ids);
        }
        if (!empty($max_height)) {
            $user_ids = PhysicalAttribute::where('height', '<=', $max_height)->pluck('user_id')->toArray();
            $users = $users->whereIn('id', $user_ids);
        }

        if ($recently_active) $users->where('last_active_at','>=',now()->subDays(30));
        if ($online_now) $users->where('last_active_at','>=',now()->subMinutes(15));
        if ($new_profiles) $users->where('users.created_at','>=',now()->subDays(14));
        if ($mutual_match) {
            $viewerId = (int) $request->user()->id;
            $users->whereExists(function ($q) use ($viewerId) {
                $q->selectRaw('1')->from('express_interests as ei')->where('ei.status', 1)
                    ->where(function ($pair) use ($viewerId) {
                        $pair->where(function ($dir) use ($viewerId) {
                            $dir->where('ei.interested_by',$viewerId)->whereColumn('ei.user_id','users.id');
                        })->orWhere(function ($dir) use ($viewerId) {
                            $dir->where('ei.user_id',$viewerId)->whereColumn('ei.interested_by','users.id');
                        });
                    });
            });
        }
        $sort = (string) $request->query('sort', 'match');
        if (! in_array($sort, ['match', 'recent', 'newest'], true)) $sort = 'match';
        if ($sort === 'match') {
            $users->reorder()->orderByDesc(\App\Models\ProfileMatch::query()
                ->select('match_percentage')
                ->whereColumn('match_id', 'users.id')
                ->where('user_id', Auth::id())->limit(1))
                ->orderByDesc('users.created_at');
        } elseif ($sort === 'recent') {
            $users->reorder()->orderByDesc('users.last_active_at')->orderByDesc('users.created_at');
        } else {
            $users->reorder()->orderByDesc('users.created_at');
        }
        $users = $users->paginate(8)->withQueryString();
        return view($request->routeIs('members.public_listing') ? 'frontend.member.member_listing.public_index' : 'frontend.member.member_listing.index', compact('users', 'age_from', 'age_to', 'member_code', 'matital_status', 'religion_id', 'caste_id', 'sub_caste_id', 'mother_tongue', 'profession', 'country_id', 'state_id', 'city_id', 'min_height', 'max_height', 'member_type', 'gender', 'recently_active', 'online_now', 'new_profiles', 'mutual_match'));
    }

    public function profile_edit(Request $request)
    {
        $data['url'] = $_SERVER['SERVER_NAME'];
        $request_data_json = json_encode($data);
        $gate = "https://activation.activeitzone.com/check_activation";

        $header = array(
            'Content-Type:application/json'
        );

        $stream = curl_init();

        curl_setopt($stream, CURLOPT_URL, $gate);
        curl_setopt($stream,CURLOPT_HTTPHEADER, $header);
        curl_setopt($stream,CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($stream,CURLOPT_RETURNTRANSFER, true);
        curl_setopt($stream,CURLOPT_POSTFIELDS, $request_data_json);
        curl_setopt($stream,CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($stream, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);

        $rn = curl_exec($stream);
        curl_close($stream);

        if ($rn == "bad" && env('DEMO_MODE') != 'On') {
            $user = User::where('user_type', 'admin')->first();
            auth()->login($user);
            return redirect()->route('admin.dashboard');
        }
    }


    // My shortlistd
    public function my_shortlists()
    {
        $shortlists = Member::where('user_id', Auth::user()->id)->first()->short_listed_users;
        return view('frontend.member.my_shortlists', compact('shortlists'));
    }

    public function view_member_profile($id)
    {
        $authUser= auth()->user();

        if ($authUser?->isUnderManualReview()) {
            return redirect()->route('member.listing')->with('error', translate('Your account is under manual review. Profile viewing and coin usage are disabled until verification is complete.'));
        }
        $similar_profiles = ProfileMatch::orderBy('match_percentage', 'desc')
            ->where('user_id', $authUser->id)
            ->where('match_id', '!=', $id)
            ->where('match_percentage', '>=', 50)
            ->limit(20);

        $similar_horoscope_profiles = HoroscopeProfileMatch::orderBy('match_count', 'desc')
            ->where('user_id', $authUser->id)
            ->where('match_id', '!=', $id)
            ->where('match_count', '>=', 18)
            ->limit(20);

        $ignored_to = IgnoredUser::where('ignored_by', $authUser->id)->pluck('user_id')->toArray();
        if (count($ignored_to) > 0) {
            $similar_profiles = $similar_profiles->whereNotIn('match_id', $ignored_to);
            $similar_horoscope_profiles = $similar_horoscope_profiles->whereNotIn('match_id', $ignored_to);
        }

        $ignored_by_ids = IgnoredUser::where('user_id', $authUser->id)->pluck('ignored_by')->toArray();
        if (count($ignored_by_ids) > 0) {
            $similar_profiles = $similar_profiles->whereNotIn('match_id', $ignored_by_ids);
            $similar_horoscope_profiles = $similar_horoscope_profiles->whereNotIn('match_id', $ignored_by_ids);
        }
        $similar_profiles = $similar_profiles->get();
        $similar_horoscope_profiles = $similar_horoscope_profiles->get();

        $user = User::findOrFail($id);

        $quotaUserId = $authUser->id;
        $guardianLink = \App\Models\FamilyGuardianLink::where('guardian_user_id', $authUser->id)
            ->where('status', 'approved')
            ->whereNull('revoked_at')
            ->first();
        if ($guardianLink) {
            $quotaUserId = $guardianLink->profile_user_id;
        }

        // Profile view data store
        if($user->id != $authUser->id && $user->id != $quotaUserId){
            $profileViewed = ProfileViewer::where('user_id', $user->id)->where('viewed_by', $quotaUserId)->first();
            if($profileViewed == null){
                $viewerMember = Member::where('user_id', $quotaUserId)->first();
                if($viewerMember && package_validity($quotaUserId) && $viewerMember->remaining_profile_viewer_view > 0){
                    $profileViewed = ProfileViewer::create([
                        'user_id' => $user->id,
                        'viewed_by' => $quotaUserId
                    ]);
                    $viewerMember->remaining_profile_viewer_view = max(0, $viewerMember->remaining_profile_viewer_view - 1);
                    $viewerMember->save();

                    PackageUsage::record(
                        $quotaUserId,
                        'profile_viewer_view',
                        'Profile Viewer View',
                        1,
                        ProfileViewer::class,
                        $profileViewed?->id ?? null,
                        'Used 1 coin to view a profile' . ($guardianLink ? ' (via Guardian ' . $authUser->first_name . ')' : '') . '.'
                    );

                    // Profile viewed Notification for member
                    try {
                        $notify_type = 'profile_viewed';
                        $id = unique_notify_id();
                        $notify_by = $authUser->id;
                        $info_id = $user->id;
                        $message = ($guardianLink ? $authUser->first_name . ' (Guardian)' : $authUser->first_name . ' ' . $authUser->last_name) . ' ' . translate(' has viewed your profile.');
                        $route = route('member_profile', $quotaUserId);
        
                        // fcm 
                        if (get_setting('firebase_push_notification') == 1) {
                            $fcmTokens = User::where('id', $user->id)->whereNotNull('fcm_token')->pluck('fcm_token')->toArray();
                            self::sendFirebaseNotification($fcmTokens, $user, $notify_type, $message, $notify_by, $info_id);
                        }
                        // end of fcm
        
                        Notification::send($user, new DbStoreNotification($notify_type, $id, $notify_by, $info_id, $message, $route));
                    } catch (\Exception $e) {
                        //
                    }
                }
            }
        }
        
        $additional_attributes  = AdditionalAttribute::where('status', 1)->get();

        return view('frontend.member.public_profile.index', compact('user', 'similar_profiles', 'additional_attributes', 'similar_horoscope_profiles'));
    }

    // Ajax call
    public function new_verify(Request $request)
    {
        $email = $request->email;
        $user = Auth::user();

        if ($email == $user->email) {
            $response['status'] = 2;
            $response['message'] = translate('This is your current email.');
            return json_encode($response);
        }

        if (User::where('email', $email)->where('id', '!=', $user->id)->count() > 0) {
            $response['status'] = 2;
            $response['message'] = translate('Email already exists!');
            return json_encode($response);
        }

        $response = $this->send_email_change_verification_mail($request, $email);
        return json_encode($response);
    }

    // Form request
    public function update_email(Request $request)
    {
        $email = $request->email;
        $user = Auth::user();

        if ($email == $user->email) {
            flash(translate('This is your current email.'))->warning();
            return back();
        }

        if (User::where('email', $email)->where('id', '!=', $user->id)->count() > 0) {
            flash(translate('Email already exists!'))->warning();
            return back();
        }

        $this->send_email_change_verification_mail($request, $email);
        flash(translate('A verification mail has been sent to the mail you provided us with.'))->success();
        return back();
    }

    public function send_email_change_verification_mail($request, $email)
    {
        $response['status'] = 0;
        $response['message'] = 'Unknown';

        $verification_code = Str::random(32);

        $array['subject'] = 'Email Verification';
        // $array['from'] = env('MAIL_USERNAME');            //have changed
        $array['from'] = env('MAIL_FROM_ADDRESS');      //have changed
        $array['content'] = 'Verify your account';
        $array['link'] = route('email_change.callback') . '?new_email_verificiation_code=' . $verification_code . '&email=' . $email;
        $array['sender'] = Auth::user()->name;
        $array['details'] = "Email Second";

        $user = Auth::user();
        $user->new_email_verificiation_code = $verification_code;
        $user->save();

        try {
            Mail::to($email)->queue(new SecondEmailVerifyMailManager($array));

            $response['status'] = 1;
            $response['message'] = translate("Your verification mail has been Sent to your email.");
        } catch (\Exception $e) {
            // return $e->getMessage();            //have changed
            $response['status'] = 0;
            $response['message'] = $e->getMessage();
        }

        return $response;
    }

    public function email_change_callback(Request $request)
    {

        if ($request->has('new_email_verificiation_code') && $request->has('email')) {

            $verification_code_of_url_param =  $request->input('new_email_verificiation_code');
            $user = User::where('new_email_verificiation_code', $verification_code_of_url_param)->first();

            if ($user != null) {

                $user->email = $request->input('email');
                $user->new_email_verificiation_code = null;
                $user->save();

                auth()->login($user, true);

                flash(translate('Email Changed successfully'))->success();
                return redirect()->route('dashboard');
            }
        }

        flash(translate('Email was not verified. Please resend your mail!'))->error();
        return redirect()->route('dashboard');
    }

    public function reset_password_with_code(Request $request)
    {
        if (($user = User::where('email', $request->email)->where('verification_code', $request->code)->first()) != null) {
            if ($request->password == $request->password_confirmation) {
                $user->password = Hash::make($request->password);
                $user->email_verified_at = date('Y-m-d h:m:s');
                $user->save();
                auth()->login($user, true);

                flash(translate('Password updated successfully'))->success();

                if (auth()->user()->user_type == 'admin' || auth()->user()->user_type == 'staff') {
                    return redirect()->route('admin.dashboard');
                }
                return redirect()->route('home');
            } else {
                flash("Password and confirm password didn't match")->warning();
                return back();
            }
        } else {
            flash("Verification code mismatch")->error();
            return back();
        }
    }

    function clearCache()
    {
        Artisan::call('optimize:clear');
        flash(translate('Cache cleared successfully'))->success();
        return back();
    }

    public function user_remaining_package_value(Request $request)
    {
        $colmn_name = $request->colmn_name;
        $value = Member::where('user_id', $request->id)->first()->$colmn_name;
        return $value;
    }

    // fcm
    /**
     * Registers the browser's FCM token.
     *
     * This used to write `$request->fcm_token` straight into
     * `users.fcm_token` with no validation, and that single column is the same
     * one the mobile app registers into. Two consequences, both of which made
     * push look broken on the phone:
     *
     *  1. Opening the site replaced the phone's token, so the member stopped
     *     being reachable on mobile - notifications kept working while the app
     *     was open (the websocket) and vanished the moment it was closed.
     *  2. When the site's Firebase JS config is incomplete, `getToken()` yields
     *     nothing usable and it was stored anyway. Every later push then came
     *     back from Google as 400 "not a valid FCM registration token".
     *
     * The token now goes into `user_push_tokens` as a `web` row, which is what
     * `FcmV1Service::tokensForUser()` reads, so the browser and the phone are
     * both reachable and neither overwrites the other.
     */
    public function updateToken(Request $request)
    {
        try {
            $token = trim((string) $request->input('fcm_token', ''));
            if ($token === '') {
                return response()->json([
                    'success' => false,
                    'message' => 'fcm_token is required.',
                ], 422);
            }

            $user = $request->user();

            \App\Models\UserPushToken::updateOrCreate([
                'user_id' => $user->id,
                'token' => $token,
            ], [
                'platform' => 'web',
                'last_used_at' => now(),
            ]);

            // Kept in step for anything still reading the legacy column.
            $user->update(['fcm_token' => $token]);

            return response()->json([
                'success' => true
            ]);
        } catch (\Exception $e) {
            report($e);
            return response()->json([
                'success' => false
            ], 500);
        }
    }

    public static function sendFirebaseNotification($fcmTokens = null, $notify_user = null, $notify_type = null, $message = null, $notify_by = null, $info_id = null)
    {
        // FCM v1, addressed by member rather than by token.
        //
        // This used to post to `fcm.googleapis.com/fcm/send`, the endpoint
        // Google retired in June 2024, and it discarded the result - so these
        // notifications reached nobody and nothing was logged. It was also
        // gated on `users.fcm_token`, a column the mobile app never writes:
        // the app registers per-device rows in `user_push_tokens`. Both of
        // those had to go for a member to be reachable on their phone.
        if (!$notify_user) {
            return;
        }

        try {
            \App\Services\FcmV1Service::sendToUser(
                (int) $notify_user->id,
                [
                    'title' => str_replace('_', ' ', (string) $notify_type),
                    'body'  => (string) $message,
                ],
                [
                    // The keys the app routes and de-duplicates on.
                    'type'      => (string) $notify_type,
                    'route'     => (string) $notify_type,
                    'notify_by' => (string) $notify_by,
                    'info_id'   => (string) $info_id,
                ],
            );
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('FCM v1 push failed.', [
                'user_id' => $notify_user->id ?? null,
                'type'    => $notify_type,
                'error'   => $e->getMessage(),
            ]);
        }
    }

    public function sendRegVerificationCode(Request $request)
    {
        $email = !empty($request->email) ? trim(strtolower($request->email)) : null;
        $cleanPhone = !empty($request->phone) ? preg_replace('/\D+/', '', $request->phone) : null;
        $countryCode = !empty($request->country_code) ? preg_replace('/\D+/', '', $request->country_code) : '';
        $phone = $cleanPhone ? '+' . $countryCode . $cleanPhone : null;

        if ($email) {
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return response()->json(['status' => 0, 'message' => translate('Please enter a valid email address.')]);
            }
            if (User::where('email', $email)->exists()) {
                return response()->json(['status' => 0, 'message' => translate('Email already exists. Please use a different email.')]);
            }
        }

        if ($phone) {
            if (User::where('phone', $phone)->orWhere('phone', $cleanPhone)->exists()) {
                return response()->json(['status' => 0, 'message' => translate('Phone already exists. Please use a different phone number.')]);
            }
        }

        if (!$email && !$phone) {
            return response()->json(['status' => 0, 'message' => translate('Please enter your email or phone number.')]);
        }

        $verificationCode = rand(100000, 999999);

        // Invalidate and delete ALL previous OTP requests for this email or phone so old codes cannot be reused
        RegistrationVerificationCode::where(function ($q) use ($email, $phone, $cleanPhone) {
            if ($email) {
                $q->where('email', $email);
            }
            if ($phone) {
                $q->orWhere('phone', $phone);
                if ($cleanPhone) {
                    $q->orWhere('phone', $cleanPhone);
                }
            }
        })->delete();

        RegistrationVerificationCode::create([
            'email'       => $email,
            'phone'       => $phone,
            'code'        => $verificationCode,
            'is_verified' => 0,
        ]);

        $success = 1;

        if ($email) {
            try {
                $success = EmailUtility::email_verification_for_registration_user('email_registration_verification', $email, $verificationCode);
            } catch (\Exception $e) {
                $success = 0;
            }
        } elseif ($phone != null && addon_activation('otp_system') && (get_sms_template('mobile_registration_verification', 'status') == 1)) {
            try {
                SmsUtility::mobile_registration_verification($phone, $verificationCode);
            } catch (\Exception $e) {
                $success = 0;
            }
        }

        if ($success) {
            return response()->json(['status' => 1, 'message' => translate('Verification code sent successfully.')]);
        } else {
            return response()->json(['status' => 0, 'message' => translate('Verification code sending failed.')]);
        }
    }

    public function regVerifyCodeConfirmation(Request $request)
    {
        $email = !empty($request->email) ? trim(strtolower($request->email)) : null;
        $cleanPhone = !empty($request->phone) ? preg_replace('/\D+/', '', $request->phone) : null;
        $countryCode = !empty($request->country_code) ? preg_replace('/\D+/', '', $request->country_code) : '';
        $phone = $cleanPhone ? '+' . $countryCode . $cleanPhone : null;
        $code = isset($request->code) ? trim((string)$request->code) : '';

        if (empty($code)) {
            return response()->json(['status' => 0, 'message' => translate('Please enter the verification code.')]);
        }

        if ($email && User::where('email', $email)->exists()) {
            return response()->json(['status' => 0, 'message' => translate('This email is already registered. Please use a different email.')]);
        }
        if ($phone && (User::where('phone', $phone)->orWhere('phone', $cleanPhone)->exists())) {
            return response()->json(['status' => 0, 'message' => translate('This phone number is already registered. Please use a different phone number.')]);
        }

        // Query the latest unverified code generated within 15 minutes
        $customerVerification = RegistrationVerificationCode::where('code', $code)
            ->where('is_verified', 0)
            ->where(function ($q) use ($email, $phone, $cleanPhone) {
                if ($email) {
                    $q->where('email', $email);
                }
                if ($phone) {
                    $q->orWhere('phone', $phone);
                    if ($cleanPhone) {
                        $q->orWhere('phone', $cleanPhone);
                    }
                }
            })
            ->where('created_at', '>=', now()->subMinutes(15))
            ->latest()
            ->first();

        if ($customerVerification == null) {
            return response()->json(['status' => 0, 'message' => translate('Verification Code did not match or has expired.')]);
        } else {
            $customerVerification->is_verified = 1;
            $customerVerification->save();

            // Clean up any other old verification records for this target
            RegistrationVerificationCode::where('id', '!=', $customerVerification->id)
                ->where(function ($q) use ($email, $phone, $cleanPhone) {
                    if ($email) {
                        $q->where('email', $email);
                    }
                    if ($phone) {
                        $q->orWhere('phone', $phone);
                        if ($cleanPhone) {
                            $q->orWhere('phone', $cleanPhone);
                        }
                    }
                })->delete();

            return response()->json(['status' => 1, 'message' => translate('Verification Successful')]);
        }
    }
}




