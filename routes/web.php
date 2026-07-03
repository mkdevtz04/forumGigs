<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\GigController as PublicGigController;
use App\Http\Controllers\Public\ProviderController as PublicProviderController;
use App\Http\Controllers\Client\DashboardController as ClientDashboard;
use App\Http\Controllers\Client\OrderController as ClientOrderController;
use App\Http\Controllers\Client\PaymentController;
use App\Http\Controllers\Client\RatingController;
use App\Http\Controllers\Client\MessageController as ClientMessageController;
use App\Http\Controllers\Provider\DashboardController as ProviderDashboard;
use App\Http\Controllers\Provider\GigController as ProviderGigController;
use App\Http\Controllers\Provider\OrderController as ProviderOrderController;
use App\Http\Controllers\Provider\EarningsController;
use App\Http\Controllers\Provider\MessageController as ProviderMessageController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\RankingController;
use App\Http\Controllers\Admin\CategoryController;

// ─────────────────────────────────────────────────────────────
// PUBLIC — no auth required
// ─────────────────────────────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/gigs', [PublicGigController::class, 'index'])->name('gigs.index');
Route::get('/gigs/{gig}', [PublicGigController::class, 'show'])->name('gigs.show');
Route::get('/providers/{user}', [PublicProviderController::class, 'show'])->name('providers.show');

// ─────────────────────────────────────────────────────────────
// AUTH
// ─────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/register',  [RegisterController::class, 'showForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
    Route::get('/login',     [LoginController::class, 'showForm'])->name('login');
    Route::post('/login',    [LoginController::class, 'login']);

    // Password reset
    Route::get('/forgot-password',        [PasswordResetController::class, 'requestForm'])->name('password.request');
    Route::post('/forgot-password',       [PasswordResetController::class, 'sendLink'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'resetForm'])->name('password.reset');
    Route::post('/reset-password',        [PasswordResetController::class, 'reset'])->name('password.update');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/profile', fn() => view('auth.profile'))
    ->middleware('auth')
    ->name('profile');

// ─────────────────────────────────────────────────────────────
// CLIENT — role:client
// ─────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:client'])->prefix('client')->name('client.')->group(function () {
    Route::get('/dashboard',                 [ClientDashboard::class, 'index'])->name('dashboard');

    // Orders
    Route::get('/orders',                    [ClientOrderController::class, 'index'])->name('orders');
    Route::get('/orders/{order}',            [ClientOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders',                   [ClientOrderController::class, 'store'])->name('orders.store');
    Route::post('/orders/{order}/confirm',   [ClientOrderController::class, 'confirm'])->name('orders.confirm');
    Route::post('/orders/{order}/dispute',   [ClientOrderController::class, 'dispute'])->name('orders.dispute');

    // Payment
    Route::get('/orders/{order}/pay',        [PaymentController::class, 'show'])->name('orders.pay');
    Route::post('/orders/{order}/pay',       [PaymentController::class, 'initiate'])->name('orders.pay.submit');
    Route::get('/orders/{order}/pay/status', [PaymentController::class, 'status'])->name('orders.pay.status');

    // Rating
    Route::get('/orders/{order}/rate',       [RatingController::class, 'show'])->name('orders.rate');
    Route::post('/orders/{order}/rate',      [RatingController::class, 'store'])->name('orders.rate.submit');

    // Messages
    Route::get('/messages',                  [ClientMessageController::class, 'index'])->name('messages');
    Route::post('/orders/{order}/messages',  [ClientMessageController::class, 'store'])->name('messages.store');
});

// ─────────────────────────────────────────────────────────────
// PROVIDER — role:provider
// ─────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:provider'])->prefix('provider')->name('provider.')->group(function () {
    Route::get('/dashboard',                     [ProviderDashboard::class, 'index'])->name('dashboard');

    // Gigs
    Route::get('/gigs',                          [ProviderGigController::class, 'index'])->name('gigs');
    Route::get('/gigs/create',                   [ProviderGigController::class, 'create'])->name('gigs.create');
    Route::post('/gigs',                         [ProviderGigController::class, 'store'])->name('gigs.store');
    Route::get('/gigs/{gig}/edit',               [ProviderGigController::class, 'edit'])->name('gigs.edit');
    Route::put('/gigs/{gig}',                    [ProviderGigController::class, 'update'])->name('gigs.update');
    Route::post('/gigs/{gig}/toggle',            [ProviderGigController::class, 'toggle'])->name('gigs.toggle');

    // Orders
    Route::get('/orders',                        [ProviderOrderController::class, 'index'])->name('orders');
    Route::get('/orders/{order}',                [ProviderOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/deliver',       [ProviderOrderController::class, 'deliver'])->name('orders.deliver');

    // Earnings
    Route::get('/earnings',                      [EarningsController::class, 'index'])->name('earnings');

    // Messages
    Route::get('/messages',                      [ProviderMessageController::class, 'index'])->name('messages');
    Route::post('/orders/{order}/messages',      [ProviderMessageController::class, 'store'])->name('messages.store');

    // Profile
    Route::get('/profile',                       [ProviderDashboard::class, 'profile'])->name('profile');
    Route::put('/profile',                       [ProviderDashboard::class, 'updateProfile'])->name('profile.update');
});

// ─────────────────────────────────────────────────────────────
// ADMIN — role:admin
// ─────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard',                     [AdminDashboard::class, 'index'])->name('dashboard');

    // Users
    Route::get('/users',                         [AdminUserController::class, 'index'])->name('users');
    Route::get('/users/{user}',                  [AdminUserController::class, 'show'])->name('users.show');
    Route::post('/users/{user}/verify',          [AdminUserController::class, 'verify'])->name('users.verify');
    Route::post('/users/{user}/toggle-active',   [AdminUserController::class, 'toggleActive'])->name('users.toggle');

    // Orders & disputes
    Route::get('/orders',                        [AdminOrderController::class, 'index'])->name('orders');
    Route::get('/orders/{order}',                [AdminOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/resolve',       [AdminOrderController::class, 'resolve'])->name('orders.resolve');

    // Ranking weights
    Route::get('/ranking',                       [RankingController::class, 'index'])->name('ranking');
    Route::put('/ranking',                       [RankingController::class, 'update'])->name('ranking.update');

    // Categories
    Route::get('/categories',                    [CategoryController::class, 'index'])->name('categories');
    Route::post('/categories',                   [CategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{category}',         [CategoryController::class, 'update'])->name('categories.update');
    Route::post('/categories/{category}/toggle', [CategoryController::class, 'toggle'])->name('categories.toggle');
});
