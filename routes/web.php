<?php

use App\Http\Controllers\AdditionalMemberInfoController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\AamarpayController;
use App\Http\Controllers\AizUploadController;
use App\Http\Controllers\AstrologyController;
use App\Http\Controllers\AttitudeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\CasteController;
use App\Http\Controllers\CallController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\ContactUsController;
use App\Http\Controllers\CurrencyController;
use App\Http\Controllers\DemoController;
use App\Http\Controllers\EducationController;
use App\Http\Controllers\ExpressInterestController;
use App\Http\Controllers\FamilyController;
use App\Http\Controllers\GalleryImageController;
use App\Http\Controllers\HappyStoryController;
use App\Http\Controllers\HobbyController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HoroscopeProfileMatchController;
use App\Http\Controllers\IgnoredUserController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\LifestyleController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PackagePaymentController;
use App\Http\Controllers\PackageUsageController;
use App\Http\Controllers\PartnerExpectationController;
use App\Http\Controllers\PaypalController;
use App\Http\Controllers\PaystackController;
use App\Http\Controllers\PaytmController;
use App\Http\Controllers\PhonepeController;
use App\Http\Controllers\PhysicalAttributeController;
use App\Http\Controllers\ProfileMatchController;
use App\Http\Controllers\RazorpayController;
use App\Http\Controllers\ProfileViewerController;
use App\Http\Controllers\ProfileShareController;
use App\Http\Controllers\RecidencyController;
use App\Http\Controllers\ReportedUserController;
use App\Http\Controllers\ShortlistController;
use App\Http\Controllers\SpiritualBackgroundController;
use App\Http\Controllers\SslcommerzController;
use App\Http\Controllers\StateController;
use App\Http\Controllers\StripeController;
use App\Http\Controllers\SubCasteController;
use App\Http\Controllers\InstamojoController;
use App\Http\Controllers\ViewContactController;
use App\Http\Controllers\ViewGalleryImageController;
use App\Http\Controllers\ViewProfilePictureController;
use App\Http\Controllers\V1PlatformConsoleController;
use App\Http\Controllers\WalletController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
*/

//demo
Route::controller(DemoController::class)->group(function () {
    Route::get('/demo/cron_1', 'cron_1');
    Route::get('/demo/cron_2', 'cron_2');
});

// Auth::routes();

// Google Play Console requirement: a public web page describing account
// deletion and the data that is removed.
Route::view('/delete-account', 'frontend.delete_account')->name('delete-account');
Route::view('/csae-standards', 'frontend.csae_standards')->name('csae-standards');

Route::controller(HomeController::class)->group(function () {
    // Home Page
    Route::get('/', 'index')->name('home');

    // Compatibility alias for the project's common XAMPP folder URL.
    // Normally Symfony strips /hamqadam as the request base path and the '/'
    // route above handles it. This alias also covers Apache setups that pass
    // the folder segment through to Laravel instead of recognizing it as the
    // base path. It is intentionally unnamed and does not affect route('home').
    Route::get('/hamqadam', 'index');

    // fcm
    Route::post('/fcm-token', 'updateToken')->name('fcmToken');
    Route::get('/firebase-messaging-config.js', 'firebase_messaging_config')->name('firebase.messaging.config');

    Route::get('/email_change/callback', 'email_change_callback')->name('email_change.callback');
    Route::post('/password/reset/email/submit', 'reset_password_with_code')->name('password.update');
    Route::get('/users/login', 'login')->name('user.login');
    Route::get('/happy-stories', [\App\Http\Controllers\PublicEditorialListingController::class, 'stories'])->name('happy_stories');
    Route::get('/story_details/{id}', 'story_details')->name('story_details');
    Route::get('/users/blocked', 'user_account_blocked')->name('user.blocked');
    Route::post('/registration/verification-code-send', 'sendRegVerificationCode')->name('verification_code_send');
    Route::post('/registration/verification-code-confirmation', 'regVerifyCodeConfirmation')->name('verify_code_confirmation');
});

// Uploader
Route::get('/refresh-csrf', function () {
    return csrf_token();
});

Route::controller(AizUploadController::class)->group(function () {
    Route::post('/aiz-uploader', 'show_uploader');
    Route::post('/aiz-uploader/upload', 'upload');
    Route::get('/aiz-uploader/get_uploaded_files', 'get_uploaded_files');
    Route::delete('/aiz-uploader/destroy/{id}', 'destroy');
    Route::post('/aiz-uploader/get_file_by_ids', 'get_preview_files');
    Route::get('/aiz-uploader/download/{id}', 'attachment_download')->name('download_attachment');
    Route::get('/migrate/database', 'migrate_database');
});

