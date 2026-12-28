<?php

use App\Http\Controllers\Api\V1\CompletionController;
use App\Http\Controllers\Api\V1\Ai\AiController;
use App\Http\Controllers\Api\V1\Appreciation\AppreciationController;
use App\Http\Controllers\Api\V1\Admin\AdminOverviewController;
use App\Http\Controllers\Api\V1\Chat\CallController;
use App\Http\Controllers\Api\V1\Matching\SwipeController;
use App\Http\Controllers\Api\V1\Chat\ChatController;
use App\Http\Controllers\Api\V1\Content\ContentController;
use App\Http\Controllers\Api\V1\Family\FamilyController;
use App\Http\Controllers\Api\V1\Gift\GiftController;
use App\Http\Controllers\Api\V1\Gift\GiftAdminController;
use App\Http\Controllers\Api\V1\HealthController;
use App\Http\Controllers\Api\V1\HelpChat\HelpChatController;
use App\Http\Controllers\Api\V1\Auth\AccountCheckController;
use App\Http\Controllers\Api\V1\Auth\AuthController;
use App\Http\Controllers\Api\V1\Auth\MobileRegistrationController;
use App\Http\Controllers\Api\V1\Interest\InterestController;
use App\Http\Controllers\Api\V1\Verification\AiVerificationController;
use App\Http\Controllers\Api\V1\Auth\StepRegistrationController;
use App\Http\Controllers\Api\V1\Auth\StepwiseRegistrationController;
use App\Http\Controllers\Api\V1\Matching\MatchController;
use App\Http\Controllers\Api\V1\Notification\NotificationController;
use App\Http\Controllers\Api\V1\PartnerPreference\PartnerPreferenceController;
use App\Http\Controllers\Api\V1\Payment\PaymentController;
use App\Http\Controllers\Api\V1\Profile\ProfileController;
use App\Http\Controllers\Api\V1\Profile\DropdownReferenceController;
use App\Http\Controllers\Api\V1\Profile\ProfileViewController;
use App\Http\Controllers\Api\V1\Proposal\ProposalController;
use App\Http\Controllers\Api\V1\Proposal\ProposalMeetingController;
use App\Http\Controllers\Api\V1\Search\SearchController;
use App\Http\Controllers\Api\V1\Safety\SafetyController;
use App\Http\Controllers\Api\V1\Verification\VerificationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Route;

Route::get('/health', HealthController::class)->name('api.v1.health');

/*
|--------------------------------------------------------------------------
| Broadcasting auth for the mobile app
|--------------------------------------------------------------------------
|
| The app authenticates with a Sanctum bearer token and has no session, so it
| cannot satisfy the CSRF check that guards the website's /broadcasting/auth.
| Every channel subscription came back 419 "CSRF token mismatch", Pusher gave
| up after three failures, and the app fell back to polling every 8-15s - no
| live chat, no live help-center replies, no call signals.
|
| This is the same authorisation, reached through the `api` group where there
| is no CSRF token to mismatch. The website's session route is left exactly as
| it is, so nothing about the browser flow changes.
*/
Route::middleware(['auth:sanctum', 'member.activity'])
    ->post('/broadcasting/auth', fn (Request $request) => Broadcast::auth($request))
    ->name('api.v1.broadcasting.auth');

// App home ads banner — Admin → Website Setup → Member Ad Sliders (`?placement=top|bottom`).
// Public so it also shows before login.
Route::get('/ads-banner', [\App\Http\Controllers\Api\V1\Ads\AdsBannerController::class, 'index'])->middleware('throttle:60,1')->name('api.v1.ads_banner.index');

Route::middleware('auth:sanctum')->get('/admin/overview', AdminOverviewController::class)->name('api.v1.admin.overview');

