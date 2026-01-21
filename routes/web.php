<?php

use App\Http\Web\Controllers\Auth\ForgotPasswordController;
use App\Http\Web\Controllers\Auth\LoginController;
use App\Http\Web\Controllers\Auth\RegisterController;
use App\Http\Web\Controllers\Auth\ResetPasswordController;
use App\Http\Web\Controllers\DashboardController;
use App\Http\Web\Controllers\Invite\InviteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Guest routes
Route::middleware('guest')->group(function () {
    // Auth
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store'])
        ->middleware('precognitive')
        ->name('login.store');

    Route::get('register', [RegisterController::class, 'create'])->name('register');
    Route::post('register', [RegisterController::class, 'store'])
        ->middleware('precognitive')
        ->name('register.store');

    // Password Reset
    Route::get('forgot-password', [ForgotPasswordController::class, 'create'])
        ->name('password.request');
    Route::post('forgot-password', [ForgotPasswordController::class, 'store'])
        ->middleware('precognitive')
        ->name('password.email');
    Route::get('reset-password/{token}', [ResetPasswordController::class, 'create'])
        ->name('password.reset');
    Route::post('reset-password', [ResetPasswordController::class, 'store'])
        ->middleware('precognitive')
        ->name('password.update');

    // Invite Acceptance
    Route::get('invites/accept/{token}', [InviteController::class, 'show'])
        ->name('invites.accept');
    Route::post('invites/accept', [InviteController::class, 'accept'])
        ->middleware('precognitive')
        ->name('invites.accept.store');
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    // Invite Management (admin only)
    Route::middleware('can:manage-invites')->group(function () {
        Route::get('invites', [InviteController::class, 'index'])->name('invites.index');
        Route::post('invites', [InviteController::class, 'store'])
            ->middleware('precognitive')
            ->name('invites.store');
        Route::post('invites/{invite}/resend', [InviteController::class, 'resend'])
            ->name('invites.resend');
        Route::delete('invites/{invite}', [InviteController::class, 'destroy'])
            ->name('invites.destroy');
    });
});
