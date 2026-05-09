@extends('layouts.admin')
@section('title','Geofences')
@section('page-title','Geofence Zones')
@section('page-subtitle','Define and manage geographic alert zones')

@section('content-inner')
<div class="grid lg:grid-cols-5 gap-6 h-[calc(100vh-9rem)] -m-6">

    {{-- Geofence Form & List --}}
    <div class="lg:col-span-2 bg-white dark:bg-slate-900 border-r border-slate-200 dark:border-slate-800 flex flex-col">
        <div class="p-5 border-b border-slate-100 dark:border-slate-800">
            <h2 class="font-semibold text-slate-900 dark:text-white">Create Geofence</h2>
            <p class="text-xs text-slate-500 mt-1">Click on the map to set the center point</p>
        </div>
        <div class="p-5 flex-1 overflow-y-auto space-y-5">
            <form method="POST" action="{{ route('admin.geofences.store') }}" id="geofence-form" class="space-y-4">
                @csrf
                <div>
                    <label class="text-xs font-medium text-slate-500 dark:text-slate-400 block mb-1.5">Zone Name</label>
                    <input type="text" name="name" required placeholder="e.g. Main Office" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-xs font-medium text-slate-500 block mb-1.5">Latitude</label>
                        <input type="number" step="any" name="center_latitude" id="gf-lat" required class="w-full px-3 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="text-xs font-medium text-slate-500 block mb-1.5">Longitude</label>
                        <input type="number" step="any" name="center_longitude" id="gf-lng" required class="w-full px-3 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>
                <div>
                    <label class="text-xs font-medium text-slate-500 block mb-1.5">Radius (meters): <span id="radius-val">500</span>m</label>
                    <input type="range" name="radius_meters" id="gf-radius" min="50" max="10000" value="500" step="50" class="w-full accent-indigo-600">
                </div>
                <div>
                    <label class="text-xs font-medium text-slate-500 block mb-1.5">Zone Color</label>
                    <input type="color" name="color" value="#6366f1" class="w-full h-10 rounded-xl border border-slate-200 dark:border-slate-700 cursor-pointer">
                </div>
                <div class="flex gap-4">
                    <label class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-400 cursor-pointer">
                        <input type="checkbox" name="alert_on_enter" value="1" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        Alert on enter
                    </label>
                    <label class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-400 cursor-pointer">
                        <input type="checkbox" name="alert_on_exit" value="1" checked class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        Alert on exit
                    </label>
                </div>
                <button type="submit" class="w-full py-3 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold rounded-xl transition-colors">Save Geofence</button>
            </form>

            <div class="border-t border-slate-100 dark:border-slate-800 pt-4">
                <h3 class="text-sm font-semibold text-slate-900 dark:text-white mb-3">Active Geofences</h3>
                <div class="space-y-2">
                    @foreach($geofences as $gf)
                    <div class="flex items-center gap-3 p-3 bg-slate-50 dark:bg-slate-800 rounded-xl">
                        <div class="w-4 h-4 rounded-full shrink-0" style="background: {{ $gf->color }}"></div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-slate-900 dark:text-white truncate">{{ $gf->name }}</p>
                            <p class="text-xs text-slate-500">{{ $gf->radius_meters }}m radius</p>
                        </div>
                        <form method="POST" action="{{ route('admin.geofences.destroy', $gf) }}">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-slate-400 hover:text-rose-500 transition-colors" onclick="return confirm('Delete this geofence?')">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Map --}}
    <div class="lg:col-span-3">
        <div id="geofence-map" class="w-full h-full"></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const gfMap = L.map('geofence-map').setView([14.5995, 120.9842], 12);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(gfMap);

let previewCircle = null;
let previewMarker = null;

// Existing geofences
@foreach($geofences as $gf)
L.circle([{{ $gf->center_latitude }}, {{ $gf->center_longitude }}], {
    radius: {{ $gf->radius_meters }},
    color: '{{ $gf->color }}',
    fillColor: '{{ $gf->color }}',
    fillOpacity: 0.1,
    weight: 2,
    dashArray: '6',
}).addTo(gfMap).bindPopup('<b>{{ $gf->name }}</b><br>{{ $gf->radius_meters }}m radius');
@endforeach

// Click to set center
gfMap.on('click', function(e) {
    document.getElementById('gf-lat').value = e.latlng.lat.toFixed(8);
    document.getElementById('gf-lng').value = e.latlng.lng.toFixed(8);
    updatePreview(e.latlng.lat, e.latlng.lng);
});

function updatePreview(lat, lng) {
    const radius = parseInt(document.getElementById('gf-radius').value);
    const color  = document.querySelector('[name=color]').value;
    if (previewCircle) gfMap.removeLayer(previewCircle);
    if (previewMarker) gfMap.removeLayer(previewMarker);
    previewCircle = L.circle([lat, lng], { radius, color, fillColor: color, fillOpacity: 0.15, weight: 2 }).addTo(gfMap);
    previewMarker = L.marker([lat, lng]).addTo(gfMap);
}

document.getElementById('gf-radius').addEventListener('input', function() {
    document.getElementById('radius-val').textContent = this.value;
    const lat = parseFloat(document.getElementById('gf-lat').value);
    const lng = parseFloat(document.getElementById('gf-lng').value);
    if (lat && lng) updatePreview(lat, lng);
});
</script>
@endpush
