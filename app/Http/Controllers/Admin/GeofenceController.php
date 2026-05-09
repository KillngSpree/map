<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Geofence;
use Illuminate\Http\Request;

class GeofenceController extends Controller
{
    public function index()
    {
        $geofences = Geofence::orderByDesc('created_at')->get();
        return view('admin.geofences.index', compact('geofences'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'             => ['required', 'string', 'max:255'],
            'description'      => ['nullable', 'string'],
            'center_latitude'  => ['required', 'numeric', 'between:-90,90'],
            'center_longitude' => ['required', 'numeric', 'between:-180,180'],
            'radius_meters'    => ['required', 'integer', 'min:50', 'max:50000'],
            'color'            => ['nullable', 'string', 'max:7'],
            'alert_on_enter'   => ['boolean'],
            'alert_on_exit'    => ['boolean'],
        ]);

        Geofence::create(array_merge($validated, ['is_active' => true]));

        return redirect()->route('admin.geofences.index')
            ->with('success', 'Geofence created.');
    }

    public function update(Request $request, Geofence $geofence)
    {
        $geofence->update($request->validate([
            'name'          => ['sometimes', 'string'],
            'radius_meters' => ['sometimes', 'integer', 'min:50'],
            'is_active'     => ['sometimes', 'boolean'],
            'color'         => ['sometimes', 'string'],
        ]));

        return response()->json($geofence);
    }

    public function destroy(Geofence $geofence)
    {
        $geofence->delete();
        return redirect()->route('admin.geofences.index')->with('success', 'Geofence removed.');
    }
}
