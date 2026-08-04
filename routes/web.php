<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Business\CustomerController;
use App\Http\Controllers\Business\DashboardController;
use App\Http\Controllers\Business\OnboardingController;
use App\Http\Controllers\Business\QrCodeController;
use App\Http\Controllers\Business\RewardController;
use App\Http\Controllers\Business\SettingsController;
use App\Http\Controllers\Business\UpgradeController;
use App\Http\Controllers\Customer\LoyaltyCardController;
use App\Http\Controllers\Scan\QrScanController;
use Illuminate\Support\Facades\Route;

// ── Landing ───────────────────────────────────────────────────────────────────
Route::get('/', function () {
    if (auth()->check()) {
        $user = auth()->user();
        return match($user->user_type) {
            'super_admin'    => redirect()->route('admin.dashboard'),
            'business_owner' => redirect()->route('business.dashboard'),
            'business_staff' => redirect()->route('business.dashboard'),
            'customer'       => redirect()->route('customer.dashboard'),
            default          => redirect()->route('login'),
        };
    }
    return view('landing');
})->name('home');

// ── Auth ──────────────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',    [LoginController::class, 'showForm'])->name('login');
    Route::post('/login',   [LoginController::class, 'login'])->name('login.post');
    Route::get('/register', [RegisterController::class, 'showForm'])->name('register');
    Route::post('/register',[RegisterController::class, 'register'])->name('register.post');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ── QR Scan (public - no auth required) ───────────────────────────────────────
Route::get('/scan/{code}',              [QrScanController::class, 'scan'])->name('scan');
Route::post('/scan/{code}/identify',    [QrScanController::class, 'identify'])->name('scan.identify');

// ── Customer Portal ───────────────────────────────────────────────────────────
Route::middleware(['auth'])->prefix('my')->name('customer.')->group(function () {
    Route::get('/dashboard',                            [LoyaltyCardController::class, 'dashboard'])->name('dashboard');
    Route::get('/{businessCode}',                       [LoyaltyCardController::class, 'show'])->name('loyalty-card');
    Route::post('/{businessCode}/redeem/{rewardId}',    [LoyaltyCardController::class, 'redeem'])->name('redeem');
});

// ── Business Onboarding ───────────────────────────────────────────────────────
Route::middleware(['auth'])
    ->prefix('onboarding')
    ->name('onboarding.')
    ->group(function () {
        Route::get('/{step}',  [OnboardingController::class, 'show'])->name('step');
        Route::post('/{step}', [OnboardingController::class, 'save'])->name('save');
    });

// ── Business Dashboard (owner) ────────────────────────────────────────────────
Route::middleware(['auth', \App\Http\Middleware\EnsureBusinessOwner::class, \App\Http\Middleware\SetBusinessContext::class])
    ->prefix('dashboard')
    ->name('business.')
    ->group(function () {

        // Dashboard
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Upgrade
        Route::prefix('upgrade')->name('upgrade.')->group(function () {
            Route::get('/',                  [UpgradeController::class, 'index'])->name('index');
            Route::post('/{planId}',         [UpgradeController::class, 'selectPlan'])->name('select-plan');
        });

        // QR Codes
        Route::prefix('qr-codes')->name('qr-codes.')->group(function () {
            Route::get('/',             [QrCodeController::class, 'index'])->name('index');
            Route::post('/',            [QrCodeController::class, 'store'])->name('store');
            Route::delete('/{id}',      [QrCodeController::class, 'destroy'])->name('destroy');
            Route::get('/{id}/download',[QrCodeController::class, 'download'])->name('download');
            Route::get('/{id}/svg',     [QrCodeController::class, 'svg'])->name('svg');
        });

        // Customers
        Route::prefix('customers')->name('customers.')->group(function () {
            Route::get('/',      [CustomerController::class, 'index'])->name('index');
            Route::get('/{id}',  [CustomerController::class, 'show'])->name('show');
            Route::get('/{id}/stats', [CustomerController::class, 'stats'])->name('stats');
        });

        // Rewards
        Route::prefix('rewards')->name('rewards.')->group(function () {
            Route::get('/',                    [RewardController::class, 'index'])->name('index');
            Route::get('/create',              [RewardController::class, 'create'])->name('create');
            Route::post('/',                   [RewardController::class, 'store'])->name('store');
            Route::get('/{id}/edit',           [RewardController::class, 'edit'])->name('edit');
            Route::put('/{id}',                [RewardController::class, 'update'])->name('update');
            Route::delete('/{id}',             [RewardController::class, 'destroy'])->name('destroy');
            Route::patch('/{id}/toggle',       [RewardController::class, 'toggle'])->name('toggle');
            Route::get('/redemptions',         [RewardController::class, 'redemptions'])->name('redemptions');
            Route::post('/verify-code',        [RewardController::class, 'verifyCode'])->name('verify-code');
        });

        // Settings
        Route::prefix('settings')->name('settings.')->group(function () {
            Route::get('/',                    [SettingsController::class, 'index'])->name('index');
            Route::put('/profile',             [SettingsController::class, 'updateProfile'])->name('profile');
            Route::put('/loyalty',             [SettingsController::class, 'updateLoyalty'])->name('loyalty');
            Route::post('/branches',           [SettingsController::class, 'storeBranch'])->name('branches.store');
            Route::delete('/branches/{id}',    [SettingsController::class, 'destroyBranch'])->name('branches.destroy');
        });
    });

// ── Super Admin ───────────────────────────────────────────────────────────────
Route::middleware(['auth', \App\Http\Middleware\EnsureSuperAdmin::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/',                         [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/businesses',               [AdminDashboardController::class, 'businesses'])->name('businesses');
        Route::patch('/businesses/{id}/toggle', [AdminDashboardController::class, 'toggleBusiness'])->name('businesses.toggle');
    });