// Auth::routes(['verify' => true]);
Route::controller(LoginController::class)->group(function () {
    Route::get('/logout', 'logout')->name('user.logout');
    Route::get('/social-login/redirect/{provider}', 'redirectToProvider')->name('social.login');
    Route::get('/social-login/{provider}/callback', 'handleProviderCallback')->name('social.callback');
});

Route::controller(VerificationController::class)->group(function () {
    Route::get('/email/resend', 'resend')->name('verification.resend');
    Route::get('/verification-confirmation/{code}', 'verification_confirmation')->name('email.verification.confirmation');
});

Route::get('/email/verify', function () {
    return redirect()->route('verification');
})->middleware('auth')->name('verification.notice');

Route::post('/language', [LanguageController::class, 'changeLanguage'])->name('language.change');
Route::get('/p/{user}', [ProfileShareController::class, 'show'])->whereNumber('user')->name('profile.share');
Route::get('/packages', [PackageController::class, 'select_package'])->name('packages');

// Email digest: explicit opt-in, throttle and confirmation.
Route::post('/blog/subscribe', [\App\Http\Controllers\PublicBlogSubscribeController::class,'subscribe'])->middleware('throttle:5,1')->name('public.blog.subscribe');
Route::get('/blog/unsubscribe/{token}', [\App\Http\Controllers\PublicBlogSubscribeController::class,'unsubscribe'])->name('public.blog.unsubscribe');

//Blog
Route::controller(BlogController::class)->group(function () {
    Route::get('/blog', [\App\Http\Controllers\PublicEditorialListingController::class, 'blogs'])->name('blog');
    Route::get('/blog/{slug}', 'blog_details')->name('blog.details');
    Route::get('/blog/description/{slug}', 'blog_description')->name('blog.description');
});


Route::group(['middleware' => ['verified']], function () {
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');

    Route::controller(MemberController::class)->group(function () {
        Route::get('/member/verification', 'verification_form')->name('member.verification');
        Route::post('/member/verification-info/store', 'verification_info_store')->name('member.verification_info.store');
    });

    // AI identity verification, triggered from the member dashboard button.
    // Throttled because it calls a CPU-bound model on the AI host.
    Route::post('/member/ai-verification/run', [\App\Http\Controllers\AiVerificationWebController::class, 'run'])
        ->middleware('throttle:3,1')
        ->name('member.ai_verification.run');
});

/*
| Post-registration identity gate. Only needs `auth` - a brand-new member has
| not necessarily passed the `verified` middleware yet, and the whole point of
| this screen is to run before they reach the dashboard.
*/
Route::middleware('auth')->group(function () {
    Route::get('/register/ai-verification', [\App\Http\Controllers\AiVerificationWebController::class, 'gate'])
        ->name('register.ai_verification');
    Route::post('/register/ai-verification/run', [\App\Http\Controllers\AiVerificationWebController::class, 'runForRegistration'])
        ->middleware('throttle:6,1')
        ->name('register.ai_verification.run');
});

Route::post('/registration/states/get-by-country', [StateController::class, 'get_state_by_country'])->name('registration.states.get_by_country');
Route::post('/registration/cities/get-by-state', [CityController::class, 'get_cities_by_state'])->name('registration.cities.get_by_state');
Route::post('/registration/castes/get-by-religion', [CasteController::class, 'get_caste_by_religion'])->name('registration.castes.get_by_religion');
Route::post('/registration/sub-castes/get-by-caste', [SubCasteController::class, 'get_sub_castes_by_religion'])->name('registration.sub_castes.get_by_caste');

// New AJAX routes for controlled dropdowns
Route::post('/registration/professions/get-by-category', [App\Http\Controllers\ProfessionController::class, 'get_professions_by_category'])->name('registration.professions.get_by_category');
Route::post('/registration/degrees/get-by-education-level', [App\Http\Controllers\DegreeController::class, 'get_degrees_by_education_level'])->name('registration.degrees.get_by_education_level');
Route::post('/registration/fields-of-study/get-by-degree', [App\Http\Controllers\FieldOfStudyController::class, 'get_fields_of_study_by_degree'])->name('registration.fields_of_study.get_by_degree');
Route::post('/registration/institutions/get-by-location', [App\Http\Controllers\InstitutionController::class, 'get_institutions_by_location'])->name('registration.institutions.get_by_location');
Route::post('/registration/sect-main/get-by-religion', [App\Http\Controllers\SectMainController::class, 'get_sect_main_by_religion'])->name('registration.sect_main.get_by_religion');
Route::post('/registration/school-of-thought/get-by-sect', [App\Http\Controllers\SchoolOfThoughtController::class, 'get_school_of_thought_by_sect'])->name('registration.school_of_thought.get_by_sect');
Route::post('/registration/traditions/get-by-school-of-thought', [App\Http\Controllers\TraditionController::class, 'get_traditions_by_school_of_thought'])->name('registration.traditions.get_by_school_of_thought');