Route::prefix('auth')->name('api.v1.auth.')->group(function () {
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1')->name('register');
    Route::post('/register/complete', [MobileRegistrationController::class, 'register'])->middleware('throttle:5,1')->name('register.complete');
    Route::get('/register/steps', [StepwiseRegistrationController::class, 'definitions'])->middleware('throttle:5,1')->name('register.steps');
    Route::post('/register/step1', [StepwiseRegistrationController::class, 'step1'])->middleware('throttle:5,1')->name('register.step1');
    Route::post('/login/email', [AuthController::class, 'emailLogin'])->middleware('throttle:10,1')->name('login.email');
    Route::post('/login/google', [AuthController::class, 'googleLogin'])->middleware('throttle:10,1')->name('login.google');
    Route::post('/otp/mobile', [AuthController::class, 'requestMobileOtp'])->middleware('throttle:5,1')->name('otp.mobile');
    Route::post('/login/mobile', [AuthController::class, 'verifyMobileOtp'])->middleware('throttle:10,1')->name('login.mobile');
    // QA: email OTP login / account recovery — the backend path that replaces
    // the previous mobile-OTP dependency.
    Route::post('/otp/email', [AuthController::class, 'requestEmailOtp'])->middleware('throttle:5,1')->name('otp.email');
    Route::post('/login/email-otp', [AuthController::class, 'verifyEmailOtp'])->middleware('throttle:10,1')->name('login.email_otp');
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->middleware('throttle:5,1')->name('forgot_password');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:10,1')->name('reset_password');

    // Guest-callable registration checks: email / phone / CNIC availability.
    // Throttled hard because it is an account-enumeration surface.
    Route::post('/check', [AccountCheckController::class, 'check'])->middleware('throttle:20,1')->name('check');

    Route::middleware(['auth:sanctum', 'manual.review', 'member.activity'])->group(function () {
        Route::get('/me', [AuthController::class, 'me'])->name('me');
        Route::post('/email/verification-code', [AuthController::class, 'requestEmailVerification'])->middleware('throttle:5,1')->name('email.verification_code');
        Route::post('/email/verify', [AuthController::class, 'verifyEmail'])->middleware('throttle:10,1')->name('email.verify');
        Route::post('/register/request-otp', [AuthController::class, 'requestRegistrationOtp'])->middleware('throttle:5,1')->name('register.request_otp');
        Route::post('/register/verify-otp', [AuthController::class, 'verifyRegistrationOtp'])->middleware('throttle:10,1')->name('register.verify_otp');
        Route::get('/devices', [AuthController::class, 'devices'])->name('devices');
        Route::get('/manual-review/status', [AuthController::class, 'manualReviewStatus'])->name('manual_review.status');
        Route::post('/manual-review/contact', [AuthController::class, 'submitManualReviewContact'])->name('manual_review.contact');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::post('/logout-all', [AuthController::class, 'logoutAll'])->name('logout_all');
        Route::delete('/account', [AuthController::class, 'deleteAccount'])->name('account.delete');
        Route::post('/change-password', [AccountCheckController::class, 'changePassword'])->middleware('throttle:5,1')->name('change_password');

        // Step-wise registration
        Route::prefix('register')->name('register.')->group(function () {
            Route::post('/step/{step}', [StepwiseRegistrationController::class, 'save'])->whereNumber('step')->name('step.save');
            Route::get('/status', [StepwiseRegistrationController::class, 'status'])->name('status.v2');
            Route::post('/step2', [StepRegistrationController::class, 'step2'])->name('step2');
            Route::post('/step3', [StepRegistrationController::class, 'step3'])->name('step3');
            Route::post('/step4', [StepRegistrationController::class, 'step4'])->name('step4');
            Route::post('/step5', [StepRegistrationController::class, 'step5'])->name('step5');
            Route::post('/step6', [StepRegistrationController::class, 'step6'])->name('step6');
            Route::post('/step7', [StepRegistrationController::class, 'step7'])->name('step7');
            Route::post('/step8', [StepRegistrationController::class, 'step8'])->name('step8');
            Route::post('/step9', [StepRegistrationController::class, 'step9'])->name('step9');
            Route::post('/step10', [StepRegistrationController::class, 'step10'])->name('step10');
            Route::get('/legacy-status', [StepRegistrationController::class, 'status'])->name('status.legacy');
        });
    });
});

Route::middleware(['auth:sanctum', 'manual.review', 'member.activity'])->prefix('profile')->name('api.v1.profile.')->group(function () {
    Route::get('/', [ProfileController::class, 'show'])->name('show');
    Route::put('/', [ProfileController::class, 'update'])->name('update');
    Route::patch('/privacy', [ProfileController::class, 'updatePrivacy'])->name('privacy.update');
    Route::patch('/visibility', [ProfileController::class, 'updateVisibility'])->name('visibility.update');
    Route::post('/deactivate', [ProfileController::class, 'deactivate'])->name('deactivate');
    // PERF: the payload is ~2.6 MB and the query work behind it took 14s on
    // prod. Stamp it so clients keep their copy for a day (immutable ids).
    Route::get('/dropdown-reference-data', [DropdownReferenceController::class, 'index'])
        ->name('dropdown_reference_data')
        ->middleware('cache.headers:private;max_age=86400,etag');
});

Route::middleware(['auth:sanctum', 'manual.review', 'member.activity'])->prefix('profiles')->name('api.v1.profiles.')->group(function () {
    Route::get('/{profile}', [ProfileController::class, 'publicProfile'])->name('show');
    Route::get('/{profile}/compatibility', [ProfileController::class, 'compatibility'])->name('compatibility');
    Route::get('/{profile}/trust', [ProfileController::class, 'trust'])->name('trust');
});

Route::middleware(['auth:sanctum', 'manual.review', 'member.activity'])->prefix('profile-views')->name('api.v1.profile_views.')->group(function () {
    Route::get('/', [ProfileViewController::class, 'index'])->name('index');
    Route::get('/received', [ProfileViewController::class, 'received'])->name('received');
    Route::get('/balance', [ProfileViewController::class, 'balance'])->name('balance');
    Route::post('/{profile}', [ProfileViewController::class, 'view'])->whereNumber('profile')->name('view');
});

Route::middleware(['auth:sanctum', 'manual.review', 'member.activity'])->prefix('partner-preferences')->name('api.v1.partner_preferences.')->group(function () {
    Route::get('/', [PartnerPreferenceController::class, 'show'])->name('show');
    Route::put('/', [PartnerPreferenceController::class, 'update'])->name('update');
    Route::delete('/', [PartnerPreferenceController::class, 'clear'])->name('clear');
});

