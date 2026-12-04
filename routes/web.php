<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\FreelancerDashboardController;
use App\Http\Controllers\FreelancerUpgradeController;
use App\Http\Controllers\FreelancerProfilePreviewController;
use App\Http\Controllers\FreelancerPublicProfileController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// HALAMAN UTAMA
Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
})->name('home');

// LOGIN & REGISTRASI
Route::middleware('guest')->group(function () {

    Route::get('/login', [
        AuthController::class,
        'showLogin',
    ])->name('login');

    Route::post('/login', [
        AuthController::class,
        'login',
    ])->middleware('throttle:6,1')
      ->name('login.store');

    Route::get('/register', [
        AuthController::class,
        'showRegister',
    ])->name('register');

    Route::post('/register', [
        AuthController::class,
        'register',
    ])->middleware('throttle:6,1')
      ->name('register.store');

});

// SEMUA PENGGUNA LOGIN
Route::middleware('auth')->group(function () {

    Route::post('/logout', [
        AuthController::class,
        'logout',
    ])->name('logout');

    // MENU UTAMA
    Route::get('/dashboard', [
        PageController::class,
        'dashboard',
    ])->name('dashboard');

    Route::get('/jelajah', [
        PageController::class,
        'explore',
    ])->name('explore');

    Route::get('/pesanan-saya', [
        PageController::class,
        'orders',
    ])->name('orders');

    Route::get('/chat', [

        PageController::class,
        'chat',
    ])->name('chat');

    Route::get('/notifikasi', [
        PageController::class,
        'notifications',
    ])->name('notifications');

    Route::get('/akun', [
        PageController::class,
        'account',
    ])->name('account');

    // AREA FREELANCER
    Route::prefix('freelancer')
        ->name('freelancer.')
        ->group(function () {

            // UPGRADE WIZARD
            Route::get('/upgrade', [
                FreelancerUpgradeController::class,
                'show',
            ])->name('upgrade');

            Route::post('/upgrade/step', [
                FreelancerUpgradeController::class,
                'saveStep',
            ])->name('upgrade.step');

            Route::post('/upgrade/tags', [
                FreelancerUpgradeController::class,
                'storeCustomTag',
            ])->middleware('throttle:20,1')
              ->name('upgrade.tags.store');

            Route::post('/upgrade/confirm', [
                FreelancerUpgradeController::class,
                'confirm',
            ])->middleware('throttle:5,1')
              ->name('upgrade.confirm');
            Route::get('/upgrade/success', [
                FreelancerUpgradeController::class,
                'success',
            ])->name('upgrade.success');

            // =================================
            // DASHBOARD FREELANCER
            // =================================

            Route::get('/preview-profil', [
                FreelancerProfilePreviewController::class,
                'show',
            ])->name('profile.preview');

            Route::get('/dashboard-profil', [
                FreelancerDashboardController::class,
                'index',
            ])->name('dashboard');

            // TAB 1: PROFIL DASAR
            Route::put('/dashboard-profil/profil-dasar', [
                FreelancerDashboardController::class,
                'updateProfile',
            ])->name('dashboard.profile.update');

            // TAB 2: KATEGORI & TAG
            Route::put('/dashboard-profil/kategori-tag', [
                FreelancerDashboardController::class,
                'updateCategories',
            ])->name('dashboard.categories.update');

            Route::post('/dashboard-profil/tags', [
                FreelancerDashboardController::class,
                'storeCustomTag',
            ])->middleware('throttle:20,1')
              ->name('dashboard.tags.store');

            // TAB 3: PORTOFOLIO
            Route::post('/dashboard-profil/portofolio', [
                FreelancerDashboardController::class,
                'storePortfolio',
            ])->name('dashboard.portfolio.store');

            Route::delete('/dashboard-profil/portofolio/{item}', [
                FreelancerDashboardController::class,
                'destroyPortfolio',
            ])->name('dashboard.portfolio.destroy');

            // TAB 4: PRICING
            Route::post('/dashboard-profil/pricing', [
                FreelancerDashboardController::class,
                'storePricing',
            ])->name('dashboard.pricing.store');

            Route::delete('/dashboard-profil/pricing/{package}', [
                FreelancerDashboardController::class,
                'destroyPricing',
            ])->name('dashboard.pricing.destroy');

            // TAB 5: KOMISI & STATUS
            Route::put('/dashboard-profil/komisi-status', [
                FreelancerDashboardController::class,
                'updateCommissionSettings',
            ])->name('dashboard.commission.update');

            // TAB 6: PRIVASI & TAMPILAN
            Route::put('/dashboard-profil/privasi', [
                FreelancerDashboardController::class,
                'updateVisibilitySettings',
            ])->name('dashboard.visibility.update');

            // MENU FREELANCER LAIN
            Route::get('/komisi-masuk', [
                PageController::class,
                'incomingCommissions',
            ])->name('commissions');

            Route::get('/pendapatan', [
                PageController::class,
                'earnings',
            ])->name('earnings');

            Route::get(
                '/dashboard-profil/portofolio/{item}/status',
                [FreelancerDashboardController::class, 'portfolioStatus']
            )->name('dashboard.portfolio.status');

        });

});

// PROFIL FREELANCER PUBLIK
Route::get('/freelancer/{handle}', [
    FreelancerPublicProfileController::class,
    'show',
])
->where(
    'handle',
    '(?!dashboard-profil$|preview-profil$|upgrade$|komisi-masuk$|pendapatan$)[A-Za-z0-9_]+'
)
->name('freelancer.public-profile');