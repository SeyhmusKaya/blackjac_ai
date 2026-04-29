<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ConfigController;

// Public Routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected Routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // License & Usage
    Route::get('/check-license', [\App\Http\Controllers\Api\LicenseController::class, 'check']);
    Route::post('/log-usage', [\App\Http\Controllers\Api\LicenseController::class, 'logUsage']);

    // User Status
    Route::post('/update-status', [\App\Http\Controllers\Api\UserController::class, 'updateStatus']);

    // Config (AI Key)
    Route::get('/config', [ConfigController::class, 'index']);
});

// App Version (Public)
Route::get('/app-version', [\App\Http\Controllers\Api\AppVersionController::class, 'check']);