Route::middleware(['auth:sanctum', 'manual.review', 'member.activity'])->prefix('matches')->name('api.v1.matches.')->group(function () {
    Route::get('/', [MatchController::class, 'index'])->name('index');
    Route::get('/recommended', [MatchController::class, 'recommended'])->name('recommended');
    Route::get('/daily', [MatchController::class, 'daily'])->name('daily');
    Route::get('/all', [MatchController::class, 'allMatches'])->name('all');

    /*
     * Named routes MUST come before `/{profile}`.
     *
     * `/{profile}` carries no numeric constraint, so it happily matches
     * `interest-based` or `swipe-deck` and would hand those requests to
     * MatchController@show — which is exactly the kind of silently-wrong
     * answer that looks like "the feature was never built".
     */
    // Interest-Based Recommendations: ranked by shared hobbies/interests/values,
    // with the shared words attached so a card can explain itself.
    Route::get('/interest-based', [MatchController::class, 'interestBased'])->name('interest_based');

    // Swipe Matching: the deck, one decision, take-back, counters.
    Route::get('/swipe-deck', [SwipeController::class, 'deck'])->name('swipe_deck');
    Route::get('/swipe-summary', [SwipeController::class, 'summary'])->name('swipe_summary');
    Route::post('/swipe', [SwipeController::class, 'swipe'])->middleware('throttle:120,1')->name('swipe');
    Route::delete('/swipe/last', [SwipeController::class, 'undo'])->name('swipe_undo');

    Route::get('/{profile}', [MatchController::class, 'show'])->name('show');
    Route::post('/recalculate', [MatchController::class, 'recalculate'])->middleware('throttle:5,1')->name('recalculate');
    Route::post('/recalculate-async', [MatchController::class, 'recalculateAsync'])->middleware('throttle:10,1')->name('recalculate_async');

    Route::post('/feedback', [MatchController::class, 'feedback'])->middleware('throttle:60,1')->name('feedback');
});

// Like (free) / Super Like (coins) and the Profile Activity lists.
Route::middleware(['auth:sanctum', 'manual.review', 'member.activity'])->prefix('appreciations')->name('api.v1.appreciations.')->group(function () {
    Route::get('/activity', [AppreciationController::class, 'activity'])->name('activity');
    Route::get('/members/{member}', [AppreciationController::class, 'status'])->whereNumber('member')->name('status');
    Route::post('/members/{member}/like', [AppreciationController::class, 'like'])->whereNumber('member')->middleware('throttle:60,1')->name('like');
    Route::post('/members/{member}/super-like', [AppreciationController::class, 'superLike'])->whereNumber('member')->middleware('throttle:20,1')->name('super_like');
});

Route::middleware(['auth:sanctum', 'manual.review', 'member.activity'])->prefix('search')->name('api.v1.search.')->group(function () {
    Route::get('/profiles', [SearchController::class, 'profiles'])->name('profiles');
    Route::get('/history', [SearchController::class, 'history'])->name('history');
    Route::delete('/history', [SearchController::class, 'clearHistory'])->name('history.clear');
    Route::delete('/history/{id}', [SearchController::class, 'deleteHistory'])->whereNumber('id')->name('history.delete');
    Route::get('/saved', [SearchController::class, 'saved'])->name('saved');
    Route::post('/saved', [SearchController::class, 'storeSaved'])->name('saved.store');
    Route::delete('/saved/{id}', [SearchController::class, 'deleteSaved'])->name('saved.delete');
    Route::post('/hidden-users', [SearchController::class, 'hideFrom'])->name('hidden_users.store');
    Route::delete('/hidden-users/{user}', [SearchController::class, 'unhideFrom'])->name('hidden_users.delete');
});

Route::middleware(['auth:sanctum', 'manual.review', 'member.activity'])->prefix('proposals')->name('api.v1.proposals.')->group(function () {
    Route::get('/', [ProposalController::class, 'index'])->name('index');
    Route::post('/', [ProposalController::class, 'store'])->middleware('throttle:20,1')->name('store');
    Route::get('/favourites', [ProposalController::class, 'favourites'])->name('favourites');
    Route::post('/favourites', [ProposalController::class, 'favourite'])->name('favourites.store');
    Route::get('/favourites/{user}/check', [ProposalController::class, 'checkFavourite'])->name('favourites.check');
    Route::delete('/favourites/{user}', [ProposalController::class, 'removeFavourite'])->name('favourites.delete');
    Route::get('/shortlists', [ProposalController::class, 'shortlists'])->name('shortlists');
    Route::post('/shortlists', [ProposalController::class, 'shortlist'])->middleware('throttle:20,1')->name('shortlists.store');
    Route::get('/shortlists/{user}/check', [ProposalController::class, 'checkShortlist'])->name('shortlists.check');
    Route::delete('/shortlists/{user}', [ProposalController::class, 'removeShortlist'])->name('shortlists.delete');
    Route::get('/ignored', [ProposalController::class, 'ignoredList'])->name('ignored.index');
    Route::post('/ignored', [ProposalController::class, 'ignore'])->name('ignored.store');
    Route::delete('/ignored/{user}', [ProposalController::class, 'removeIgnore'])->name('ignored.delete');
    Route::post('/{proposal}/accept', [ProposalController::class, 'accept'])->name('accept');
    Route::post('/{proposal}/reject', [ProposalController::class, 'reject'])->name('reject');
    Route::post('/{proposal}/withdraw', [ProposalController::class, 'withdraw'])->name('withdraw');
    Route::post('/{proposal}/cancel', [ProposalController::class, 'cancel'])->name('cancel');
    Route::post('/{proposal}/notes', [ProposalController::class, 'addNote'])->name('notes.store');
    Route::get('/{proposal}/timeline', [ProposalController::class, 'timeline'])->name('timeline');
    Route::get('/{proposal}/meetings', [ProposalMeetingController::class, 'index'])->name('meetings');
    Route::post('/{proposal}/meetings', [ProposalMeetingController::class, 'store'])->name('meetings.store');
    Route::patch('/meetings/{meeting}', [ProposalMeetingController::class, 'update'])->name('meetings.update');
    Route::post('/meetings/{meeting}/feedback', [ProposalMeetingController::class, 'feedback'])->name('meetings.feedback');
    Route::post('/meetings/{meeting}/recording-consent', [ProposalMeetingController::class, 'recordingConsent'])->name('meetings.recording_consent');
    Route::post('/relationship-status', [ProposalMeetingController::class, 'relationshipStatus'])->name('relationship_status.store');
});