Route::get('/guardian-mode/accept/{token}', [\App\Http\Controllers\GuardianModeWebController::class, 'acceptInvitationByToken'])->name('guardian_mode.web_accept_token');

Route::group(['middleware' => ['member', 'verified', 'manual.review']], function () {
    Route::get('/member/ai-dashboard', [V1PlatformConsoleController::class, 'member'])->name('member.v1_dashboard');

    // ── Guardian Mode / Family Module (website) ───────────────────────────
    Route::controller(\App\Http\Controllers\GuardianModeWebController::class)->group(function (): void {
        Route::get('/guardian-mode', 'index')->name('guardian_mode.index');
        Route::post('/guardian-mode/toggle', 'toggle')->name('guardian_mode.toggle');
        Route::post('/guardian-mode/invitations', 'storeInvitation')->middleware('throttle:10,1')->name('guardian_mode.invitations.store');
        Route::post('/guardian-mode/invitations/{invitation}/revoke', 'revokeInvitation')->whereNumber('invitation')->name('guardian_mode.invitations.revoke');
        Route::post('/guardian-mode/guardians/{link}/{action}', 'lifecycle')->whereNumber('link')->whereIn('action', ['pause', 'resume', 'revoke', 'grant', 'restore'])->name('guardian_mode.lifecycle');
        Route::get('/guardian-mode/guardians/{link}/permissions', 'editPermissions')->whereNumber('link')->name('guardian_mode.permissions.edit');
        Route::post('/guardian-mode/guardians/{link}/permissions', 'updatePermissions')->whereNumber('link')->name('guardian_mode.permissions.update');
        Route::get('/guardian-mode/activity', 'activity')->name('guardian_mode.activity');
        Route::get('/guardian-mode/introductions', 'introductions')->name('guardian_mode.introductions');
        Route::post('/guardian-mode/introductions', 'storeIntroduction')->name('guardian_mode.introductions.store');
        Route::post('/guardian-mode/introductions/{introduction}/respond', 'respondIntroduction')->whereNumber('introduction')->name('guardian_mode.introductions.respond');
        Route::post('/guardian-mode/accept', 'acceptInvitationForm')->name('guardian_mode.web_accept_form');

        // Guardian's own panel
        Route::get('/guardian-panel', 'guardianPanel')->name('guardian_panel.index');
        Route::get('/guardian-panel/matches', 'guardianMatches')->name('guardian_panel.matches');
        Route::post('/guardian-panel/feedback', 'guardianFeedbackAction')->name('guardian_panel.feedback');
    });
});


// Profile details are accessible to authenticated approved members without a paid package.
// Other discovery and paid actions retain the existing check.package middleware.
Route::middleware(['auth', 'member', 'verified', 'manual.review', 'activated'])->group(function () {
    Route::get('/member-profile/{id}', [HomeController::class, 'view_member_profile'])
        ->whereNumber('id')->name('member_profile');
});

Route::middleware(['auth','member','verified','manual.review','activated'])->group(function(){
 Route::post('/member/profiles/{member}/like',[\App\Http\Controllers\MemberAppreciationController::class,'like'])->whereNumber('member')->middleware('throttle:30,1')->name('member.profile.like');
 Route::post('/member/profiles/{member}/super-like',[\App\Http\Controllers\MemberAppreciationController::class,'superLike'])->whereNumber('member')->middleware('throttle:10,1')->name('member.profile.superlike');
 Route::post('/member/platinum-gift/claim',[\App\Http\Controllers\PlatinumGiftController::class,'claim'])->middleware('throttle:10,1')->name('member.platinum_gift.claim');
 Route::get('/member/super-likes',[\App\Http\Controllers\MemberAppreciationController::class,'history'])->name('member.superlikes.history');
});

// Virtual gifting shares the mobile GiftService and existing member coin wallet.
Route::middleware(['auth','member','verified','manual.review','activated'])->prefix('member/gifts')->name('member.gifts.')->group(function () {
 Route::get('/', [\App\Http\Controllers\MemberGiftController::class,'index'])->name('index');
 Route::get('/send/{member}', [\App\Http\Controllers\MemberGiftController::class,'compose'])->whereNumber('member')->name('compose');
 Route::post('/send', [\App\Http\Controllers\MemberGiftController::class,'send'])->middleware('throttle:10,1')->name('send');
 Route::get('/transactions/{transaction}', [\App\Http\Controllers\MemberGiftController::class,'transaction'])->whereNumber('transaction')->name('transaction');
});

 // Shortlisting is available to signed-in members regardless of package and coins.
