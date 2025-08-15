<?php

// Import authentication-related controllers
use App\Http\Controllers\Auth\AuthenticatedSessionController;      // Handles login & logout
use App\Http\Controllers\Auth\ConfirmablePasswordController;       // Confirms password before sensitive actions
use App\Http\Controllers\Auth\EmailVerificationNotificationController; // Sends email verification
use App\Http\Controllers\Auth\EmailVerificationPromptController;   // Shows email verification prompt
use App\Http\Controllers\Auth\NewPasswordController;               // Handles setting a new password after reset
use App\Http\Controllers\Auth\PasswordController;                  // Updates user password
use App\Http\Controllers\Auth\PasswordResetLinkController;         // Sends password reset link
use App\Http\Controllers\Auth\RegisteredUserController;            // Handles registration
use App\Http\Controllers\Auth\VerifyEmailController;               // Verifies email after clicking link
use Illuminate\Support\Facades\Route;

// ---------------------------
// Guest routes (only for users NOT logged in)
// ---------------------------
Route::middleware('guest')->group(function () {

    // Registration form
    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register');

    // Handle registration data submission
    Route::post('register', [RegisteredUserController::class, 'store']);

    // Login form
    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    // Handle login data submission
    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    // Forgot password form
    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    // Send password reset link email
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    // Reset password form (from email link)
    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    // Handle new password submission
    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');
});

// ---------------------------
// Authenticated routes (only for logged-in users)
// ---------------------------
Route::middleware('auth')->group(function () {

    // Show email verification prompt
    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');

    // Handle email verification after clicking email link
    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    // Resend verification email
    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    // Confirm password before sensitive action
    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    // Handle password confirmation
    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    // Update password
    Route::put('password', [PasswordController::class, 'update'])
        ->name('password.update');

    // Logout
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});
