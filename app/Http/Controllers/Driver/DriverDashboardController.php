<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DriverDashboardController extends Controller
{
    /**
     * Driver's tracking map page.
     */
    public function map()
    {
        $driver = auth()->user()->driver;
        $activeTrip = $driver?->activeTrip;

        return view('driver.map', compact('driver', 'activeTrip'));
    }

    /**
     * Driver profile page.
     */
    public function profile()
    {
        $driver = auth()->user()->driver;
        return view('driver.profile', compact('driver'));
    }

    /**
     * Update driver profile.
     */
    public function updateProfile(Request $request)
    {
        $user   = auth()->user();
        $driver = $user->driver;

        $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        $user->update(['name' => $request->name]);
        $driver?->update(['phone' => $request->phone]);

        return back()->with('success', 'Profile updated.');
    }

    /**
     * Driver's trip history.
     */
    public function trips()
    {
        $driver = auth()->user()->driver;
        $trips  = $driver?->trips()->paginate(15) ?? collect();
        return view('driver.trips', compact('driver', 'trips'));
    }
}