Route::middleware(['auth:sanctum', 'manual.review', 'member.activity'])->prefix('chat')->name('api.v1.chat.')->group(function () {
    Route::get('/threads', [ChatController::class, 'threads'])->name('threads');
    Route::get('/threads/{thread}/messages', [ChatController::class, 'messages'])->name('messages');
    Route::get('/threads/{thread}/calls', [CallController::class, 'history'])->name('calls.history');
    Route::post('/threads/{thread}/messages', [ChatController::class, 'send'])->middleware('throttle:60,1')->name('messages.send');
    Route::post('/threads/{thread}/typing', [ChatController::class, 'typing'])->middleware('throttle:120,1')->name('typing');
    Route::post('/threads/{thread}/delivered', [ChatController::class, 'delivered'])->middleware('throttle:60,1')->name('delivered');
    Route::post('/threads/{thread}/disappear', [ChatController::class, 'setDisappear'])->middleware('throttle:30,1')->name('disappear');
    Route::post('/threads/{thread}/archive', [ChatController::class, 'archive'])->name('archive');
    Route::post('/threads/{thread}/delete', [ChatController::class, 'deleteThread'])->name('threads.delete');
    Route::post('/threads/{thread}/mute', [ChatController::class, 'mute'])->name('mute');
    Route::get('/threads/{thread}/export', [ChatController::class, 'export'])->middleware('throttle:10,1')->name('export');
    Route::post('/messages/{message}/reaction', [ChatController::class, 'react'])->middleware('throttle:120,1')->name('messages.reaction');
    Route::post('/threads/{thread}/block', [ChatController::class, 'block'])->name('block');
    Route::post('/threads/{thread}/unblock', [ChatController::class, 'unblock'])->name('unblock');
    Route::post('/threads/{thread}/clear', [ChatController::class, 'clear'])->name('clear');
    Route::post('/threads/{thread}/report', [ChatController::class, 'report'])->middleware('throttle:10,1')->name('report');
    Route::delete('/messages/{message}', [ChatController::class, 'deleteForMe'])->name('messages.delete_for_me');

    Route::prefix('/calls')->name('calls.')->group(function () {
        Route::post('/', [CallController::class, 'start'])->middleware('throttle:30,1')->name('start');
        Route::get('/{call}', [CallController::class, 'show'])->whereNumber('call')->name('show');
        Route::post('/{call}/accept', [CallController::class, 'accept'])->whereNumber('call')->name('accept');
        Route::post('/{call}/reject', [CallController::class, 'reject'])->whereNumber('call')->name('reject');
        Route::post('/{call}/cancel', [CallController::class, 'cancel'])->whereNumber('call')->name('cancel');
        Route::post('/{call}/connect', [CallController::class, 'connect'])->whereNumber('call')->name('connect');
        Route::post('/{call}/end', [CallController::class, 'end'])->whereNumber('call')->name('end');
        Route::post('/{call}/missed', [CallController::class, 'missed'])->whereNumber('call')->name('missed');
        Route::post('/{call}/renew-token', [CallController::class, 'renewToken'])->whereNumber('call')->name('renew_token');
    });
});

/*
| Help Center — the real-time support chat behind the app's Help button.
| One conversation per member; the admin replies from the admin panel and
| both sides see each other live over the `private-help-chat.{id}` channel.
*/
Route::middleware(['auth:sanctum', 'manual.review', 'member.activity'])->prefix('help-chat')->name('api.v1.help_chat.')->group(function () {
    Route::get('/thread', [HelpChatController::class, 'thread'])->name('thread');
    Route::post('/language', [HelpChatController::class, 'setLanguage'])->middleware('throttle:10,1')->name('language');
    Route::get('/messages', [HelpChatController::class, 'messages'])->name('messages');
    Route::post('/messages', [HelpChatController::class, 'send'])->middleware('throttle:30,1')->name('send');
    Route::post('/new', [HelpChatController::class, 'startNew'])->middleware('throttle:30,1')->name('new');
});

