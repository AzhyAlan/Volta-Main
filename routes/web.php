<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PCController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ReservationController;

Route::get('/', function () {
    return view('index');
})->name('home');

// Authentication Routes - Rate limited to prevent brute force attacks
Route::middleware(['throttle:5,1'])->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/login-verify', [AuthController::class, 'verifyLoginCode']);
    Route::post('/resend-login-code', [AuthController::class, 'resendLoginCode'])->name('resend.login.code');
    Route::post('/signup', [AuthController::class, 'signup']);
    Route::post('/verify-email', [AuthController::class, 'verifyEmail']);
    Route::post('/resend-code', [AuthController::class, 'resendCode'])->name('resend.code');
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

// Auth display routes (no rate limiting needed for GET requests)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/login-verify', [AuthController::class, 'showLoginVerify'])->name('login.verify');
Route::get('/signup', [AuthController::class, 'showSignup'])->name('signup');
Route::get('/verify-email', [AuthController::class, 'showVerify'])->name('verify.email');
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.forgot');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// PC API Routes (for real-time updates) - Rate limited
Route::middleware(['throttle:60,1'])->group(function () {
    Route::get('/api/pcs', [PCController::class, 'index'])->name('api.pcs');
    Route::get('/api/pcs/{id}', [PCController::class, 'show'])->name('api.pc.show');
    Route::get('/api/pcs-update-time', [PCController::class, 'getLastUpdateTime'])->name('api.pcs.update-time');
});

// Reservation Routes - Rate limited to prevent abuse
Route::middleware(['throttle:10,1'])->group(function () {
    Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store');
});

// Admin Routes - Hidden URL (changed from /admin to /volta-control for security)
Route::middleware(['auth'])->prefix('volta-control')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::post('/pcs', [AdminController::class, 'createPC'])->name('admin.pcs.create');
    Route::match(['put', 'post'], '/pcs/{id}', [AdminController::class, 'updatePC'])->name('admin.pcs.update');
    Route::match(['delete', 'post'], '/pcs/{id}', [AdminController::class, 'deletePC'])->name('admin.pcs.delete');
    Route::post('/reservations/{id}/approve', [ReservationController::class, 'approve'])->name('admin.reservations.approve');
    Route::post('/reservations/{id}/deny', [ReservationController::class, 'deny'])->name('admin.reservations.deny');
    Route::post('/reservations/{id}/cancel', [ReservationController::class, 'cancel'])->name('admin.reservations.cancel');
});

