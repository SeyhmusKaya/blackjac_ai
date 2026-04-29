<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Models\ContactMessage; // Ensure usages in HomeController are valid or handled
// ...
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'storeContact'])->name('contact.store');

Route::get('/download/android', [\App\Http\Controllers\DownloadController::class, 'latest'])->name('download.android');

Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/profile/reset-device', [ProfileController::class, 'resetDevice'])->name('profile.reset-device');
});

require __DIR__ . '/auth.php';

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
    Route::post('/users/{user}/extend-license', [\App\Http\Controllers\Admin\UserController::class, 'extendLicense'])->name('users.extend-license');
    Route::resource('licenses', \App\Http\Controllers\Admin\LicenseController::class);
    Route::resource('usage-logs', \App\Http\Controllers\Admin\UsageLogController::class)->only(['index']);
    Route::resource('app-versions', \App\Http\Controllers\Admin\AppVersionController::class);
    Route::resource('contact-messages', \App\Http\Controllers\Admin\ContactMessageController::class)->only(['index', 'destroy']);

    // Settings
    Route::get('/settings', [\App\Http\Controllers\Admin\SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings', [\App\Http\Controllers\Admin\SettingsController::class, 'update'])->name('settings.update');

    // Device Reset
    Route::post('/users/{user}/reset-device', [\App\Http\Controllers\Admin\UserController::class, 'resetDevice'])->name('users.reset-device');
});
