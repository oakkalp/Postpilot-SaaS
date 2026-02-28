<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    $settings = \App\Models\Setting::whereIn('key', ['site_name', 'site_logo'])->pluck('value', 'key');

    $plans = \App\Models\Subscription::where('is_active', true)
        ->orderBy('sort_order')
        ->orderBy('price')
        ->get();

    return view('welcome', [
        'siteName' => $settings['site_name'] ?? config('app.name', 'PostPilot'),
        'siteLogo' => $settings['site_logo'] ?? null,
        'plans'    => $plans,
    ]);
});

Auth::routes();

// Server time endpoint (AJAX)
Route::get('/server-time', [App\Http\Controllers\ServerTimeController::class, 'now'])->name('server.time');

// Social Auth — Google
Route::get('auth/google', [App\Http\Controllers\Auth\SocialAuthController::class, 'redirectGoogle'])->name('auth.google');
Route::get('auth/google/callback', [App\Http\Controllers\Auth\SocialAuthController::class, 'callbackGoogle'])->name('auth.google.callback');

// Social Auth — Apple (Apple POST ile callback gönderir)
Route::get('auth/apple', [App\Http\Controllers\Auth\SocialAuthController::class, 'redirectApple'])->name('auth.apple');
Route::match(['get', 'post'], 'auth/apple/callback', [App\Http\Controllers\Auth\SocialAuthController::class, 'callbackApple'])->name('auth.apple.callback');

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('posts/advanced', [App\Http\Controllers\PostController::class, 'createAdvanced'])->name('posts.create_advanced');
Route::post('posts/advanced', [App\Http\Controllers\PostController::class, 'storeAdvanced'])->name('posts.store_advanced');

Route::get('posts/bulk', [App\Http\Controllers\PostController::class, 'bulkCreate'])->name('posts.bulk_create');
Route::post('posts/bulk', [App\Http\Controllers\PostController::class, 'bulkStore'])->name('posts.bulk_store');

// Carousel (çoklu görsel tek post)
Route::get('posts/carousel', [App\Http\Controllers\PostController::class, 'carouselCreate'])->name('posts.carousel_create');
Route::post('posts/carousel', [App\Http\Controllers\PostController::class, 'carouselStore'])->name('posts.carousel_store');

// Video / Reels oluşturma
Route::get('posts/video', [App\Http\Controllers\PostController::class, 'videoCreate'])->name('posts.video_create');
Route::post('posts/video', [App\Http\Controllers\PostController::class, 'videoStore'])->name('posts.video_store');
Route::get('posts/{post}/video-status', [App\Http\Controllers\PostController::class, 'videoStatus'])->name('posts.video_status');
Route::get('posts/{post}/video-task-status', [App\Http\Controllers\PostController::class, 'videoTaskStatus'])->name('posts.video_task_status');

// AI İçerik İyileştirme (Grok / kendi API ile caption, hashtag, prompt enhance)
Route::post('posts/enhance-content', [App\Http\Controllers\ContentEnhancementController::class, 'enhance'])->name('posts.enhance');
Route::get('posts/enhance-status', [App\Http\Controllers\ContentEnhancementController::class, 'status'])->name('posts.enhance.status');

Route::get('posts/preview', [App\Http\Controllers\PostController::class, 'preview'])->name('posts.preview');
Route::put('posts/{post}/publish', [App\Http\Controllers\PostController::class, 'publishToInstagram'])->name('posts.publish');
Route::patch('posts/{post}/update-preview', [App\Http\Controllers\PostController::class, 'updatePreview'])->name('posts.update_preview');
Route::get('posts/{post}/task-status', [App\Http\Controllers\PostController::class, 'taskStatus'])->name('posts.task_status');
Route::get('posts/{post}/json', [App\Http\Controllers\PostController::class, 'api'])->name('posts.api');
Route::resource('posts', App\Http\Controllers\PostController::class);