// Other package-gated features retain the existing check.package middleware.
Route::middleware(['auth', 'member', 'verified', 'manual.review', 'activated'])->group(function () {
    Route::controller(ShortlistController::class)->group(function () {
        Route::get('/my-shortlists', 'index')->name('my_shortlists');
        Route::post('/member/add-to-shortlist', 'create')->middleware('throttle:30,1')->name('member.add_to_shortlist');
        Route::post('/member/remove-from-shortlist', 'remove')->middleware('throttle:30,1')->name('member.remove_from_shortlist');
    });
});

Route::group(['middleware' => ['member', 'verified', 'check.package', 'manual.review']], function () {
    Route::controller(HomeController::class)->middleware('activated')->group(function () {
        Route::post('/new-user-email', 'update_email')->name('user.change.email');
        Route::post('/new-user-verification', 'new_verify')->name('user.new.verify');

        Route::any('/member-listing', 'member_listing')->name('member.listing');
        Route::get('/active-members', 'member_listing')->defaults('listing_context', 'standalone')->name('members.public_listing');


        Route::post('/user/remaining_package_value', 'user_remaining_package_value')->name('user.remaining_package_value');
    });


    Route::controller(MemberController::class)->group(function () {
        // Password Change
        Route::middleware('activated')->group(function () {
            Route::get('/members/change-password', 'change_password')->name('member.change_password');
            Route::post('/member/password-update/{id}', 'password_update')->name('member.password_update');
            Route::get('/profile-settings', 'profile_settings')->name('profile_settings');
        });
        // Account deacticvation & deletation
        Route::post('/member/account-activation', 'update_account_deactivation_status')->name('member.account_deactivation');
        Route::post('/member/account-delete', 'account_delete')->name('member.account_delete');
    });

    Route::middleware('activated')->group(function () {
        Route::get('/package-payment-methods/{id}', [PackageController::class, 'package_payemnt_methods'])->name('package_payment_methods');
        Route::controller(PackagePaymentController::class)->group(function () {
            Route::post('/package-payment', 'store')->name('package.payment');
            Route::post('/package-payment/validate-coupon', 'validateCoupon')->name('package.payment.coupon');
            Route::get('/package-purchase-history', 'package_purchase_history')->name('package_purchase_history');
            Route::get('/free-package-purchase/{id}', 'free_package_purchase')->name('free_package_purchase');

        });

        Route::controller(PackageUsageController::class)->group(function () {
            Route::get('/package-usage-history', 'index')->name('package_usage_history');
        });

        // Gallery Image
        Route::resource('/gallery-image', GalleryImageController::class)->except(['destroy']);
        Route::get('/gallery_image/destroy/{id}', [GalleryImageController::class, 'destroy'])->name('gallery_image.destroy');

        // Express Interest
        Route::resource('/express-interest', ExpressInterestController::class);
        Route::controller(ExpressInterestController::class)->group(function () {
            Route::get('/my-interests', 'index')->name('my_interests.index');
            Route::get('/interest/requests', 'interest_requests')->name('interest_requests');
            Route::post('/interest/accept', 'accept_interest')->name('accept_interest');
            Route::post('/interest/reject', 'reject_interest')->name('reject_interest');
            Route::post('/interest/remove', 'remove_interest')->name('remove_interest');
        });

        // Chat
        Route::controller(ChatController::class)->group(function () {
            Route::get('/chat', 'index')->name('all.messages');
            Route::get('/single-chat/{id}', 'chat_view')->name('chat_view');
            Route::post('/chat-reply', 'chat_reply')->name('chat.reply');
            Route::post('/chat/block', 'block_chat')->name('chat.block');
            Route::post('/chat/unblock', 'unblock_chat')->name('chat.unblock');
            Route::post('/chat/clear', 'clear_chat')->name('chat.clear');
            Route::post('/chat/report', 'report_chat')->name('chat.report');
            Route::post('/chat/message/delete', 'delete_message')->name('chat.message.delete');
            Route::post('/chat/typing', 'typing_ping')->name('chat.typing');
            Route::post('/chat/delivered', 'delivered_ping')->name('chat.web.delivered');
            Route::post('/chat/presence', 'presence_ping')->name('chat.web.presence');
            Route::post('/chat/voice-reply', 'voice_reply')->name('chat.voice_reply');
            Route::post('/chat/disappear', 'set_disappear')->name('chat.disappear');
            Route::get('/chat/refresh/{id}', 'chat_refresh')->name('chat_refresh');
            Route::post('/chat/old-messages', 'get_old_messages')->name('get-old-message');
            Route::get('/chat/unread-count', 'unread_count')->name('chat.unread_count');
        });
        Route::controller(CallController::class)->prefix('/chat/calls')->name('chat.call.')->group(function () {
            Route::post('/start', 'start')->name('start');
            Route::post('/{call}/accept', 'accept')->whereNumber('call')->name('accept');
            Route::post('/{call}/reject', 'reject')->whereNumber('call')->name('reject');
            Route::post('/{call}/cancel', 'cancel')->whereNumber('call')->name('cancel');
            Route::post('/{call}/connect', 'connect')->whereNumber('call')->name('connect');
            Route::post('/{call}/end', 'end')->whereNumber('call')->name('end');
            Route::post('/{call}/missed', 'missed')->whereNumber('call')->name('missed');
        });

        Route::get('/member/ask-expert', [\App\Http\Controllers\MemberExpertQuestionController::class, 'index'])->name('member.expert.index');
        Route::get('/member/ask-expert/{question}/conversation', [\App\Http\Controllers\MemberExpertQuestionController::class,'conversation'])->whereNumber('question')->name('member.expert.conversation');
        Route::post('/member/ask-expert/{question}/conversation', [\App\Http\Controllers\MemberExpertQuestionController::class,'reply'])->whereNumber('question')->middleware('throttle:15,1')->name('member.expert.reply');
        Route::post('/member/ask-expert', [\App\Http\Controllers\MemberExpertQuestionController::class, 'store'])->middleware('throttle:5,1')->name('member.expert.store');

        // Ignore list, Add, Remove
        Route::controller(IgnoredUserController::class)->group(function () {
            Route::get('/ignored-list', 'index')->name('my_ignored_list');
            Route::post('/member/add-to-ignore-list', 'add_to_ignore_list')->name('member.add_to_ignore_list');
            Route::post('/member/remove-from-ignored-list', 'remove_from_ignored_list')->name('member.remove_from_ignored_list');
        });

        // Profile_picture view request 
        Route::resource('/profile-picture-view-request', ViewProfilePictureController::class);
        Route::controller(ViewProfilePictureController::class)->group(function () {
            Route::post('/profile-picture-view-request/accept', 'accept_request')->name('profile_picture_view_request_accept');
            Route::post('/profile-picture-view-request/reject', 'reject_request')->name('profile_picture_view_request_reject');
        });


        // Gallery Image View Request
        Route::resource('/gallery-image-view-request', ViewGalleryImageController::class);
        Route::controller(ViewGalleryImageController::class)->group(function () {
            Route::post('/gallery-image-view-request/accept', 'accept_request')->name('gallery_image_view_request_accept');
            Route::post('/gallery-image-view-request/reject', 'reject_request')->name('gallery_image_view_request_reject');
        });


        Route::resource('reportusers', ReportedUserController::class);
        Route::resource('view_contacts', ViewContactController::class);

        // Wallet
        Route::controller(WalletController::class)->group(function () {
            Route::get('/wallet', 'index')->name('wallet.index');
            Route::get('/wallet-recharge-methods', 'wallet_recharge_methods')->name('wallet.recharge_methods');
            Route::post('/recharge', 'recharge')->name('wallet.recharge');
            Route::get('/custom-coins', 'custom_coins_form')->name('custom_coins.form');
            Route::post('/custom-coins/purchase', 'custom_coins_purchase')->name('custom_coins.purchase');
        });

        Route::get('/member/notifications', [NotificationController::class, 'frontend_notify_listing'])->name('frontend.notifications');

        Route::controller(HappyStoryController::class)->group(function () {
            Route::get('/happy-story', 'create')->name('happy_story.member');
            Route::post('/happy-story/store', 'store')->name('happy_story.store');
        });

        Route::resource('profile-viewers', ProfileViewerController::class);
        Route::get('/matched-profiles', [ProfileMatchController::class, 'myMatchedProfiles'])->name('my_matched_profiles');
        Route::get('/matched-profiles/{member}/connection', [\App\Http\Controllers\MemberWorkflowController::class, 'show'])->whereNumber('member')->name('member.workflow.show');
        Route::post('/matched-profiles/{member}/connection/interest', [\App\Http\Controllers\MemberWorkflowController::class, 'interest'])->whereNumber('member')->name('member.workflow.interest');
        Route::post('/connection/interests/{interest}/respond', [\App\Http\Controllers\MemberWorkflowController::class, 'respondInterest'])->whereNumber('interest')->name('member.workflow.interest.respond');
        Route::post('/matched-profiles/{member}/connection/proposal/generate', [\App\Http\Controllers\MemberWorkflowController::class, 'aiDraft'])->whereNumber('member')->middleware('throttle:3,1')->name('member.workflow.proposal.generate');
        Route::post('/matched-profiles/{member}/connection/proposal', [\App\Http\Controllers\MemberWorkflowController::class, 'proposal'])->whereNumber('member')->name('member.workflow.proposal');
        Route::post('/connection/proposals/{proposal}/respond', [\App\Http\Controllers\MemberWorkflowController::class, 'respondProposal'])->whereNumber('proposal')->name('member.workflow.proposal.respond');
        Route::post('/connection/proposals/{proposal}/meetings', [\App\Http\Controllers\MemberWorkflowController::class, 'meeting'])->whereNumber('proposal')->name('member.workflow.meeting');
        Route::post('/connection/meetings/{meeting}/notes', [\App\Http\Controllers\MemberWorkflowController::class, 'meetingNotes'])->whereNumber('meeting')->name('member.workflow.meeting.notes');
        Route::post('/connection/proposals/{proposal}/relationship', [\App\Http\Controllers\MemberWorkflowController::class, 'relationshipStatus'])->whereNumber('proposal')->name('member.workflow.relationship');
        Route::post('/connection/preferences', [\App\Http\Controllers\MemberWorkflowController::class, 'preferences'])->name('member.workflow.preferences');
        Route::get('/matched-profiles/{member}/why', [\App\Http\Controllers\MemberMatchDetailController::class, 'show'])->whereNumber('member')->name('member.match.why');
        Route::get('/matched-profiles/{member}/why.json', [\App\Http\Controllers\MatchWhyController::class, 'show'])->whereNumber('member')->name('member.match.why.json');
        Route::get('/matched-profiles/{member}/proposal', [\App\Http\Controllers\MemberMatchActionController::class, 'showProposal'])->whereNumber('member')->name('member.match.proposal.show');
        Route::post('/matched-profiles/{member}/proposal', [\App\Http\Controllers\MemberMatchActionController::class, 'propose'])->whereNumber('member')->name('member.match.propose');
        Route::get('/horoscope-matched-profiles', [HoroscopeProfileMatchController::class, 'horoscopeMatchedProfiles'])->name('horoscope_matched_profiles');
        Route::get('/matched-refresh', [ProfileMatchController::class, 'matchedRefresh'])->name('match.refresh');
        Route::get('/horoscope-matched-refresh', [HoroscopeProfileMatchController::class, 'horoscopeMatchedRefresh'])->name('horoscope.match.refresh');
    });
});

