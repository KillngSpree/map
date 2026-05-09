<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\Location;
use App\Models\Trip;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // ─── Stats ─────────────────────────────────────────────
        $totalDrivers   = Driver::count();
        $onlineDrivers  = Driver::whereIn('status', ['online', 'moving'])->count();
        $offlineDrivers = Driver::where('status', 'offline')->count();
        $movingDrivers  = Driver::where('status', 'moving')->count();

        $totalTrips     = Trip::count();
        $activeTrips    = Trip::where('status', 'active')->count();
        $todayTrips     = Trip::whereDate('started_at', today())->count();

        $totalDistance  = Trip::where('status', 'completed')->sum('total_distance'); // km

        // ─── Recent Activity ───────────────────────────────────
        $recentActivity = ActivityLog::with('driver.user')
            ->orderByDesc('created_at')
            ->limit(15)
            ->get();

        // ─── Active Drivers with location ─────────────────────
        $activeDriversList = Driver::with('user')
            ->whereIn('status', ['online', 'moving'])
            ->orderByDesc('last_seen_at')
            ->get();

        // ─── Unread Notifications ──────────────────────────────
        $notifications = auth()->user()->unreadNotifications()->limit(10)->get();

        return view('admin.dashboard', compact(
            'totalDrivers', 'onlineDrivers', 'offlineDrivers', 'movingDrivers',
            'totalTrips', 'activeTrips', 'todayTrips', 'totalDistance',
            'recentActivity', 'activeDriversList', 'notifications'
        ));
    }

    /**
     * Mark all notifications as read.
     */
    public function markNotificationsRead()
    {
        auth()->user()->unreadNotifications->markAsRead();
        return response()->json(['status' => 'ok']);
    }
}