Route::middleware('auth')->group(function () {
    Route::get('/settings', [App\Http\Controllers\UserSettingController::class, 'index'])->name('user.settings');
    Route::put('/settings', [App\Http\Controllers\UserSettingController::class, 'update'])->name('user.settings.update');
    Route::post('/settings/instagram/manual', [App\Http\Controllers\UserSettingController::class, 'updateInstagramManual'])->name('user.settings.instagram.manual');

    // Kullanıcı kendi AI API anahtarları (POST alternatifleri IIS'te PATCH/DELETE iletilmediği için)
    Route::post('/settings/ai-keys', [App\Http\Controllers\UserSettingController::class, 'storeAiKey'])->name('user.ai_keys.store');
    Route::patch('/settings/ai-keys/{key}/toggle', [App\Http\Controllers\UserSettingController::class, 'toggleAiKey'])->name('user.ai_keys.toggle');
    Route::post('/settings/ai-keys/{key}/toggle', [App\Http\Controllers\UserSettingController::class, 'toggleAiKey'])->name('user.ai_keys.toggle.post');
    Route::delete('/settings/ai-keys/{key}', [App\Http\Controllers\UserSettingController::class, 'deleteAiKey'])->name('user.ai_keys.delete');
    Route::post('/settings/ai-keys/{key}/delete', [App\Http\Controllers\UserSettingController::class, 'deleteAiKey'])->name('user.ai_keys.delete.post');
    Route::post('/settings/daily-content', [App\Http\Controllers\UserSettingController::class, 'updateDailyContent'])->name('user.settings.daily_content');
    Route::post('/settings/daily-content/run-now', [App\Http\Controllers\UserSettingController::class, 'runDailyContentNow'])->name('user.settings.daily_content.run_now');
});

// Billing / Stripe
Route::post('billing/webhook', [App\Http\Controllers\BillingController::class, 'webhook'])->name('billing.webhook');
Route::middleware('auth')->group(function () {
    Route::get('billing', [App\Http\Controllers\BillingController::class, 'plans'])->name('billing.plans');
    Route::post('billing/{plan}/checkout', [App\Http\Controllers\BillingController::class, 'checkout'])->name('billing.checkout');
    Route::get('billing/success', [App\Http\Controllers\BillingController::class, 'success'])->name('billing.success');
    Route::get('billing/cancel', [App\Http\Controllers\BillingController::class, 'cancel'])->name('billing.cancel');
});

// Analytics
Route::middleware('auth')->group(function () {
    Route::get('analytics', [App\Http\Controllers\AnalyticsController::class, 'index'])->name('analytics.index');
    Route::get('analytics/refresh', [App\Http\Controllers\AnalyticsController::class, 'index'])->name('analytics.refresh');
    Route::post('analytics/{post}/refresh', [App\Http\Controllers\AnalyticsController::class, 'refreshPost'])->name('analytics.refresh_post');
});

// 2FA
Route::get('two-factor/challenge', [App\Http\Controllers\TwoFactorController::class, 'challenge'])->name('two-factor.challenge')->middleware('guest');
Route::post('two-factor/verify', [App\Http\Controllers\TwoFactorController::class, 'verify'])->name('two-factor.verify')->middleware('guest');
Route::middleware('auth')->group(function () {
    Route::get('two-factor/setup', [App\Http\Controllers\TwoFactorController::class, 'setup'])->name('two-factor.setup');
    Route::post('two-factor/enable', [App\Http\Controllers\TwoFactorController::class, 'enable'])->name('two-factor.enable');
    Route::post('two-factor/disable', [App\Http\Controllers\TwoFactorController::class, 'disable'])->name('two-factor.disable');
    Route::post('two-factor/regenerate-codes', [App\Http\Controllers\TwoFactorController::class, 'regenerateCodes'])->name('two-factor.regenerate');
});

// Onboarding
Route::middleware('auth')->group(function () {
    Route::get('onboarding', [App\Http\Controllers\OnboardingController::class, 'index'])->name('onboarding.index');
    Route::post('onboarding/biz-info', [App\Http\Controllers\OnboardingController::class, 'saveBizInfo'])->name('onboarding.save_biz');
    Route::post('onboarding/complete', [App\Http\Controllers\OnboardingController::class, 'complete'])->name('onboarding.complete');
});

// Debug endpoints (token protected)
Route::get('/debug/scheduled-list', [App\Http\Controllers\DebugController::class, 'scheduledList'])->name('debug.scheduled_list');
Route::get('/debug/post/{id}', [App\Http\Controllers\DebugController::class, 'postDetail'])->name('debug.post_detail');

