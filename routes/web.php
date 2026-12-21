<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CommissionRequestController;
use App\Http\Controllers\FreelancerDashboardController;
use App\Http\Controllers\FreelancerProfileInteractionController;
use App\Http\Controllers\FreelancerProfilePreviewController;
use App\Http\Controllers\FreelancerPublicProfileController;
use App\Http\Controllers\FreelancerUpgradeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SocialFeedController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\WalletController;
use Illuminate\Support\Facades\Route;

// HALAMAN UTAMA
Route::get('/', function () {
    return redirect()->route('dashboard');
})->name('home');

// LOGIN & REGISTRASI
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:6,1')
        ->name('login.store');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:6,1')
        ->name('register.store');
});

// ============================================
// HALAMAN PUBLIK — BOLEH DIAKSES GUEST
// ============================================

// BERANDA SOCIAL FEED
Route::get('/dashboard', [SocialFeedController::class, 'home'])
    ->name('dashboard');

// JELAJAH: KONTEN & KREATOR
Route::get('/jelajah', [SocialFeedController::class, 'explore'])
    ->name('explore');

// DETAIL POSTINGAN PORTOFOLIO
Route::get('/postingan/{item}', [SocialFeedController::class, 'showPost'])
    ->whereNumber('item')
    ->name('portfolio.show');

// Catat share setelah pengguna berhasil membagikan atau menyalin tautan.
Route::post('/portfolio/{item}/share', [SocialFeedController::class, 'recordPostShare'])
    ->whereNumber('item')
    ->middleware('throttle:30,1')
    ->name('portfolio.share.record');

// STORY VIEWER
Route::get('/stories/{story}', [SocialFeedController::class, 'showStory'])
    ->whereNumber('story')
    ->name('stories.show');

// FORM PENGAJUAN KOMISI — LOGIN WAJIB
Route::get('/freelancer/{handle}/hire', [CommissionRequestController::class, 'create'])
    ->where('handle', '[A-Za-z0-9_]+')
    ->middleware('auth')
    ->name('freelancer.hire');

// CHECKOUT PEMBAYARAN DUMMY — DAPAT DIBUKA DARI QR DI PERANGKAT LAIN
Route::get('/pembayaran/demo/{token}', [PaymentController::class, 'checkout'])
    ->where('token', '[A-Za-z0-9]+')
    ->name('payments.checkout');

Route::post('/pembayaran/demo/{token}/bayar', [PaymentController::class, 'completeCheckout'])
    ->where('token', '[A-Za-z0-9]+')
    ->middleware('throttle:10,1')
    ->name('payments.checkout.complete');

// PROFIL FREELANCER PUBLIK
Route::get('/freelancer/{handle}', [FreelancerPublicProfileController::class, 'show'])
    ->where('handle', '(?!dashboard-profil$|preview-profil$|upgrade$|komisi-masuk$|pendapatan$)[A-Za-z0-9_]+')
    ->name('freelancer.public-profile');

require __DIR__.'/creativo-post-actions.php';