/*
| Express interest ("proposals"). The v1 API had no interest endpoints at all -
| only the website and the legacy /api routes did. These reuse InterestService
| so coin cost, package-usage logging and notifications match the web exactly.
|
| Sending costs feature_coin_cost('express_interest') coins and returns 402 with
| code `insufficient_coins` when the balance is short. Responding is free.
*/
// Staged workflow API (separate from legacy proposal endpoints).
Route::middleware(['auth:sanctum', 'manual.review', 'member.activity'])->prefix('connection-workflow')->name('api.v1.connection.')->group(function () {
    Route::get('/templates', [\App\Http\Controllers\Api\V1\Workflow\ConnectionWorkflowController::class, 'templates'])->name('templates');
    Route::get('/members/{member}', [\App\Http\Controllers\Api\V1\Workflow\ConnectionWorkflowController::class, 'state'])->whereNumber('member')->name('state');
    Route::post('/members/{member}/interest', [\App\Http\Controllers\Api\V1\Workflow\ConnectionWorkflowController::class, 'interest'])->whereNumber('member')->middleware('throttle:10,1')->name('interest');
    Route::post('/interests/{interest}/respond', [\App\Http\Controllers\Api\V1\Workflow\ConnectionWorkflowController::class, 'respondInterest'])->whereNumber('interest')->name('interest.respond');
    Route::post('/members/{member}/proposal/generate', [\App\Http\Controllers\Api\V1\Workflow\ConnectionWorkflowController::class, 'aiDraft'])->whereNumber('member')->middleware('throttle:3,1')->name('proposal.generate');
    Route::post('/members/{member}/proposal', [\App\Http\Controllers\Api\V1\Workflow\ConnectionWorkflowController::class, 'proposal'])->whereNumber('member')->middleware('throttle:10,1')->name('proposal');
    Route::get('/proposals', [\App\Http\Controllers\Api\V1\Workflow\ConnectionWorkflowController::class, 'proposals'])->name('proposals.index');
    Route::post('/proposals/{proposal}/respond', [\App\Http\Controllers\Api\V1\Workflow\ConnectionWorkflowController::class, 'respondProposal'])->whereNumber('proposal')->name('proposal.respond');
    Route::get('/communication-preferences', [\App\Http\Controllers\Api\V1\Workflow\ConnectionWorkflowController::class, 'preferences'])->name('preferences');
    Route::patch('/communication-preferences', [\App\Http\Controllers\Api\V1\Workflow\ConnectionWorkflowController::class, 'preferences'])->name('preferences.update');
});

Route::middleware(['auth:sanctum', 'manual.review', 'member.activity'])->prefix('interests')->name('api.v1.interests.')->group(function () {
    Route::get('/sent', [InterestController::class, 'sent'])->name('sent');
    Route::get('/received', [InterestController::class, 'received'])->name('received');
    Route::get('/coin-balance', [InterestController::class, 'coinBalance'])->name('coin_balance');
    Route::post('/', [InterestController::class, 'store'])->middleware('throttle:20,1')->name('store');
    Route::post('/{interest}/accept', [InterestController::class, 'accept'])->whereNumber('interest')->name('accept');
    Route::post('/{interest}/reject', [InterestController::class, 'reject'])->whereNumber('interest')->name('reject');
    Route::delete('/{interest}', [InterestController::class, 'withdraw'])->whereNumber('interest')->name('withdraw');
});

Route::middleware(['auth:sanctum', 'manual.review', 'member.activity'])->prefix('verification')->name('api.v1.verification.')->group(function () {
    Route::get('/current', [VerificationController::class, 'current'])->name('current');
    Route::get('/history', [VerificationController::class, 'history'])->name('history');
    Route::post('/submit', [VerificationController::class, 'submit'])->middleware('throttle:5,1')->name('submit');

    /*
     * AI identity verification. Separate from /submit on purpose: these take no
     * uploads and rebuild the model payload from the database, for when
     * registration succeeded but verification did not complete.
     *
     * `run` is synchronous and calls a CPU-bound model, so it is throttled
     * harder than the read endpoints.
     */
    Route::prefix('ai')->name('ai.')->group(function () {
        Route::get('/status', [AiVerificationController::class, 'status'])->name('status');
        Route::get('/history', [AiVerificationController::class, 'history'])->name('history');
        Route::post('/run', [AiVerificationController::class, 'run'])->middleware('throttle:3,1')->name('run');
    });
});

Route::middleware(['auth:sanctum', 'manual.review', 'member.activity'])->prefix('admin/verifications')->name('api.v1.admin.verifications.')->group(function () {
    Route::get('/', [VerificationController::class, 'queue'])->name('queue');
    Route::get('/{verification}', [VerificationController::class, 'show'])->name('show');
    Route::post('/{verification}/approve', [VerificationController::class, 'approve'])->name('approve');
    Route::post('/{verification}/reject', [VerificationController::class, 'reject'])->name('reject');
});

