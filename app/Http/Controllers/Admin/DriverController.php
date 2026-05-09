<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\Location;
use App\Models\Trip;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DriverController extends Controller
{
    /**
     * Admin: list all drivers.
     */
    public function index(Request $request)
    {
        $query = Driver::with('user')
            ->when($request->search, function ($q) use ($request) {
                $q->whereHas('user', fn($u) => $u->where('name', 'like', "%{$request->search}%")
                    ->orWhere('email', 'like', "%{$request->search}%"))
                  ->orWhere('vehicle_plate', 'like', "%{$request->search}%");
            })
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->orderByDesc('last_seen_at');

        $drivers = $query->paginate(15)->withQueryString();

        return view('admin.drivers.index', compact('drivers'));
    }

    /**
     * Show driver detail with trip history.
     */
    public function show(Driver $driver)
    {
        $driver->load('user', 'trips', 'activityLogs');
        $trips = $driver->trips()->with('locations')->paginate(10);
        $recentLocations = $driver->locations()->limit(100)->get();

        return view('admin.drivers.show', compact('driver', 'trips', 'recentLocations'));
    }

    /**
     * Show create driver form.
     */
    public function create()
    {
        return view('admin.drivers.create');
    }

    /**
     * Store new driver.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => ['required', 'string', 'max:255'],
            'email'          => ['required', 'email', 'unique:users,email'],
            'password'       => ['required', 'string', 'min:8'],
            'phone'          => ['nullable', 'string', 'max:20'],
            'license_number' => ['nullable', 'string'],
            'vehicle_plate'  => ['nullable', 'string', 'max:20'],
            'vehicle_type'   => ['nullable', 'in:sedan,van,truck,motorcycle'],
            'vehicle_color'  => ['nullable', 'string'],
            'vehicle_model'  => ['nullable', 'string'],
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => 'driver',
        ]);

        Driver::create([
            'user_id'        => $user->id,
            'phone'          => $validated['phone'] ?? null,
            'license_number' => $validated['license_number'] ?? null,
            'vehicle_plate'  => $validated['vehicle_plate'] ?? null,
            'vehicle_type'   => $validated['vehicle_type'] ?? 'sedan',
            'vehicle_color'  => $validated['vehicle_color'] ?? null,
            'vehicle_model'  => $validated['vehicle_model'] ?? null,
        ]);

        return redirect()->route('admin.drivers.index')
            ->with('success', "Driver {$user->name} created successfully.");
    }

    /**
     * Update driver record.
     */
    public function update(Request $request, Driver $driver)
    {
        $validated = $request->validate([
            'phone'         => ['nullable', 'string'],
            'vehicle_plate' => ['nullable', 'string'],
            'vehicle_type'  => ['nullable', 'in:sedan,van,truck,motorcycle'],
            'vehicle_color' => ['nullable', 'string'],
            'vehicle_model' => ['nullable', 'string'],
            'notes'         => ['nullable', 'string'],
        ]);

        $driver->update($validated);

        if ($request->filled('name')) {
            $driver->user->update(['name' => $request->name]);
        }

        return redirect()->route('admin.drivers.show', $driver)
            ->with('success', 'Driver updated successfully.');
    }

    /**
     * Delete driver.
     */
    public function destroy(Driver $driver)
    {
        $driver->user->delete();
        $driver->delete();
        return redirect()->route('admin.drivers.index')
            ->with('success', 'Driver removed.');
    }

    /**
     * Return trip locations as JSON for route history playback.
     */
    public function tripLocations(Driver $driver, Trip $trip)
    {
        $locations = $trip->locations()->select('latitude', 'longitude', 'speed', 'heading', 'recorded_at')->get();
        return response()->json($locations);
    }
}