// ============================================
// HALAMAN DAN AKSI YANG WAJIB LOGIN
// ============================================

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::post('/freelancer/{handle}/hire', [CommissionRequestController::class, 'store'])
        ->where('handle', '[A-Za-z0-9_]+')
        ->middleware('throttle:5,1')
        ->name('freelancer.hire.store');

    Route::patch('/pesanan-saya/{commissionRequest}/cancel', [CommissionRequestController::class, 'cancel'])
        ->whereNumber('commissionRequest')
        ->name('orders.cancel');

    Route::patch('/pesanan-saya/{commissionRequest}/sample/review', [CommissionRequestController::class, 'reviewSample'])
        ->whereNumber('commissionRequest')
        ->name('orders.sample.review');

    Route::patch('/pesanan-saya/{commissionRequest}/final/accept', [CommissionRequestController::class, 'acceptFinal'])
        ->whereNumber('commissionRequest')
        ->name('orders.final.accept');

    Route::get('/pesanan-saya/{commissionRequest}/submissions/{submission}', [CommissionRequestController::class, 'downloadSubmission'])
        ->whereNumber('commissionRequest')
        ->whereNumber('submission')
        ->name('orders.submissions.download');

    // ----------------------------------------
    // MENU AKUN
    // ----------------------------------------

    Route::get('/pesanan-saya', [CommissionRequestController::class, 'clientIndex'])
        ->name('orders');

    Route::get('/chat', [PageController::class, 'chat'])
        ->name('chat');

    Route::get('/notifikasi', [NotificationController::class, 'index'])
        ->name('notifications');

    Route::post('/notifikasi/baca-semua', [NotificationController::class, 'readAll'])
        ->name('notifications.read-all');

    Route::get('/notifikasi/{id}/buka', [NotificationController::class, 'open'])
        ->whereUuid('id')
        ->name('notifications.open');

    Route::get('/akun', [PageController::class, 'account'])
        ->name('account');

    Route::get('/postingan-tersimpan', [SocialFeedController::class, 'savedPosts'])
        ->name('portfolio.saved');

    // ----------------------------------------
    // SOCIAL FEED — INTERAKSI POSTINGAN
    // ----------------------------------------

    Route::post('/portfolio/{item}/interactions/{type}', [SocialFeedController::class, 'togglePostInteraction'])
        ->whereNumber('item')
        ->where('type', 'like|recommend')
        ->middleware('throttle:60,1')
        ->name('portfolio.interaction');

    Route::post('/portfolio/{item}/save', [SocialFeedController::class, 'togglePostSave'])
        ->whereNumber('item')
        ->middleware('throttle:60,1')
        ->name('portfolio.save.toggle');

    // ----------------------------------------
    // STORIES
    // ----------------------------------------

    Route::get('/stories/create', [SocialFeedController::class, 'createStory'])
        ->name('stories.create');

    Route::post('/stories', [SocialFeedController::class, 'storeStory'])
        ->middleware('throttle:10,1')
        ->name('stories.store');

    Route::delete('/stories/{story}', [SocialFeedController::class, 'destroyStory'])
        ->whereNumber('story')
        ->name('stories.destroy');

    // ----------------------------------------
    // CHAT BACKEND DAN ENTRY POINT PROFIL
    // ----------------------------------------

    Route::prefix('chat')
        ->name('chat.')
        ->group(function () {

            Route::get('/conversations', [ChatController::class, 'conversations'])
                ->name('conversations');

            Route::get('/start/freelancer/{freelancer}', [ChatController::class, 'openFreelancer'])
                ->whereNumber('freelancer')
                ->name('open-freelancer');

            Route::post('/start', [ChatController::class, 'start'])
                ->middleware('throttle:10,1')
                ->name('start');

            Route::get('/conversations/{conversation}/messages', [ChatController::class, 'messages'])
                ->whereNumber('conversation')
                ->name('messages');

            Route::post('/conversations/{conversation}/messages', [ChatController::class, 'send'])
                ->whereNumber('conversation')
                ->middleware('throttle:30,1')
                ->name('messages.send');

            Route::post('/users/{targetUser}/block', [ChatController::class, 'block'])
                ->whereNumber('targetUser')
                ->middleware('throttle:20,1')
                ->name('users.block');

            Route::delete('/users/{targetUser}/block', [ChatController::class, 'unblock'])
                ->whereNumber('targetUser')
                ->name('users.unblock');

            Route::post('/conversations/{conversation}/report', [ChatController::class, 'report'])
                ->whereNumber('conversation')
                ->middleware('throttle:5,1')
                ->name('conversations.report');

            // EDIT PESAN INDIVIDUAL
            Route::patch('/conversations/{conversation}/messages/{message}', [ChatController::class, 'updateMessage'])
                ->whereNumber('conversation')
                ->whereNumber('message')
                ->middleware('throttle:30,1')
                ->name('messages.update');

            // HAPUS PESAN INDIVIDUAL
            Route::delete('/conversations/{conversation}/messages/{message}', [ChatController::class, 'destroyMessage'])
                ->whereNumber('conversation')
                ->whereNumber('message')
                ->middleware('throttle:30,1')
                ->name('messages.destroy');

            // SEMBUNYIKAN PESAN UNTUK DIRI SENDIRI
            Route::delete('/conversations/{conversation}/messages/{message}/hide', [ChatController::class, 'hideMessage'])
                ->whereNumber('conversation')
                ->whereNumber('message')
                ->name('messages.hide');

            // LAPORKAN PESAN INDIVIDUAL
            Route::post('/conversations/{conversation}/messages/{message}/report', [ChatController::class, 'reportMessage'])
                ->whereNumber('conversation')
                ->whereNumber('message')
                ->middleware('throttle:5,1')
                ->name('messages.report');

            // PREVIEW / DOWNLOAD ATTACHMENT
            Route::get('/conversations/{conversation}/messages/{message}/attachment', [ChatController::class, 'attachment'])
                ->whereNumber('conversation')
                ->whereNumber('message')
                ->name('messages.attachment');

            // HAPUS SELURUH PERCAKAPAN DARI DAFTAR SENDIRI
            Route::delete('/conversations/{conversation}', [ChatController::class, 'destroy'])
                ->whereNumber('conversation')
                ->name('conversations.destroy');
        });

    // ----------------------------------------
    // INTERAKSI PROFIL FREELANCER
    // ----------------------------------------

    Route::post('/freelancer/{handle}/follow', [FreelancerProfileInteractionController::class, 'toggleFollow'])
        ->where('handle', '[A-Za-z0-9_]+')
        ->middleware('throttle:30,1')
        ->name('freelancer.public-profile.follow');

    Route::post('/freelancer/{handle}/recommend', [FreelancerProfileInteractionController::class, 'toggleRecommend'])
        ->where('handle', '[A-Za-z0-9_]+')
        ->middleware('throttle:30,1')
        ->name('freelancer.public-profile.recommend');

    // ----------------------------------------
    // DUMMY PAYMENT
    // ----------------------------------------
    
    Route::get('/pembayaran/{commissionRequest}', [PaymentController::class, 'show'])
        ->whereNumber('commissionRequest')
        ->name('payments.show');

    Route::post('/pembayaran/{commissionRequest}/metode', [PaymentController::class, 'selectMethod'])
        ->whereNumber('commissionRequest')
        ->middleware('throttle:10,1')
        ->name('payments.method');

    Route::post('/pembayaran/{commissionRequest}/bayar', [PaymentController::class, 'complete'])
        ->whereNumber('commissionRequest')
        ->middleware('throttle:10,1')
        ->name('payments.complete');

    // ----------------------------------------
    // AREA FREELANCER
    // ----------------------------------------

    Route::prefix('freelancer')
        ->name('freelancer.')
        ->group(function () {

            // PREVIEW PROFIL
            Route::get('/preview-profil', [FreelancerProfilePreviewController::class, 'show'])
                ->name('profile.preview');

            // UPGRADE WIZARD
            Route::get('/upgrade', [FreelancerUpgradeController::class, 'show'])
                ->name('upgrade');

            Route::post('/upgrade/step', [FreelancerUpgradeController::class, 'saveStep'])
                ->name('upgrade.step');

            Route::post('/upgrade/tags', [FreelancerUpgradeController::class, 'storeCustomTag'])
                ->middleware('throttle:20,1')
                ->name('upgrade.tags.store');

            Route::post('/upgrade/confirm', [FreelancerUpgradeController::class, 'confirm'])
                ->middleware('throttle:5,1')
                ->name('upgrade.confirm');

            Route::get('/upgrade/success', [FreelancerUpgradeController::class, 'success'])
                ->name('upgrade.success');

            // DASHBOARD FREELANCER
            Route::get('/dashboard-profil', [FreelancerDashboardController::class, 'index'])
                ->name('dashboard');

            // TAB 1: PROFIL DASAR
            Route::put('/dashboard-profil/profil-dasar', [FreelancerDashboardController::class, 'updateProfile'])
                ->name('dashboard.profile.update');

            // TAB 2: KATEGORI & TAG
            Route::put('/dashboard-profil/kategori-tag', [FreelancerDashboardController::class, 'updateCategories'])
                ->name('dashboard.categories.update');

            Route::post('/dashboard-profil/tags', [FreelancerDashboardController::class, 'storeCustomTag'])
                ->middleware('throttle:20,1')
                ->name('dashboard.tags.store');

            // TAB 3: PORTOFOLIO
            Route::post('/dashboard-profil/portofolio', [FreelancerDashboardController::class, 'storePortfolio'])
                ->name('dashboard.portfolio.store');

            Route::get('/dashboard-profil/portofolio/{item}/edit-modal', [FreelancerDashboardController::class, 'editPortfolioModal'])
                ->whereNumber('item')
                ->name('dashboard.portfolio.edit-modal');

            Route::put('/dashboard-profil/portofolio/{item}', [FreelancerDashboardController::class, 'updatePortfolio'])
                ->whereNumber('item')
                ->name('dashboard.portfolio.update');

            Route::delete('/dashboard-profil/portofolio/{item}', [FreelancerDashboardController::class, 'destroyPortfolio'])
                ->name('dashboard.portfolio.destroy');

            Route::get('/dashboard-profil/portofolio/{item}/status', [FreelancerDashboardController::class, 'portfolioStatus'])
                ->name('dashboard.portfolio.status');

            // TAB 4: PRICING
            Route::post('/dashboard-profil/pricing', [FreelancerDashboardController::class, 'storePricing'])
                ->name('dashboard.pricing.store');

            Route::delete('/dashboard-profil/pricing/{package}', [FreelancerDashboardController::class, 'destroyPricing'])
                ->name('dashboard.pricing.destroy');

            // TAB 5: KOMISI & STATUS
            Route::put('/dashboard-profil/komisi-status', [FreelancerDashboardController::class, 'updateCommissionSettings'])
                ->name('dashboard.commission.update');

            // TAB 6: PRIVASI & TAMPILAN
            Route::put('/dashboard-profil/privasi', [FreelancerDashboardController::class, 'updateVisibilitySettings'])
                ->name('dashboard.visibility.update');

            // MENU FREELANCER LAIN
            Route::get('/komisi-masuk', [CommissionRequestController::class, 'freelancerIndex'])
                ->name('commissions');

            Route::patch('/komisi-masuk/{commissionRequest}/status', [CommissionRequestController::class, 'updateStatus'])
                ->whereNumber('commissionRequest')
                ->name('commissions.status');

            Route::post('/komisi-masuk/{commissionRequest}/sample', [CommissionRequestController::class, 'submitSample'])
                ->whereNumber('commissionRequest')
                ->name('commissions.sample.store');

            Route::post('/komisi-masuk/{commissionRequest}/final', [CommissionRequestController::class, 'submitFinal'])
                ->whereNumber('commissionRequest')
                ->name('commissions.final.store');

            Route::patch('/komisi-masuk/{commissionRequest}/cancellation', [CommissionRequestController::class, 'cancellationDecision'])
                ->whereNumber('commissionRequest')
                ->name('commissions.cancellation.decision');

            Route::post('/komisi-masuk/{commissionRequest}/portfolio', [CommissionRequestController::class, 'releaseAsPortfolio'])
                ->whereNumber('commissionRequest')
                ->name('commissions.portfolio.release');

            // WALLET: saldo, riwayat pendapatan, dan penarikan dummy
            Route::get('/pendapatan', [WalletController::class, 'index'])
                ->name('earnings');

            Route::post('/pendapatan/tarik', [WalletController::class, 'withdraw'])
                ->middleware('throttle:10,1')
                ->name('wallet.withdraw');

            Route::delete('/pendapatan/jalur/{account}', [WalletController::class, 'destroyAccount'])
                ->whereNumber('account')
                ->name('wallet.accounts.destroy');
        });
});
