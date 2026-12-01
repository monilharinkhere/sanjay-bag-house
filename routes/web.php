<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Auth\CustomerAuthController;
use Illuminate\Support\Facades\Route;

// Customer Authentication & Password Recovery
Route::get('/login', [CustomerAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [CustomerAuthController::class, 'login'])->name('login.submit');
Route::get('/register', [CustomerAuthController::class, 'showRegister'])->name('register');
Route::post('/register', [CustomerAuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('logout');
Route::get('/forgot-password', [CustomerAuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [CustomerAuthController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [CustomerAuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset-password', [CustomerAuthController::class, 'resetPassword'])->name('password.update');

// Administrator Authentication & Two-Factor Challenge
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::middleware('admin')->group(function () {
        Route::get('/2fa/challenge', [AdminAuthController::class, 'showTwoFactorChallenge'])->name('2fa.challenge');
        Route::post('/2fa/challenge', [AdminAuthController::class, 'verifyTwoFactor'])->name('2fa.verify');

        // Dashboard & Global Command Search
        Route::get('/', [DashboardController::class, 'index'])->middleware('admin:dashboard.view')->name('dashboard');
        Route::post('/dashboard/preferences', [DashboardController::class, 'updatePreferences'])->middleware('admin:dashboard.view')->name('dashboard.preferences');
        Route::get('/dashboard/export', [DashboardController::class, 'exportReport'])->middleware('admin:dashboard.export')->name('dashboard.export');
        Route::get('/command-search', [DashboardController::class, 'commandSearch'])->name('command-search');

        // Business Settings
        Route::get('/settings', [SettingsController::class, 'index'])->middleware('admin:settings.view')->name('settings.index');
        Route::post('/settings', [SettingsController::class, 'update'])->middleware('admin:settings.edit')->name('settings.update');

        // Roles, Permissions, Staff, 2FA & Audit Logs
        Route::get('/roles', [RoleController::class, 'index'])->middleware('admin:roles.view')->name('roles.index');
        Route::post('/roles', [RoleController::class, 'store'])->middleware('admin:roles.create')->name('roles.store');
        Route::put('/roles/{role}', [RoleController::class, 'update'])->middleware('admin:roles.edit')->name('roles.update');
        Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->middleware('admin:roles.delete')->name('roles.destroy');
        Route::post('/roles/staff', [RoleController::class, 'storeStaff'])->middleware('admin:roles.create')->name('roles.staff.store');
        Route::put('/roles/staff/{user}', [RoleController::class, 'updateStaff'])->middleware('admin:roles.edit')->name('roles.staff.update');
        Route::get('/activity-logs', [RoleController::class, 'activityLogs'])->middleware('admin:roles.view')->name('activity-logs');
        Route::get('/security/2fa', [RoleController::class, 'securitySettings'])->name('security.2fa');
        Route::post('/security/2fa/enable', [RoleController::class, 'enableTwoFactor'])->name('security.2fa.enable');
        Route::post('/security/2fa/disable', [RoleController::class, 'disableTwoFactor'])->name('security.2fa.disable');
    });
});
