<?php

namespace App\Jobs;

use App\Events\DriverStatusChanged;
use App\Events\LocationUpdated;
use App\Models\ActivityLog;
use App\Models\Driver;
use App\Models\Geofence;
use App\Models\Location;
use App\Models\Trip;
use App\Notifications\DriverOfflineNotification;
use App\Notifications\GeofenceViolationNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Notification;
use App\Models\User;

class ProcessLocationUpdate implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 30;

    public function __construct(
        public readonly int   $driverId,
        public readonly float $latitude,
        public readonly float $longitude,
        public readonly float $speed,
        public readonly float $heading,
        public readonly float $accuracy,
        public readonly ?float $altitude = null,
    ) {}

    public function handle(): void
    {
        $driver = Driver::with('user', 'activeTrip', 'latestLocation')->find($this->driverId);
        if (!$driver) return;

        $previousStatus = $driver->status;

        // ─── Calculate distance from previous location ─────────
        $distanceFromPrev = 0;
        if ($driver->current_latitude && $driver->current_longitude) {
            $distanceFromPrev = Driver::haversineDistance(
                (float) $driver->current_latitude,
                (float) $driver->current_longitude,
                $this->latitude,
                $this->longitude
            );
        }

        // ─── Determine new status ──────────────────────────────
        $newStatus = $this->speed > 2 ? 'moving' : 'online';

        // ─── Manage Trip ───────────────────────────────────────
        $trip = $driver->activeTrip;
        if (!$trip && $this->speed > 2) {
            // Start a new trip when driver begins moving
            $trip = Trip::create([
                'driver_id'      => $driver->id,
                'status'         => 'active',
                'start_latitude' => $this->latitude,
                'start_longitude'=> $this->longitude,
                'started_at'     => now(),
            ]);
        } elseif ($trip && $this->speed < 1) {
            // End trip when driver stops (very low speed for ~30s - handled by scheduler)
            // We'll update stats here
            $trip->update([
                'total_distance' => $trip->total_distance + ($distanceFromPrev / 1000),
                'max_speed'      => max($trip->max_speed, $this->speed),
            ]);
        } elseif ($trip) {
            $trip->update([
                'total_distance' => $trip->total_distance + ($distanceFromPrev / 1000),
                'max_speed'      => max($trip->max_speed, $this->speed),
            ]);
        }

        // ─── Save Location Record ──────────────────────────────
        $location = Location::create([
            'driver_id'          => $driver->id,
            'trip_id'            => $trip?->id,
            'latitude'           => $this->latitude,
            'longitude'          => $this->longitude,
            'speed'              => $this->speed,
            'heading'            => $this->heading,
            'accuracy'           => $this->accuracy,
            'altitude'           => $this->altitude,
            'distance_from_prev' => $distanceFromPrev,
            'recorded_at'        => now(),
        ]);

        // ─── Update Driver Record ──────────────────────────────
        $driver->update([
            'current_latitude'  => $this->latitude,
            'current_longitude' => $this->longitude,
            'current_speed'     => $this->speed,
            'current_heading'   => $this->heading,
            'status'            => $newStatus,
            'last_seen_at'      => now(),
        ]);

        // ─── Broadcast Location ────────────────────────────────
        broadcast(new LocationUpdated($driver->fresh('user')));

        // ─── Broadcast Status Change ───────────────────────────
        if ($newStatus !== $previousStatus) {
            broadcast(new DriverStatusChanged($driver->fresh('user'), $previousStatus));
            ActivityLog::log($driver->id, 'status_change', [
                'from' => $previousStatus,
                'to'   => $newStatus,
            ]);
        }

        // ─── Geofence Check ────────────────────────────────────
        $this->checkGeofences($driver, $this->latitude, $this->longitude);
    }

    /**
     * Check if driver has entered or exited any active geofences.
     */
    private function checkGeofences(Driver $driver, float $lat, float $lng): void
    {
        $geofences = Geofence::where('is_active', true)->get();
        foreach ($geofences as $geofence) {
            $inside = $geofence->containsPoint($lat, $lng);

            // Simple state tracking via activity log (no persistent geofence state per driver for now)
            $lastLog = ActivityLog::where('driver_id', $driver->id)
                ->where('event_type', 'like', 'geofence_%')
                ->where('metadata->geofence_id', $geofence->id)
                ->latest()
                ->first();

            $wasInside = $lastLog && $lastLog->event_type === 'geofence_enter';

            if ($inside && !$wasInside && $geofence->alert_on_enter) {
                ActivityLog::log($driver->id, 'geofence_enter', ['geofence_id' => $geofence->id, 'name' => $geofence->name]);
                $admins = User::where('role', 'admin')->get();
                Notification::send($admins, new GeofenceViolationNotification($driver, $geofence, 'enter'));
            } elseif (!$inside && $wasInside && $geofence->alert_on_exit) {
                ActivityLog::log($driver->id, 'geofence_exit', ['geofence_id' => $geofence->id, 'name' => $geofence->name]);
                $admins = User::where('role', 'admin')->get();
                Notification::send($admins, new GeofenceViolationNotification($driver, $geofence, 'exit'));
            }
        }
    }
}