Route::group(['middleware' => ['auth','activated','manual.review']], function () {

    // member info edit
    Route::controller(MemberController::class)->group(function () {
        Route::post('/members/introduction_update/{id}', 'introduction_update')->name('member.introduction.update');
        Route::post('/members/basic_info_update/{id}', 'basic_info_update')->name('member.basic_info_update');
        Route::post('/members/language_info_update/{id}', 'language_info_update')->name('member.language_info_update');
    });


    Route::resource('/address', AddressController::class);

    // Member education
    Route::resource('/education', EducationController::class)->except(['create', 'edit', 'destroy']);
    Route::controller(EducationController::class)->group(function () {
        Route::post('/education/create', 'create')->name('education.create');
        Route::post('/education/edit', 'edit')->name('education.edit');
        Route::post('/education/update_education_present_status', 'update_education_present_status')->name('education.update_education_present_status');
        Route::post('/education/update-highest-degree', 'updateHighestDegree')->name('education.update_highest_degree');

        Route::get('/education/destroy/{id}', 'destroy')->name('education.destroy');
    });


    // Member Career
    Route::resource('/career', CareerController::class)->except(['create', 'edit', 'destroy']);
    Route::controller(CareerController::class)->group(function () {
        Route::post('/career/create', 'create')->name('career.create');
        Route::post('/career/edit', 'edit')->name('career.edit');
        Route::post('/career/update_career_present_status', 'update_career_present_status')->name('career.update_career_present_status');
        Route::get('/career/destroy/{id}', 'destroy')->name('career.destroy');
    });

    Route::resource('/physical-attribute', PhysicalAttributeController::class);
    Route::resource('/hobbies', HobbyController::class);
    Route::resource('/attitudes', AttitudeController::class);
    Route::resource('/recidencies', RecidencyController::class);
    Route::resource('/lifestyles', LifestyleController::class);
    Route::resource('/astrologies', AstrologyController::class);
    Route::resource('/families', FamilyController::class);
    Route::resource('/spiritual_backgrounds', SpiritualBackgroundController::class);
    Route::resource('/partner_expectations', PartnerExpectationController::class);
    Route::post('/additional-member-info/update', [AdditionalMemberInfoController::class, 'update'])->name('additional_member_info.update');

    Route::post('/states/get_state_by_country', [StateController::class, 'get_state_by_country'])->name('states.get_state_by_country');
    Route::post('/cities/get_cities_by_state', [CityController::class, 'get_cities_by_state'])->name('cities.get_cities_by_state');
    Route::post('/castes/get_caste_by_religion', [CasteController::class, 'get_caste_by_religion'])->name('castes.get_caste_by_religion');
    Route::post('/sub-castes/get_sub_castes_by_religion', [SubCasteController::class, 'get_sub_castes_by_religion'])->name('sub_castes.get_sub_castes_by_religion');

    Route::get('/package-payment-invoice/{id}', [PackagePaymentController::class, 'package_payment_invoice'])->name('package_payment.invoice');

    Route::controller(NotificationController::class)->group(function () {
        Route::get('/notification-view/{id}', 'notification_view')->name('notification_view');
        Route::get('/notification/mark-all-as-read', 'mark_all_as_read')->name('notification.mark_all_as_read');
    });
});

