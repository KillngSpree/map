<?php

use App\Http\Controllers\Api\ApiAuthController;
use App\Http\Controllers\Api\LocationController;
use App\Http\Controllers\Api\DriverApiController;
use Illuminate\Support\Facades\Route;

// ─── Public API Auth ─────────────────────────────────────────
Route::prefix('auth')->group(function () {
    Route::post('/login',  [ApiAuthController::class, 'login'])->middleware('throttle:10,1');
    Route::post('/logout', [ApiAuthController::class, 'logout'])->middleware('auth:sanctum');
    Route::get('/me',      [ApiAuthController::class, 'me'])->middleware('auth:sanctum');
});

// ─── Protected Driver API ────────────────────────────────────
Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {
    // GPS location push (rate-limited per driver)
    Route::post('/locations', [LocationController::class, 'store'])
        ->middleware('throttle:30,1'); // 30 updates/min

    // Driver status toggle
    Route::post('/driver/status', [LocationController::class, 'setStatus']);

    // SOS
    Route::post('/sos',        [LocationController::class, 'sos']);
    Route::post('/sos/cancel', [LocationController::class, 'sosCancel']);

    // Location history (driver can see own, admin can see all)
    Route::get('/drivers/{driver}/locations', [LocationController::class, 'history']);
    Route::get('/drivers/{driver}/trips',     [DriverApiController::class, 'trips']);
    Route::get('/drivers/{driver}/trips/{trip}/path', [DriverApiController::class, 'tripPath']);
});

// ─── Admin-only API ───────────────────────────────────────────
Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {
    Route::get('/drivers', [DriverApiController::class, 'index']);
});