// İyzico Callback (auth gerekmez — İyzico'dan POST gelir)
Route::post('billing/iyzico/callback', [App\Http\Controllers\BillingController::class, 'iyzicoCallback'])->name('billing.iyzico.callback');
Route::post('billing/{plan}/iyzico-checkout', [App\Http\Controllers\BillingController::class, 'iyzicoCheckout'])->name('billing.iyzico.checkout')->middleware('auth');

// Faturalar
Route::middleware('auth')->group(function () {
    Route::get('invoices/{payment}', [App\Http\Controllers\InvoiceController::class, 'show'])->name('invoice.show');
    Route::get('invoices/{payment}/download', [App\Http\Controllers\InvoiceController::class, 'download'])->name('invoice.download');
});

// Bildirimler
Route::middleware('auth')->group(function () {
    Route::post('notifications/read-all', [App\Http\Controllers\NotificationController::class, 'markAllRead'])->name('notifications.read_all');
    Route::get('notifications/{id}/mark-read', [App\Http\Controllers\NotificationController::class, 'markRead'])->name('notifications.mark_read');
});

// Karşılama DM Otomasyonu
Route::middleware('auth')->group(function () {
    Route::get('welcome-dm', [App\Http\Controllers\WelcomeDmController::class, 'index'])->name('welcome-dm.index');
    Route::post('welcome-dm/save', [App\Http\Controllers\WelcomeDmController::class, 'save'])->name('welcome-dm.save');
    Route::post('welcome-dm/toggle', [App\Http\Controllers\WelcomeDmController::class, 'toggle'])->name('welcome-dm.toggle');
    Route::post('welcome-dm/preview', [App\Http\Controllers\WelcomeDmController::class, 'preview'])->name('welcome-dm.preview');
    Route::post('welcome-dm/clear-logs', [App\Http\Controllers\WelcomeDmController::class, 'clearLogs'])->name('welcome-dm.clear-logs');
});

// Takvim
Route::middleware('auth')->group(function () {
    Route::get('calendar', [App\Http\Controllers\CalendarController::class, 'index'])->name('calendar.index');
    Route::get('calendar/events', [App\Http\Controllers\CalendarController::class, 'events'])->name('calendar.events');
    Route::patch('calendar/{post}/reschedule', [App\Http\Controllers\CalendarController::class, 'reschedule'])->name('calendar.reschedule');
});

// Special Days (auth required)
Route::middleware('auth')->group(function () {
    Route::get('special-days', [App\Http\Controllers\SpecialDayController::class, 'index'])->name('special-days.index');
    Route::post('special-days/save', [App\Http\Controllers\SpecialDayController::class, 'update'])->name('special-days.update');
    Route::post('special-days/location', [App\Http\Controllers\SpecialDayController::class, 'updateLocation'])->name('special-days.location');
    Route::get('special-days/test', [App\Http\Controllers\SpecialDayController::class, 'testPublish'])->name('special-days.test');
    Route::post('special-days/run-test', [App\Http\Controllers\SpecialDayController::class, 'runTestPublish'])->name('special-days.run_test');
    Route::post('special-days/bulk-toggle', [App\Http\Controllers\SpecialDayController::class, 'bulkToggle'])->name('special-days.bulk_toggle');
    Route::post('special-days/toggle-day', [App\Http\Controllers\SpecialDayController::class, 'toggleDay'])->name('special-days.toggle_day');
    Route::get('special-days/{day}/preview-prompt', [App\Http\Controllers\SpecialDayController::class, 'previewPrompt'])->name('special-days.preview_prompt');
});

Route::middleware('auth')->group(function () {
    Route::get('instagram/connect',        [App\Http\Controllers\InstagramController::class, 'connect'])->name('instagram.connect');
    Route::get('instagram/callback',       [App\Http\Controllers\InstagramController::class, 'callback'])->name('instagram.callback');
    Route::post('instagram/private-login', [App\Http\Controllers\InstagramController::class, 'privateLogin'])->name('instagram.private_login');
    Route::post('instagram/disconnect',    [App\Http\Controllers\InstagramController::class, 'disconnect'])->name('instagram.disconnect');
    Route::get('instagram/check-session',  [App\Http\Controllers\InstagramController::class, 'checkSession'])->name('instagram.check_session');
});