// Contact Us page
Route::controller(ContactUsController::class)->group(function () {
    Route::get('/contact-us/page', 'show_contact_us_page')->name('contact_us');
    Route::post('/contact-us', 'store')->name('contact-us.store');
});

// Payment gateway Redirect

//Paypal START
Route::get('/paypal/payment/done', [PaypalController::class, 'getDone'])->name('payment.done');
Route::get('/paypal/payment/cancel', [PaypalController::class, 'getCancel'])->name('payment.cancel');
//Paypal END

//amarpay

Route::post('/aamarpay/success', [AamarpayController::class, 'success'])->name('aamarpay.success');
Route::post('/aamarpay/fail', [AamarpayController::class, 'fail'])->name('aamarpay.fail');

// SSLCOMMERZ Start
Route::get('/sslcommerz/pay', [SslcommerzController::class, 'index']);
Route::any('/sslcommerz/success', [SslcommerzController::class, 'success'])->name('sslcommerz.success');
Route::any('/sslcommerz/fail', [SslcommerzController::class, 'fail']);
Route::any('/sslcommerz/cancel', [SslcommerzController::class, 'cancel']);
Route::post('/sslcommerz/ipn', [SslcommerzController::class, 'ipn']);


Route::get('/instamojo/payment/pay-success', [InstamojoController::class, 'success'])->name('instamojo.success');
Route::post('rozer/payment/pay-success', [RazorpayController::class, 'payment'])->name('payment.rozer');
Route::get('/paystack/payment/callback', [PaystackController::class, 'handleGatewayCallback']);

