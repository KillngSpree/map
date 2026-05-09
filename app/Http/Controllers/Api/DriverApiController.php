<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\Trip;
use Illuminate\Http\Request;

class DriverApiController extends Controller
{
    /**
     * GET /api/drivers
     * List all drivers (admin only).
     */
    public function index(Request $request)
    {
        $drivers = Driver::with('user')
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->get()
            ->map(fn($d) => [
                'id'        => $d->id,
                'name'      => $d->user->name,
                'plate'     => $d->vehicle_plate,
                'vehicle'   => $d->vehicle_model,
                'type'      => $d->vehicle_type,
                'status'    => $d->status,
                'latitude'  => (float) $d->current_latitude,
                'longitude' => (float) $d->current_longitude,
                'speed'     => $d->current_speed,
                'heading'   => $d->current_heading,
                'last_seen' => $d->last_seen_at?->toIso8601String(),
                'sos'       => $d->sos_active,
            ]);

        return response()->json($drivers);
    }

    /**
     * GET /api/drivers/{driver}/trips
     */
    public function trips(Driver $driver)
    {
        $trips = $driver->trips()
            ->select('id', 'trip_code', 'status', 'total_distance', 'max_speed', 'avg_speed', 'duration', 'started_at', 'ended_at')
            ->paginate(20);

        return response()->json($trips);
    }

    /**
     * GET /api/drivers/{driver}/trips/{trip}/path
     * Return GPS path for a specific trip (for route replay).
     */
    public function tripPath(Driver $driver, Trip $trip)
    {
        abort_unless($trip->driver_id === $driver->id, 404);

        $path = $trip->locations()
            ->select('latitude', 'longitude', 'speed', 'heading', 'recorded_at')
            ->orderBy('recorded_at')
            ->get();

        return response()->json([
            'trip' => [
                'code'           => $trip->trip_code,
                'status'         => $trip->status,
                'total_distance' => $trip->total_distance,
                'started_at'     => $trip->started_at,
                'ended_at'       => $trip->ended_at,
            ],
            'path' => $path,
        ]);
    }
}
