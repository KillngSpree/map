<?php

// Console scheduler — mark drivers offline if not seen in 2 minutes
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Schedule;
use App\Models\Driver;
use App\Models\User;
use Illuminate\Support\Facades\Notification;
use App\Notifications\DriverOfflineNotification;

Schedule::call(function () {
    // Find drivers who haven't sent a location update in 2 minutes
    $staleDrivers = Driver::whereIn('status', ['online', 'moving'])
        ->where('last_seen_at', '<', now()->subMinutes(2))
        ->get();

    foreach ($staleDrivers as $driver) {
        $driver->update(['status' => 'offline']);

        // End any active trip
        $driver->activeTrip?->update([
            'status'   => 'completed',
            'ended_at' => now(),
        ]);

        // Notify admins
        $admins = User::where('role', 'admin')->get();
        Notification::send($admins, new DriverOfflineNotification($driver));

        \App\Models\ActivityLog::log($driver->id, 'auto_offline', [
            'reason' => 'No location update for 2 minutes',
        ]);
    }
})->everyMinute()->name('mark-stale-drivers-offline');
