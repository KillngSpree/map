@extends('layouts.admin')

@section('title', $driver->user->name)
@section('page-title', $driver->user->name)
@section('page-subtitle', 'Driver profile & trip history')

@section('header-actions')
    <a href="{{ route('admin.drivers.index') }}" class="flex items-center gap-1.5 text-sm text-slate-500 hover:text-slate-900 dark:hover:text-white transition-colors">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
        Back to Drivers
    </a>
@endsection

@section('content-inner')
<div class="grid lg:grid-cols-3 gap-6">

    {{-- ─── Left: Driver Card ─────────────────────────────── --}}
    <div class="space-y-4">

        {{-- Profile Card --}}
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6">
            <div class="flex flex-col items-center text-center">
                <div class="relative mb-4">
                    <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-2xl font-bold">
                        {{ strtoupper(substr($driver->user->name, 0, 2)) }}
                    </div>
                    <div class="absolute -bottom-1.5 -right-1.5 w-5 h-5 rounded-full border-2 border-white dark:border-slate-900 {{ $driver->status === 'online' ? 'bg-emerald-400' : ($driver->status === 'moving' ? 'bg-amber-400 animate-pulse' : 'bg-slate-400') }}"></div>
                </div>
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">{{ $driver->user->name }}</h2>
                <p class="text-sm text-slate-500">{{ $driver->user->email }}</p>
                <span class="mt-2 inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium {{ $driver->status_badge }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $driver->status==='online'?'bg-emerald-500':($driver->status==='moving'?'bg-amber-500':'bg-slate-400') }}"></span>
                    {{ ucfirst($driver->status) }}
                </span>
            </div>

            <div class="mt-6 space-y-3 text-sm">
                @foreach([
                    ['label'=>'Employee ID', 'value'=>$driver->employee_id ?? '—'],
                    ['label'=>'Phone',       'value'=>$driver->phone ?? '—'],
                    ['label'=>'License',     'value'=>$driver->license_number ?? '—'],
                    ['label'=>'Expiry',      'value'=>$driver->license_expiry?->format('M d, Y') ?? '—'],
                ] as $row)
                <div class="flex justify-between">
                    <span class="text-slate-500 dark:text-slate-400">{{ $row['label'] }}</span>
                    <span class="font-medium text-slate-900 dark:text-white">{{ $row['value'] }}</span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Vehicle Card --}}
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6">
            <h3 class="text-sm font-semibold text-slate-900 dark:text-white mb-4">Vehicle</h3>
            <div class="space-y-3 text-sm">
                @foreach([
                    ['label'=>'Plate',  'value'=>$driver->vehicle_plate ?? '—'],
                    ['label'=>'Model',  'value'=>$driver->vehicle_model ?? '—'],
                    ['label'=>'Type',   'value'=>ucfirst($driver->vehicle_type)],
                    ['label'=>'Color',  'value'=>$driver->vehicle_color ?? '—'],
                ] as $row)
                <div class="flex justify-between">
                    <span class="text-slate-500 dark:text-slate-400">{{ $row['label'] }}</span>
                    <span class="font-medium text-slate-900 dark:text-white">{{ $row['value'] }}</span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Current Location Card --}}
        @if($driver->current_latitude)
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6">
            <h3 class="text-sm font-semibold text-slate-900 dark:text-white mb-3">Last Location</h3>
            <div class="text-xs text-slate-500 dark:text-slate-400 font-mono mb-2">
                {{ number_format($driver->current_latitude, 6) }}, {{ number_format($driver->current_longitude, 6) }}
            </div>
            <p class="text-xs text-slate-500">Speed: <span class="font-medium text-slate-900 dark:text-white">{{ round($driver->current_speed) }} km/h</span></p>
            <p class="text-xs text-slate-500">Updated: <span class="font-medium text-slate-900 dark:text-white">{{ $driver->last_seen_at?->diffForHumans() ?? 'Never' }}</span></p>
            <div id="mini-map" class="mt-3 h-32 rounded-xl overflow-hidden"></div>
        </div>
        @endif
    </div>

    {{-- ─── Right: Trips & History ─────────────────────────── --}}
    <div class="lg:col-span-2 space-y-6">

        {{-- Route History Map --}}
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold text-slate-900 dark:text-white">Recent Route</h3>
                <span class="text-xs text-slate-500">Last 100 points</span>
            </div>
            <div id="route-map" class="h-64 rounded-xl overflow-hidden"></div>
        </div>

        {{-- Trips Table --}}
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800">
            <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800">
                <h3 class="font-semibold text-slate-900 dark:text-white">Trip History</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 dark:bg-slate-800/50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Code</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Status</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Distance</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Max Speed</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Duration</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Started</th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse($trips as $trip)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                            <td class="px-5 py-3 font-mono text-xs text-slate-900 dark:text-white">{{ $trip->trip_code }}</td>
                            <td class="px-5 py-3">
                                <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $trip->status === 'active' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400' : ($trip->status === 'completed' ? 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400' : 'bg-rose-100 text-rose-700') }}">
                                    {{ ucfirst($trip->status) }}
                                </span>
                            </td>
                            <td class="px-5 py-3 text-slate-900 dark:text-white">{{ round($trip->total_distance, 1) }} km</td>
                            <td class="px-5 py-3 text-slate-900 dark:text-white">{{ round($trip->max_speed) }} km/h</td>
                            <td class="px-5 py-3 font-mono text-xs text-slate-700 dark:text-slate-300">{{ $trip->duration_formatted }}</td>
                            <td class="px-5 py-3 text-slate-500 text-xs">{{ $trip->started_at->format('M d, H:i') }}</td>
                            <td class="px-5 py-3">
                                <button onclick="startPlayback({{ $driver->id }}, {{ $trip->id }}, '{{ addslashes($driver->user->name) }}')"
                                    class="text-xs px-2.5 py-1 bg-indigo-50 dark:bg-indigo-900/20 text-indigo-600 dark:text-indigo-400 rounded-lg hover:bg-indigo-100 dark:hover:bg-indigo-900/30 transition-colors">
                                    ▶ Play
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="px-5 py-8 text-center text-slate-400 text-sm">No trips yet</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($trips->hasPages())
            <div class="px-5 py-4 border-t border-slate-100 dark:border-slate-800">{{ $trips->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Mini map (current location)
@if($driver->current_latitude)
const miniMap = L.map('mini-map', { zoomControl:false, dragging:false, scrollWheelZoom:false })
    .setView([{{ $driver->current_latitude }}, {{ $driver->current_longitude }}], 15);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(miniMap);
L.circleMarker([{{ $driver->current_latitude }}, {{ $driver->current_longitude }}], { radius:8, color:'#6366f1', fillColor:'#6366f1', fillOpacity:1 }).addTo(miniMap);
@endif

// Route history map
const routeMap = L.map('route-map', { zoomControl: false }).setView([14.5995, 120.9842], 12);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(routeMap);

@if($recentLocations->count() > 0)
const points = @json($recentLocations->map(fn($l) => [$l->latitude, $l->longitude]));
L.polyline(points, { color:'#6366f1', weight:3, opacity:0.8 }).addTo(routeMap);
L.circleMarker(points[0], { radius:6, color:'#10b981', fillColor:'#10b981', fillOpacity:1 }).addTo(routeMap).bindTooltip('Start');
L.circleMarker(points[points.length-1], { radius:6, color:'#ef4444', fillColor:'#ef4444', fillOpacity:1 }).addTo(routeMap).bindTooltip('Latest');
routeMap.fitBounds(points, { padding:[20,20] });
@endif

// Playback placeholder (real function defined in map.blade.php)
function startPlayback(driverId, tripId, driverName) {
    alert('Route playback: Trip ' + tripId + ' for driver ' + driverName);
    // TODO: integrate with full map playback
}
</script>
@endpush