Route::prefix('payments')->name('api.v1.payments.')->group(function () {
    Route::post('/webhooks/stripe', [PaymentController::class, 'stripeWebhook'])->name('webhooks.stripe');
    Route::post('/webhooks/easypaisa', [PaymentController::class, 'easypaisaWebhook'])->name('webhooks.easypaisa');
    Route::post('/webhooks/jazzcash', [PaymentController::class, 'jazzcashWebhook'])->name('webhooks.jazzcash');

    Route::middleware(['auth:sanctum', 'manual.review', 'member.activity'])->group(function () {
        Route::get('/plans', [PaymentController::class, 'plans'])->name('plans');
        Route::get('/coins/pricing', [PaymentController::class, 'coinPricing'])->name('coins.pricing');
        Route::get('/current', [PaymentController::class, 'current'])->name('current');
        Route::get('/gateways', [PaymentController::class, 'gateways'])->name('gateways');
        Route::get('/gateways/{gateway}', [PaymentController::class, 'gateway'])->whereNumber('gateway')->name('gateways.show');
        Route::get('/packages/{package}', [PaymentController::class, 'package'])->whereNumber('package')->name('package');
        Route::get('/usage', [PaymentController::class, 'usage'])->name('usage');
        Route::post('/checkout', [PaymentController::class, 'checkout'])->middleware('throttle:10,1')->name('checkout');
        Route::post('/checkout/{payment}/retry', [PaymentController::class, 'retry'])->whereNumber('payment')->middleware('throttle:5,1')->name('checkout.retry');
        Route::get('/history', [PaymentController::class, 'history'])->name('history');
        Route::get('/checkout/{payment}/status', [PaymentController::class, 'checkoutStatus'])->whereNumber('payment')->name('checkout.status');
        Route::get('/invoices/{payment}', [PaymentController::class, 'invoice'])->name('invoice');
        Route::get('/refund-requests', [\App\Http\Controllers\Api\V1\Payment\RefundRequestController::class, 'index'])->name('refunds.index');
        Route::post('/refund-requests/{payment}', [\App\Http\Controllers\Api\V1\Payment\RefundRequestController::class, 'store'])->whereNumber('payment')->middleware('throttle:5,1')->name('refunds.store');
        Route::post('/coupons/validate', [PaymentController::class, 'validateCoupon'])->middleware('throttle:20,1')->name('coupons.validate');
    });
});

Route::middleware(['auth:sanctum', 'manual.review', 'member.activity'])->get('/message-templates', [\App\Http\Controllers\Api\V1\Messaging\MessageTemplateController::class, 'index'])->name('api.v1.message-templates');

Route::middleware(['auth:sanctum', 'manual.review', 'member.activity'])->prefix('rewards')->name('api.v1.rewards.')->group(function () {
    Route::get('/welcome', [\App\Http\Controllers\Api\V1\Rewards\RewardsController::class, 'welcome'])->name('welcome');
    Route::post('/welcome/claim', [\App\Http\Controllers\Api\V1\Rewards\RewardsController::class, 'claimWelcome'])->middleware('throttle:10,1')->name('welcome.claim');
    Route::get('/platinum-gift', [\App\Http\Controllers\Api\V1\Rewards\RewardsController::class, 'platinumGift'])->name('platinum_gift');
    Route::post('/platinum-gift/claim', [\App\Http\Controllers\Api\V1\Rewards\RewardsController::class, 'claimPlatinumGift'])->middleware('throttle:10,1')->name('platinum_gift.claim');
});

Route::middleware(['auth:sanctum', 'manual.review', 'member.activity'])->prefix('notifications')->name('api.v1.notifications.')->group(function () {
    Route::get('/', [NotificationController::class, 'index'])->name('index');
    Route::get('/unread-count', [NotificationController::class, 'unreadCount'])->name('unread_count');
    Route::post('/mark-all-read', [NotificationController::class, 'markAllRead'])->name('mark_all_read');
    Route::get('/preferences', [NotificationController::class, 'preferences'])->name('preferences');
    Route::patch('/preferences', [NotificationController::class, 'updatePreferences'])->name('preferences.update');
    Route::post('/push-tokens', [NotificationController::class, 'storePushToken'])->name('push_tokens.store');
    Route::delete('/push-tokens/{token}', [NotificationController::class, 'deletePushToken'])->name('push_tokens.delete');
    Route::post('/{notification}/read', [NotificationController::class, 'markRead'])->name('read');
    Route::post('/{notification}/click', [NotificationController::class, 'markClicked'])->name('click');
});

