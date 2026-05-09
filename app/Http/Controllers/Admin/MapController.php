<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\Geofence;
use Illuminate\Http\Request;

class MapController extends Controller
{
    /**
     * Full-screen admin tracking map.
     */
    public function index()
    {
        $drivers = Driver::with('user')
            ->whereNotNull('current_latitude')
            ->get()
            ->map(fn($d) => [
                'id'        => $d->id,
                'name'      => $d->user->name,
                'plate'     => $d->vehicle_plate,
                'model'     => $d->vehicle_model,
                'type'      => $d->vehicle_type,
                'status'    => $d->status,
                'latitude'  => (float) $d->current_latitude,
                'longitude' => (float) $d->current_longitude,
                'speed'     => $d->current_speed,
                'heading'   => $d->current_heading,
                'last_seen' => $d->last_seen_at?->toIso8601String(),
                'sos'       => $d->sos_active,
            ]);

        $geofences = Geofence::where('is_active', true)->get()->map(fn($g) => [
            'id'        => $g->id,
            'name'      => $g->name,
            'latitude'  => (float) $g->center_latitude,
            'longitude' => (float) $g->center_longitude,
            'radius'    => $g->radius_meters,
            'color'     => $g->color,
        ]);

        return view('admin.map', compact('drivers', 'geofences'));
    }
}
