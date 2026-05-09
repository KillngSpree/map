@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Real-time fleet overview')

@section('content-inner')

{{-- ─── Stat Cards ───────────────────────────────────────────────── --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

    {{-- Active Drivers --}}
    <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200 dark:border-slate-800 hover:shadow-lg transition-shadow group">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide">Active Drivers</p>
                <p class="text-3xl font-bold text-slate-900 dark:text-white mt-1">{{ $onlineDrivers }}</p>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">{{ $movingDrivers }} moving</p>
            </div>
            <div class="w-10 h-10 bg-emerald-100 dark:bg-emerald-900/30 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                <div class="w-3 h-3 bg-emerald-500 rounded-full animate-pulse"></div>
            </div>
        </div>
        <div class="mt-3 h-1 bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
            <div class="h-full bg-emerald-500 rounded-full transition-all duration-700" style="width: {{ $totalDrivers > 0 ? round($onlineDrivers/$totalDrivers*100) : 0 }}%"></div>
        </div>
    </div>

    {{-- Offline Drivers --}}
    <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200 dark:border-slate-800 hover:shadow-lg transition-shadow group">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide">Offline</p>
                <p class="text-3xl font-bold text-slate-900 dark:text-white mt-1">{{ $offlineDrivers }}</p>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">of {{ $totalDrivers }} total</p>
            </div>
            <div class="w-10 h-10 bg-slate-100 dark:bg-slate-800 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                <div class="w-3 h-3 bg-slate-400 rounded-full"></div>
            </div>
        </div>
    </div>

    {{-- Total Trips --}}
    <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200 dark:border-slate-800 hover:shadow-lg transition-shadow group">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide">Total Trips</p>
                <p class="text-3xl font-bold text-slate-900 dark:text-white mt-1">{{ number_format($totalTrips) }}</p>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">{{ $todayTrips }} today · {{ $activeTrips }} active</p>
            </div>
            <div class="w-10 h-10 bg-indigo-100 dark:bg-indigo-900/30 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
        </div>
    </div>

    {{-- Distance Traveled --}}
    <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200 dark:border-slate-800 hover:shadow-lg transition-shadow group">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide">Distance</p>
                <p class="text-3xl font-bold text-slate-900 dark:text-white mt-1">{{ number_format($totalDistance, 0) }}</p>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">km traveled total</p>
            </div>
            <div class="w-10 h-10 bg-amber-100 dark:bg-amber-900/30 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                <svg class="w-5 h-5 text-amber-600 dark:text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
            </div>
        </div>
    </div>
</div>

{{-- ─── Active Drivers + Activity Feed ─────────────────────────── --}}
<div class="grid lg:grid-cols-3 gap-6">

    {{-- Active Drivers List --}}
    <div class="lg:col-span-2 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 dark:border-slate-800">
            <div>
                <h2 class="font-semibold text-slate-900 dark:text-white">Active Drivers</h2>
                <p class="text-xs text-slate-500">Currently online &amp; moving</p>
            </div>
            <a href="{{ route('admin.map') }}" class="text-xs font-medium text-indigo-600 dark:text-indigo-400 hover:underline">View Map →</a>
        </div>

        @if($activeDriversList->isEmpty())
            <div class="px-6 py-12 text-center">
                <div class="w-12 h-12 bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <p class="text-slate-500 dark:text-slate-400 text-sm">No drivers online right now</p>
            </div>
        @else
            <div class="divide-y divide-slate-100 dark:divide-slate-800">
                @foreach($activeDriversList as $driver)
                <div class="flex items-center gap-4 px-6 py-4 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                    <div class="relative shrink-0">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-sm font-bold">
                            {{ strtoupper(substr($driver->user->name, 0, 2)) }}
                        </div>
                        <div class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 rounded-full border-2 border-white dark:border-slate-900 {{ $driver->status === 'moving' ? 'bg-amber-400' : 'bg-emerald-400' }}"></div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-slate-900 dark:text-white truncate">{{ $driver->user->name }}</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400">{{ $driver->vehicle_plate }} · {{ $driver->vehicle_model }}</p>
                    </div>
                    <div class="text-right shrink-0">
                        <p class="text-sm font-bold text-slate-900 dark:text-white">{{ round($driver->current_speed) }} <span class="text-xs font-normal text-slate-500">km/h</span></p>
                        <p class="text-xs text-slate-500">{{ $driver->last_seen_at?->diffForHumans() }}</p>
                    </div>
                    <a href="{{ route('admin.drivers.show', $driver) }}" class="shrink-0 text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Activity Feed --}}
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800">
        <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800">
            <h2 class="font-semibold text-slate-900 dark:text-white">Activity Feed</h2>
            <p class="text-xs text-slate-500">Recent driver events</p>
        </div>
        <div class="divide-y divide-slate-100 dark:divide-slate-800 max-h-96 overflow-y-auto">
            @forelse($recentActivity as $log)
            @php
                $icons = [
                    'status_change' => ['icon' => '🔄', 'color' => 'bg-blue-100 dark:bg-blue-900/20'],
                    'sos'           => ['icon' => '🚨', 'color' => 'bg-rose-100 dark:bg-rose-900/20'],
                    'geofence_enter'=> ['icon' => '📍', 'color' => 'bg-amber-100 dark:bg-amber-900/20'],
                    'geofence_exit' => ['icon' => '📤', 'color' => 'bg-orange-100 dark:bg-orange-900/20'],
                    'login'         => ['icon' => '🟢', 'color' => 'bg-emerald-100 dark:bg-emerald-900/20'],
                    'logout'        => ['icon' => '🔴', 'color' => 'bg-slate-100 dark:bg-slate-800'],
                ];
                $info = $icons[$log->event_type] ?? ['icon' => '📌', 'color' => 'bg-slate-100 dark:bg-slate-800'];
            @endphp
            <div class="flex items-start gap-3 px-5 py-3 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                <div class="w-8 h-8 rounded-lg {{ $info['color'] }} flex items-center justify-center text-sm shrink-0 mt-0.5">{{ $info['icon'] }}</div>
                <div class="flex-1 min-w-0">
                    <p class="text-xs font-medium text-slate-900 dark:text-white truncate">{{ $log->driver->user->name ?? 'Unknown' }}</p>
                    <p class="text-xs text-slate-500 capitalize">{{ str_replace('_', ' ', $log->event_type) }}</p>
                    <p class="text-[10px] text-slate-400 mt-0.5">{{ $log->created_at->diffForHumans() }}</p>
                </div>
            </div>
            @empty
            <div class="px-6 py-8 text-center text-slate-400 text-sm">No recent activity</div>
            @endforelse
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Real-time notification badge updates via Echo
    @if(isset($notifications) && $notifications->count() > 0)
        @foreach($notifications as $notif)
            showToast(@json($notif->data['message'] ?? 'New notification'), '{{ $notif->data['type'] === 'sos_alert' ? 'sos' : 'info' }}');
        @endforeach
        fetch('{{ route('admin.notifications.read') }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content }
        });
    @endif
</script>
@endpush