//Stipe Start
Route::controller(StripeController::class)->group(function () {
    Route::get('stripe', 'stripe');
    Route::post('/stripe/create-checkout-session', 'create_checkout_session')->name('stripe.get_token');
    Route::any('/stripe/payment/callback', 'callback')->name('stripe.callback');
    Route::get('/stripe/success', 'success')->name('stripe.success');
    Route::get('/stripe/cancel', 'cancel')->name('stripe.cancel');
});
//Stripe END

// Landing page a hosted card checkout (Stripe Checkout) returns the browser
// to after the charge. The app itself confirms the payment by polling
// GET /api/v1/payments/checkout/{id}/status, so this page only has to tell the
// member it is safe to close the tab — and keep the rose look of the app.
Route::get('/payment/complete', function () {
    $cancelled = request()->boolean('cancelled');
    $title = $cancelled ? 'Payment cancelled' : 'Payment received';
    $line = $cancelled
        ? 'No amount was taken. You can try again from the HamQadam app.'
        : 'Thank you — your payment is being confirmed. You can close this page and go back to the HamQadam app.';
    $glyph = $cancelled ? '&#10006;' : '&#10004;';
    $cta = $cancelled ? 'Back to app' : 'Continue in the app';

    $html = '<!doctype html><html lang="en"><head><meta charset="utf-8">'
        .'<meta name="viewport" content="width=device-width, initial-scale=1">'
        .'<title>'.$title.' — HamQadam</title></head>'
        .'<body style="margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;text-align:center;'
        .'font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Arial,sans-serif;background:#FDF4F4;color:#3E2732">'
        .'<div style="padding:36px 24px;max-width:420px">'
        .'<div style="width:76px;height:76px;margin:0 auto;border-radius:50%;background:linear-gradient(135deg,#E9A8B5,#CE8492);'
        .'color:#fff;font-size:34px;line-height:76px">'.$glyph.'</div>'
        .'<h1 style="font-size:24px;margin:22px 0 10px;font-weight:800">'.$title.'</h1>'
        .'<p style="margin:0 0 26px;line-height:1.65;color:#5A4550">'.$line.'</p>'
        .'<a href="'.url('/').'" style="display:inline-block;padding:13px 26px;border-radius:999px;text-decoration:none;font-weight:700;'
        .'color:#fff;background:linear-gradient(135deg,#E9A8B5,#DC8E9C)">'.$cta.'</a>'
        .'</div></body></html>';

    return response($html, 200, ['Content-Type' => 'text/html; charset=UTF-8']);
})->name('payment.complete');

//Paytm
Route::get('/paytm/index', [PaytmController::class, 'index']);
Route::post('/paytm/callback', [PaytmController::class, 'callback'])->name('paytm.callback');

