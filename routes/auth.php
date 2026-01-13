<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\PasswordController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    // OTP Verification Routes
    Route::get('verify-otp', [AuthenticatedSessionController::class, 'showOtpForm'])
        ->name('otp.verify');

    Route::post('verify-otp', [AuthenticatedSessionController::class, 'verifyOtp'])
        ->name('otp.verify.post');

    Route::post('resend-otp', [AuthenticatedSessionController::class, 'resendOtp'])
        ->name('otp.resend');
});

Route::middleware('auth')->group(function () {
    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});

