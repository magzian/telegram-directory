<?php

use App\Http\Controllers\Admin\CampaignPlacementController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ChannelImportController;
use App\Http\Controllers\Admin\ChannelInviteLinkController;
use App\Http\Controllers\Admin\ChannelMetricCollectionController;
use App\Http\Controllers\Admin\ChannelMetricSnapshotController;
use App\Http\Controllers\Admin\ChannelRegisterController;
use App\Http\Controllers\Admin\CountryPageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FeaturedPlacementController;
use App\Http\Controllers\Admin\ModerationQueueController;
use App\Http\Controllers\Admin\OperationsDashboardController;
use App\Http\Controllers\Admin\PartnerListingReviewController;
use App\Http\Controllers\Admin\PartnerSubmissionController;
use App\Http\Controllers\Admin\TelegramChannelPostController;
use App\Http\Controllers\Admin\TelegramIntegrationReadinessController;
use App\Http\Controllers\Admin\TelegramPostCampaignController;
use App\Http\Controllers\Admin\TelegramPostTemplateController;
use App\Http\Controllers\Admin\UserAccessController;
use App\Http\Controllers\AdultAcknowledgementController;
use App\Http\Controllers\AnalyticsConsentController;
use App\Http\Controllers\Auth\GoogleAuthenticatedSessionController;
use App\Http\Controllers\CampaignPlacementRedirectController;
use App\Http\Controllers\ChannelJoinController;
use App\Http\Controllers\ChannelReportController;
use App\Http\Controllers\DirectoryAnalyticsController;
use App\Http\Controllers\DirectoryController;
use App\Http\Controllers\LegalPolicyController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DirectoryController::class, 'home'])->name('home');
Route::post('/age-confirmation', [AdultAcknowledgementController::class, 'store'])->middleware('throttle:10,1')->name('age-confirmation.store');
Route::post('/analytics-consent', [AnalyticsConsentController::class, 'store'])->middleware('throttle:10,1')->name('analytics-consent.store');
Route::post('/directory-events', [DirectoryAnalyticsController::class, 'store'])->middleware('throttle:120,1')->name('directory.analytics.store');
Route::get('/go/{campaignPlacement}', CampaignPlacementRedirectController::class)->middleware('throttle:60,1')->name('campaign-placements.redirect');
Route::get('/privacy', [LegalPolicyController::class, 'privacy'])->name('privacy');
Route::get('/terms', [LegalPolicyController::class, 'terms'])->name('terms');
Route::get('/reporting-policy', [LegalPolicyController::class, 'reporting'])->name('reporting-policy');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('/channel/{channel:slug}', [DirectoryController::class, 'channel'])->name('channels.show');
Route::get('/channel/{channel:slug}/join', ChannelJoinController::class)->middleware('throttle:60,1')->name('channels.join');
Route::get('/channel/{channel:slug}/join/{inviteLink:code}', ChannelJoinController::class)->scopeBindings()->middleware('throttle:60,1')->name('channels.join.invite');
Route::post('/channel/{channel:slug}/reports', [ChannelReportController::class, 'store'])->middleware('throttle:10,1')->name('channels.reports.store');

