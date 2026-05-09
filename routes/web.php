<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DriverController;
use App\Http\Controllers\Admin\MapController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\GeofenceController;
use App\Http\Controllers\Driver\DriverDashboardController;
use Illuminate\Support\Facades\Route;

// ─── Auth Routes ────────────────────────────────────────────
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/dashboard', function () {
    if (!auth()->check()) return redirect()->route('login');
    return auth()->user()->isAdmin() 
        ? redirect()->route('admin.dashboard') 
        : redirect()->route('driver.map');
})->middleware('auth')->name('dashboard');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

Route::get('/', function () {
    return redirect()->route('login');
});

// ─── Admin Routes ────────────────────────────────────────────
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {
        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/notifications/read', [DashboardController::class, 'markNotificationsRead'])->name('notifications.read');

        // Live Map
        Route::get('/map', [MapController::class, 'index'])->name('map');

        // Driver Management
        Route::resource('drivers', DriverController::class);
        Route::get('/drivers/{driver}/trips/{trip}/locations', [DriverController::class, 'tripLocations'])
            ->name('drivers.trip-locations');

        // Reports
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');

        // Geofences
        Route::resource('geofences', GeofenceController::class)->except(['show', 'edit', 'create']);
    });

// ─── Driver Routes ───────────────────────────────────────────
Route::prefix('driver')
    ->name('driver.')
    ->middleware(['auth', 'driver'])
    ->group(function () {
        Route::get('/map',     [DriverDashboardController::class, 'map'])->name('map');
        Route::get('/profile', [DriverDashboardController::class, 'profile'])->name('profile');
        Route::put('/profile', [DriverDashboardController::class, 'updateProfile'])->name('profile.update');
        Route::get('/trips',   [DriverDashboardController::class, 'trips'])->name('trips');
    });
