<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessLocationUpdate;
use App\Models\Driver;
use App\Models\Location;
use App\Models\User;
use App\Notifications\SOSAlertNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class LocationController extends Controller
{
    /**
     * POST /api/locations
     * Receive a GPS update from the driver's device.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'latitude'  => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'speed'     => ['nullable', 'numeric', 'min:0'],
            'heading'   => ['nullable', 'numeric', 'between:0,360'],
            'accuracy'  => ['nullable', 'numeric', 'min:0'],
            'altitude'  => ['nullable', 'numeric'],
        ]);

        $driver = $request->user()->driver;
        if (!$driver) {
            return response()->json(['error' => 'Driver profile not found.'], 404);
        }

        // Dispatch queued job to handle processing
        ProcessLocationUpdate::dispatch(
            driverId:  $driver->id,
            latitude:  (float) $validated['latitude'],
            longitude: (float) $validated['longitude'],
            speed:     (float) ($validated['speed']   ?? 0),
            heading:   (float) ($validated['heading'] ?? 0),
            accuracy:  (float) ($validated['accuracy'] ?? 0),
            altitude:  isset($validated['altitude']) ? (float) $validated['altitude'] : null,
        );

        return response()->json(['status' => 'queued'], 202);
    }

    /**
     * GET /api/drivers/{driver}/locations
     * Get paginated location history for a driver.
     */
    public function history(Driver $driver, Request $request)
    {
        $this->authorize('view', $driver);

        $locations = $driver->locations()
            ->when($request->trip_id, fn($q) => $q->where('trip_id', $request->trip_id))
            ->when($request->from,    fn($q) => $q->where('recorded_at', '>=', $request->from))
            ->when($request->to,      fn($q) => $q->where('recorded_at', '<=', $request->to))
            ->select('id', 'latitude', 'longitude', 'speed', 'heading', 'recorded_at')
            ->paginate(500);

        return response()->json($locations);
    }

    /**
     * POST /api/sos
     * Trigger an SOS alert from the driver.
     */
    public function sos(Request $request)
    {
        $validated = $request->validate([
            'latitude'  => ['required', 'numeric'],
            'longitude' => ['required', 'numeric'],
        ]);

        $driver = $request->user()->driver;
        if (!$driver) {
            return response()->json(['error' => 'Not found.'], 404);
        }

        $driver->update(['sos_active' => true]);

        // Notify all admins
        $admins = User::where('role', 'admin')->get();
        Notification::send($admins, new SOSAlertNotification(
            $driver,
            (float) $validated['latitude'],
            (float) $validated['longitude']
        ));

        \App\Models\ActivityLog::log($driver->id, 'sos', $validated);

        return response()->json(['status' => 'sos_sent']);
    }

    /**
     * POST /api/sos/cancel
     * Cancel SOS status.
     */
    public function sosCancel(Request $request)
    {
        $driver = $request->user()->driver;
        $driver?->update(['sos_active' => false]);
        return response()->json(['status' => 'sos_cancelled']);
    }

    /**
     * POST /api/driver/status
     * Explicitly set driver online or offline.
     */
    public function setStatus(Request $request)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:online,offline'],
        ]);

        $driver = $request->user()->driver;
        if (!$driver) return response()->json(['error' => 'Not found.'], 404);

        $driver->update([
            'status'      => $validated['status'],
            'last_seen_at'=> now(),
        ]);

        if ($validated['status'] === 'offline') {
            // End any active trip
            $driver->activeTrip?->update([
                'status'   => 'completed',
                'ended_at' => now(),
            ]);

            // Notify admins
            $admins = User::where('role', 'admin')->get();
            Notification::send($admins, new \App\Notifications\DriverOfflineNotification($driver));
        }

        \App\Models\ActivityLog::log($driver->id, 'status_change', ['status' => $validated['status']]);

        return response()->json(['status' => $validated['status']]);
    }
}