Route::get('/dashboard', DashboardController::class)->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/auth/google', [GoogleAuthenticatedSessionController::class, 'redirect'])->name('google.redirect');
    Route::get('/auth/google/callback', [GoogleAuthenticatedSessionController::class, 'callback'])->name('google.callback');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'directory-role:socials,admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('channels/import', [ChannelImportController::class, 'create'])->name('channels.import.create');
    Route::post('channels/import', [ChannelImportController::class, 'store'])->name('channels.import.store');
    Route::get('channels/import/template', [ChannelImportController::class, 'template'])->name('channels.import.template');
    Route::resource('channels', ChannelRegisterController::class)->except('show', 'destroy');
    Route::post('channels/{channel}/telegram-readiness', [TelegramIntegrationReadinessController::class, 'store'])->name('channels.telegram-readiness.store');
    Route::post('channels/{channel}/snapshots', [ChannelMetricSnapshotController::class, 'store'])->name('channels.snapshots.store');
    Route::post('channels/{channel}/collect-metrics', [ChannelMetricCollectionController::class, 'store'])->name('channels.collect-metrics.store');
    Route::get('channels/{channel}/invite-links', [ChannelInviteLinkController::class, 'index'])->name('channels.invite-links.index');
    Route::post('channels/{channel}/invite-links', [ChannelInviteLinkController::class, 'store'])->name('channels.invite-links.store');
    Route::patch('channels/{channel}/invite-links/{inviteLink}', [ChannelInviteLinkController::class, 'update'])->scopeBindings()->name('channels.invite-links.update');
    Route::resource('countries', CountryPageController::class)->except('show', 'destroy');
    Route::get('categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::patch('categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::get('campaign-placements', [CampaignPlacementController::class, 'index'])->name('campaign-placements.index');
    Route::post('campaign-placements', [CampaignPlacementController::class, 'store'])->name('campaign-placements.store');
    Route::patch('campaign-placements/{campaignPlacement}', [CampaignPlacementController::class, 'update'])->name('campaign-placements.update');
    Route::get('featured-placements', [FeaturedPlacementController::class, 'index'])->name('featured-placements.index');
    Route::post('featured-placements', [FeaturedPlacementController::class, 'store'])->name('featured-placements.store');
    Route::get('telegram-posts', [TelegramChannelPostController::class, 'index'])->name('telegram-posts.index');
    Route::post('telegram-posts', [TelegramChannelPostController::class, 'store'])->name('telegram-posts.store');
    Route::post('telegram-post-templates', [TelegramPostTemplateController::class, 'store'])->name('telegram-post-templates.store');
    Route::post('telegram-post-campaigns', [TelegramPostCampaignController::class, 'store'])->name('telegram-post-campaigns.store');
});

Route::middleware(['auth', 'directory-role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('users', [UserAccessController::class, 'index'])->name('users.index');
    Route::post('users', [UserAccessController::class, 'store'])->name('users.store');
    Route::patch('users/{user}', [UserAccessController::class, 'update'])->name('users.update');
    Route::patch('telegram-posts/{telegramChannelPost}/approve', [TelegramChannelPostController::class, 'approve'])->name('telegram-posts.approve');
    Route::post('telegram-posts/{telegramChannelPost}/publish', [TelegramChannelPostController::class, 'publish'])->name('telegram-posts.publish');
    Route::patch('telegram-post-templates/{telegramPostTemplate}/approve', [TelegramPostTemplateController::class, 'approve'])->name('telegram-post-templates.approve');
    Route::patch('telegram-post-campaigns/{telegramPostCampaign}/activate', [TelegramPostCampaignController::class, 'activate'])->name('telegram-post-campaigns.activate');
    Route::patch('telegram-post-campaigns/{telegramPostCampaign}/pause', [TelegramPostCampaignController::class, 'pause'])->name('telegram-post-campaigns.pause');
});

Route::middleware(['auth', 'directory-role:moderator,admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('moderation', [ModerationQueueController::class, 'index'])->name('moderation.index');
    Route::patch('moderation/{report}', [ModerationQueueController::class, 'resolve'])->name('moderation.resolve');
    Route::get('partner-reviews', [PartnerListingReviewController::class, 'index'])->name('partner-reviews.index');
    Route::patch('partner-reviews/{channel}', [PartnerListingReviewController::class, 'review'])->name('partner-reviews.review');
});

Route::middleware(['auth', 'directory-role:socials,moderator,admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('partner-submissions', [PartnerSubmissionController::class, 'index'])->name('partner-submissions.index');
    Route::post('partner-submissions', [PartnerSubmissionController::class, 'store'])->name('partner-submissions.store');
    Route::post('partner-agreements', [PartnerSubmissionController::class, 'storeAgreement'])->name('partner-agreements.store');
});

Route::get('/admin/operations', OperationsDashboardController::class)
    ->middleware(['auth', 'directory-role:socials,moderator,admin'])->name('admin.operations.index');

require __DIR__.'/auth.php';

Route::get('/{country:slug}', [DirectoryController::class, 'country'])->name('countries.show');