// Admin Routes
Route::group(['middleware' => ['auth', 'role:admin,super_admin'], 'prefix' => 'admin'], function () {
    Route::get('/dashboard', [App\Http\Controllers\AdminController::class, 'index'])->name('admin.dashboard');
    
    // Admin scheduled list (HTML)
    Route::get('/scheduled-list', [App\Http\Controllers\DebugController::class, 'scheduledListHtml'])->name('admin.scheduled_list');
    Route::get('/run-migrate', [App\Http\Controllers\DebugController::class, 'runMigration'])->name('admin.run_migrate');
    # Admin ajax update for post
    Route::post('/post/{id}/update', [App\Http\Controllers\DebugController::class, 'updatePostAdmin'])->name('admin.post.update');

    // User Management (Resource with custom names to match existing links)
    Route::resource('users', App\Http\Controllers\Admin\UserController::class)->names([
        'index' => 'admin.users.index',
        'create' => 'admin.users.create',
        'store' => 'admin.users.store',
        'show' => 'admin.users.show',
        'edit' => 'admin.users.edit',
        'update' => 'admin.users.update',
        'destroy' => 'admin.users.destroy',
    ]);

    Route::get('/settings', [App\Http\Controllers\AdminController::class, 'settings'])->name('admin.settings');
    
    // API Key Management routes
    Route::post('/settings/keys', [App\Http\Controllers\AdminController::class, 'storeApiKey'])->name('admin.keys.store');
    Route::patch('/settings/keys/{key}/toggle', [App\Http\Controllers\AdminController::class, 'toggleApiKey'])->name('admin.keys.toggle');
    Route::delete('/settings/keys/{key}', [App\Http\Controllers\AdminController::class, 'deleteApiKey'])->name('admin.keys.delete');
    
    // AI Provider Management
    Route::patch('/settings/providers/{provider}/toggle', [App\Http\Controllers\AdminController::class, 'toggleProvider'])->name('admin.providers.toggle');
    Route::put('/settings/providers/{provider}', [App\Http\Controllers\AdminController::class, 'updateProvider'])->name('admin.providers.update');
    Route::post('/settings/providers/restore-defaults', [App\Http\Controllers\AdminController::class, 'restoreDefaults'])->name('admin.providers.restore');
    Route::post('/settings/providers/update-order', [App\Http\Controllers\AdminController::class, 'updateOrder'])->name('admin.providers.update_order');
    
    // Temporary fix for duplicates


    // System Settings (App Name, etc)
    Route::get('/system-settings', [App\Http\Controllers\AdminSettingController::class, 'index'])->name('admin.system_settings.index');
    Route::put('/system-settings', [App\Http\Controllers\AdminSettingController::class, 'update'])->name('admin.system_settings.update');
    Route::post('/system-settings/logo', [App\Http\Controllers\AdminSettingController::class, 'uploadLogo'])->name('admin.system_settings.logo.upload');
    Route::delete('/system-settings/logo', [App\Http\Controllers\AdminSettingController::class, 'deleteLogo'])->name('admin.system_settings.logo.delete');

    Route::get('/logs', [App\Http\Controllers\Admin\LogController::class, 'index'])->name('admin.logs.index');
    Route::resource('subscriptions', App\Http\Controllers\SubscriptionController::class)->names([
        'index' => 'admin.subscriptions.index',
        'create' => 'admin.subscriptions.create',
        'store' => 'admin.subscriptions.store',
        'show' => 'admin.subscriptions.show',
        'edit' => 'admin.subscriptions.edit',
        'update' => 'admin.subscriptions.update',
        'destroy' => 'admin.subscriptions.destroy',
    ]);
});

// Super Admin Routes
Route::group(['middleware' => ['auth', 'role:super_admin'], 'prefix' => 'super-admin'], function () {
    Route::get('/dashboard', function () {
        return 'Super Admin Dashboard';
    })->name('super_admin.dashboard');
});
