<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\Trip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Trip::with('driver.user')
            ->when($request->driver_id, fn($q) => $q->where('driver_id', $request->driver_id))
            ->when($request->status,    fn($q) => $q->where('status', $request->status))
            ->when($request->date_from, fn($q) => $q->where('started_at', '>=', $request->date_from))
            ->when($request->date_to,   fn($q) => $q->where('started_at', '<=', $request->date_to . ' 23:59:59'))
            ->orderByDesc('started_at');

        $trips   = $query->paginate(20)->withQueryString();
        $drivers = Driver::with('user')->orderBy('id')->get();

        // ─── Summary stats ─────────────────────────────────────
        $stats = [
            'total'    => $query->count(),
            'distance' => round($query->sum('total_distance'), 2),
            'avg_dist' => round($query->avg('total_distance'), 2),
        ];

        return view('admin.reports.index', compact('trips', 'drivers', 'stats'));
    }

    /**
     * Export trips as CSV.
     */
    public function export(Request $request)
    {
        $trips = Trip::with('driver.user')
            ->when($request->driver_id, fn($q) => $q->where('driver_id', $request->driver_id))
            ->when($request->status,    fn($q) => $q->where('status', $request->status))
            ->when($request->date_from, fn($q) => $q->where('started_at', '>=', $request->date_from))
            ->when($request->date_to,   fn($q) => $q->where('started_at', '<=', $request->date_to . ' 23:59:59'))
            ->orderByDesc('started_at')
            ->get();

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="trip-report-' . now()->format('Y-m-d') . '.csv"',
        ];

        $callback = function () use ($trips) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Trip Code', 'Driver', 'Vehicle', 'Status', 'Distance (km)', 'Max Speed', 'Avg Speed', 'Duration', 'Started At', 'Ended At']);
            foreach ($trips as $trip) {
                fputcsv($handle, [
                    $trip->trip_code,
                    $trip->driver->user->name,
                    $trip->driver->vehicle_plate,
                    $trip->status,
                    round($trip->total_distance, 2),
                    round($trip->max_speed, 1),
                    round($trip->avg_speed, 1),
                    $trip->duration_formatted,
                    $trip->started_at,
                    $trip->ended_at,
                ]);
            }
            fclose($handle);
        };

        return Response::stream($callback, 200, $headers);
    }
}