Route::middleware(['auth:sanctum', 'manual.review', 'member.activity'])->prefix('family')->name('api.v1.family.')->group(function () {
    Route::get('/dashboard', [FamilyController::class, 'dashboard'])->name('dashboard');
    Route::get('/guardians', [FamilyController::class, 'guardians'])->name('guardians');
    Route::post('/guardians', [FamilyController::class, 'storeGuardian'])->name('guardians.store');
    Route::patch('/guardians/{guardian}', [FamilyController::class, 'updateGuardian'])->name('guardians.update');
    Route::post('/guardians/{guardian}/approve', [FamilyController::class, 'approveGuardian'])->name('guardians.approve');
    Route::delete('/guardians/{guardian}', [FamilyController::class, 'revokeGuardian'])->name('guardians.delete');
    Route::post('/wali-mode', [FamilyController::class, 'waliMode'])->name('wali_mode');
    Route::get('/managed-profiles', [FamilyController::class, 'managedProfiles'])->name('managed_profiles');
    Route::get('/approval-requests', [FamilyController::class, 'approvalRequests'])->name('approval_requests');
    Route::post('/approval-requests', [FamilyController::class, 'requestApproval'])->name('approval_requests.store');
    Route::post('/approval-requests/{approval}/approve', [FamilyController::class, 'approveRequest'])->name('approval_requests.approve');
    Route::post('/approval-requests/{approval}/reject', [FamilyController::class, 'rejectRequest'])->name('approval_requests.reject');
    Route::get('/notes/{profile}', [FamilyController::class, 'notes'])->name('notes');
    Route::post('/notes', [FamilyController::class, 'storeNote'])->name('notes.store');
    Route::get('/conversations', [FamilyController::class, 'conversations'])->name('conversations');
    Route::post('/conversations', [FamilyController::class, 'startConversation'])->name('conversations.store');
    Route::get('/conversations/{conversation}/messages', [FamilyController::class, 'messages'])->name('conversations.messages');
    Route::post('/conversations/{conversation}/messages', [FamilyController::class, 'sendMessage'])->name('conversations.messages.store');
    Route::get('/digest/preview', [FamilyController::class, 'digestPreview'])->name('digest.preview');

    // ── Guardian Mode (spec §5–§25) ─────────────────────────────────────────
    Route::get('/guardian-mode/status', [FamilyController::class, 'guardianModeStatus'])->name('guardian_mode.status');
    Route::post('/guardian-mode', [FamilyController::class, 'toggleGuardianMode'])->name('guardian_mode.toggle');
    Route::get('/guardian-invitations', [FamilyController::class, 'guardianInvitations'])->name('guardian_invitations.index');
    Route::post('/guardian-invitations', [FamilyController::class, 'storeGuardianInvitation'])->middleware('throttle:10,1')->name('guardian_invitations.store');
    Route::post('/guardian-invitations/accept', [FamilyController::class, 'acceptGuardianInvitation'])->name('guardian_invitations.accept');
    Route::post('/guardians/{guardian}/pause', [FamilyController::class, 'pauseGuardian'])->whereNumber('guardian')->name('guardians.pause');
    Route::post('/guardians/{guardian}/resume', [FamilyController::class, 'resumeGuardian'])->whereNumber('guardian')->name('guardians.resume');
    Route::patch('/guardians/{guardian}/permissions', [FamilyController::class, 'updateGuardianPermissions'])->whereNumber('guardian')->name('guardians.permissions');
    Route::get('/{profile}/activity', [FamilyController::class, 'guardianActivity'])->whereNumber('profile')->name('guardians.activity');

    // Family introductions (§15)
    Route::get('/introductions', [FamilyController::class, 'introductions'])->name('introductions.index');
    Route::post('/introductions', [FamilyController::class, 'storeIntroduction'])->name('introductions.store');
    Route::post('/introductions/{introduction}/respond', [FamilyController::class, 'respondIntroduction'])->whereNumber('introduction')->name('introductions.respond');
    Route::post('/introductions/{introduction}/cancel', [FamilyController::class, 'cancelIntroduction'])->whereNumber('introduction')->name('introductions.cancel');
});

// Gift module — the coin deduction happens server-side from the existing
// package balance (members.remaining_interest). Prices never come from the client.
Route::middleware(['auth:sanctum', 'manual.review', 'member.activity'])->prefix('gifts')->name('api.v1.gifts.')->group(function (): void {
    Route::get('/', [GiftController::class, 'index'])->name('index');
    Route::get('/received', [GiftController::class, 'received'])->name('received');
    Route::get('/sent', [GiftController::class, 'sent'])->name('sent');
    Route::post('/send', [GiftController::class, 'send'])->middleware('throttle:20,1')->name('send');
    Route::get('/transactions/{transaction}', [GiftController::class, 'transaction'])->whereNumber('transaction')->name('transactions.show');
    Route::get('/{gift}', [GiftController::class, 'show'])->whereNumber('gift')->name('show');
});

// Admin gift management (view/edit prices/enable-disable/stats).
Route::middleware(['auth:sanctum'])->prefix('admin/gifts')->name('api.v1.admin.gifts.')->group(function (): void {
    Route::get('/', [GiftAdminController::class, 'index'])->name('index');
    Route::get('/stats', [GiftAdminController::class, 'stats'])->name('stats');
    Route::post('/', [GiftAdminController::class, 'store'])->name('store');
    Route::patch('/{gift}', [GiftAdminController::class, 'update'])->whereNumber('gift')->name('update');
    Route::delete('/{gift}', [GiftAdminController::class, 'destroy'])->whereNumber('gift')->name('destroy');
});

// Guardian-side review endpoints (the guardian is the authenticated caller).
Route::middleware(['auth:sanctum', 'manual.review', 'member.activity'])->prefix('guardian')->name('api.v1.guardian.')->group(function () {
    Route::get('/matches', [FamilyController::class, 'guardianMatches'])->name('matches');
    Route::post('/matches/shortlist', [FamilyController::class, 'guardianShortlist'])->name('matches.shortlist');
    Route::post('/matches/feedback', [FamilyController::class, 'guardianFeedback'])->name('matches.feedback');
    Route::post('/matches/note', [FamilyController::class, 'guardianNote'])->name('matches.note');
});