// phonepe
Route::controller(PhonepeController::class)->group(function () {
    Route::any('/phonepe/pay', 'pay')->name('phonepe.pay');
    Route::any('/phonepe/redirecturl', 'phonepe_redirecturl')->name('phonepe.redirecturl');
    Route::any('/phonepe/callbackUrl', 'phonepe_callbackUrl')->name('phonepe.callbackUrl');
});

Route::get('/customer-profile/admin', [HomeController::class, 'profile_edit'])->name('profile.edit');
Route::get('/check_for_package_invalid', [PackageController::class, 'check_for_package_invalid'])->name('member.check_for_package_invalid');

Route::get('/match_profiles', [ProfileMatchController::class, 'match_profiles'])->name('match_profiles');
Route::get('/migrate/profiles/', [ProfileMatchController::class, 'migrate_profiles']);

Route::get('/match_profiles', [HoroscopeProfileMatchController::class, 'match_profiles'])->name('horoscope_match_profiles');
Route::get('/migrate/profiles/', [HoroscopeProfileMatchController::class, 'migrate_profiles']);


require __DIR__.'/auth.php';
require __DIR__.'/admin.php';
require __DIR__.'/otp.php';
require __DIR__.'/referral.php';
\Illuminate\Support\Facades\Route::middleware(['auth','member','verified'])->post('/member/profile-boost', function (\Illuminate\Http\Request $request) {
    app(\App\Services\ClientScope\ProfileBoostService::class)->activate($request->user());
    return back()->with('success', 'Your profile boost is active for 24 hours.');
})->middleware('throttle:3,1')->name('member.profile_boost.activate');
require __DIR__.'/hamqadam_step3.php';
require __DIR__.'/member_reference.php';
// Support routes are deployed separately on some older FTP mirrors. Do not
// take down the entire application when that optional file is temporarily absent.
$supportRoutesFile = __DIR__.'/support_tickets.php';
if (is_file($supportRoutesFile)) {
    require $supportRoutesFile;
}



// API Documentation Preview
Route::get('/api-docs', function () {
    $path = base_path('API_DOCUMENTATION.md');
    if (!file_exists($path)) {
        abort(404, 'API documentation file not found.');
    }
    $content = file_get_contents($path);
    return view('api_docs', [
        'content' => Illuminate\Support\Str::markdown($content),
        'app_url' => config('app.url'),
    ]);
})->name('api.docs');

Route::post('/our-team/consultation', [\App\Http\Controllers\HamqadamEditorialController::class,'consultation'])->middleware('throttle:3,1')->name('editorial.team.consult');

// Public legal and Help Center routes must be registered before the generic /{slug} route.
Route::get('/refund-policy', [\App\Http\Controllers\LegalPageController::class, 'refund'])->name('legal.refund');
Route::get('/help-center', [\App\Http\Controllers\HelpCenterContentController::class, 'index'])->name('help_center.index');
Route::get('/help-center/{slug}', [\App\Http\Controllers\HelpCenterContentController::class, 'article'])
    ->where('slug','[a-z0-9-]{1,100}')->name('help_center.article');

// Sitemap reflects the published refund policy and existing public legal pages.
Route::get('/sitemap.xml', [\App\Http\Controllers\LegalSitemapController::class, 'index'])->name('legal.sitemap');

// Curated CMS-managed editorial pages (before the catch-all slug route)
Route::get('/about-us', [\App\Http\Controllers\HamqadamEditorialController::class,'show'])->defaults('page','about')->name('editorial.about');
Route::get('/our-team', [\App\Http\Controllers\HamqadamEditorialController::class,'show'])->defaults('page','team')->name('editorial.team');
Route::get('/privacy-policy', [\App\Http\Controllers\HamqadamEditorialController::class,'show'])->defaults('page','privacy')->name('editorial.privacy');
Route::get('/terms-conditions', [\App\Http\Controllers\HamqadamEditorialController::class,'show'])->defaults('page','terms')->name('editorial.terms');

// Payment-gateway (Safepay) checklist pages: contact, complaints, delivery & cancellation
Route::get('/contact-us', [\App\Http\Controllers\LegalPageController::class, 'contact'])->name('legal.contact');
Route::get('/complaints-policy', [\App\Http\Controllers\LegalPageController::class, 'complaints'])->name('legal.complaints');
Route::get('/delivery-cancellation-policy', [\App\Http\Controllers\LegalPageController::class, 'delivery'])->name('legal.delivery');

// Smart referral link: phones go to the app stores, desktops to web sign-up.
Route::get('/invite/{code}', \App\Http\Controllers\ReferralInviteController::class)->where('code', '[A-Za-z0-9_-]+')->name('referral.invite');

//Custom page
Route::get('/{slug}', [PageController::class, 'show_custom_page'])->name('custom-pages.show_custom_page');