/*
| Guest (no-auth) endpoints. These intentionally sit OUTSIDE the sanctum
| group: they power the pre-login "Proposals for you" preview screen, and
| they only ever expose the public marketing slice of a profile (name, age,
| city, profession, short introduction, verified flag) — never contact
| details, photos beyond the avatar, or anything privacy-gated.
*/
Route::prefix('public')->name('api.v1.public.')->group(function () {
    Route::get('/discover', [\App\Http\Controllers\Api\V1\PublicDiscoverController::class, 'index'])
        ->middleware('throttle:30,1')->name('discover');

    // Guest Help Center form (name / email / description) — the pre-login
    // visitor's way to reach the team. Throttled harder: it is anonymous.
    Route::post('/help', [\App\Http\Controllers\Api\V1\PublicHelpController::class, 'submit'])
        ->middleware('throttle:10,1')->name('help');
});

Route::prefix('content')->name('api.v1.content.')->group(function () {
    Route::get('/articles', [ContentController::class, 'articles'])->name('articles');
    Route::get('/articles/{slug}', [ContentController::class, 'article'])->name('articles.show');
    Route::get('/success-stories', [ContentController::class, 'successStories'])->name('success_stories');
    Route::get('/advice', [ContentController::class, 'advice'])->name('advice');
    Route::get('/expert/questions', [ContentController::class, 'expertQuestions'])->name('expert.questions');
    Route::get('/forums', [ContentController::class, 'forums'])->name('forums');
    Route::get('/forums/{forum}/threads', [ContentController::class, 'threads'])->name('threads');
    Route::get('/threads/{thread}/posts', [ContentController::class, 'posts'])->name('posts');
    Route::get('/webinars', [ContentController::class, 'webinars'])->name('webinars');
    Route::get('/marriage-tips', [ContentController::class, 'marriageTips'])->name('marriage_tips');
    Route::get('/regional-updates', [ContentController::class, 'regionalUpdates'])->name('regional_updates');

    Route::middleware(['auth:sanctum', 'manual.review', 'member.activity'])->group(function () {
        Route::post('/success-stories', [ContentController::class, 'storeSuccessStory'])->name('success_stories.store');
        Route::post('/expert/questions', [ContentController::class, 'storeExpertQuestion'])->name('expert.questions.store');
        Route::post('/forums/{forum}/threads', [ContentController::class, 'storeThread'])->name('threads.store');
        Route::post('/threads/{thread}/posts', [ContentController::class, 'storePost'])->name('posts.store');
        Route::post('/webinars/{webinar}/register', [ContentController::class, 'registerWebinar'])->name('webinars.register');
    });
});

Route::middleware(['auth:sanctum', 'manual.review', 'member.activity'])->prefix('safety')->name('api.v1.safety.')->group(function () {
    Route::post('/report', [SafetyController::class, 'report'])->middleware('throttle:10,1')->name('report');
    Route::post('/block', [SafetyController::class, 'block'])->name('block');
    Route::post('/mute', [SafetyController::class, 'mute'])->name('mute');
    Route::post('/restrict', [SafetyController::class, 'restrict'])->name('restrict');
    Route::get('/moderation-cases', [SafetyController::class, 'queue'])->name('moderation_cases');
    Route::post('/moderation-cases/{case}/resolve', [SafetyController::class, 'resolve'])->name('moderation_cases.resolve');
});

Route::middleware(['auth:sanctum', 'manual.review', 'member.activity'])->prefix('ai')->name('api.v1.ai.')->group(function () {
    Route::post('/bio', [AiController::class, 'bio'])->middleware('throttle:20,1')->name('bio');
    Route::post('/conversation-starters', [AiController::class, 'conversationStarters'])->middleware('throttle:20,1')->name('conversation_starters');
    Route::post('/profile-quality', [AiController::class, 'profileQuality'])->middleware('throttle:20,1')->name('profile_quality');
    Route::post('/scam-check', [AiController::class, 'scamCheck'])->middleware('throttle:30,1')->name('scam_check');
    Route::post('/red-flag-check', [AiController::class, 'redFlagCheck'])->middleware('throttle:30,1')->name('red_flag_check');
});

/*
| API catch-all: unknown /api/v1/* paths must answer JSON 404, never fall
| through to the website. Keep this after every real API route; Laravel
| evaluates route declarations in order.
*/
Route::fallback(function () {
    return \App\Support\Api\ApiResponse::error('API route not found.', 404, 'not_found');
});




Route::middleware(['auth:sanctum', 'manual.review', 'member.activity'])->prefix('completion')->name('api.v1.completion.')->group(function () {
    Route::post('/events', [CompletionController::class, 'track'])->name('events.store');
    Route::post('/nps', [CompletionController::class, 'nps'])->name('nps.store');
    Route::post('/got-match', [CompletionController::class, 'gotMatch'])->name('got_match.store');
    Route::get('/sponsored', [CompletionController::class, 'sponsored'])->name('sponsored.index');
    Route::get('/rewards', [CompletionController::class, 'rewards'])->name('rewards.index');
    Route::get('/profile-link', [CompletionController::class, 'profileLink'])->name('profile_link');
});
