@extends('layouts.driver')

@section('driver-content')
<div class="p-4 space-y-4">

    <div class="flex items-center justify-between">
        <h1 class="text-lg font-bold text-slate-900 dark:text-white">My Trips</h1>
        <span class="text-xs text-slate-500">{{ $trips->total() }} total</span>
    </div>

    @if($trips->isEmpty())
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-12 text-center">
        <div class="w-14 h-14 bg-slate-100 dark:bg-slate-800 rounded-2xl flex items-center justify-center mx-auto mb-4 text-2xl">🗺️</div>
        <p class="font-medium text-slate-900 dark:text-white">No trips yet</p>
        <p class="text-sm text-slate-500 mt-1">Start GPS tracking to begin recording trips</p>
        <a href="{{ route('driver.map') }}" class="mt-4 inline-block px-6 py-2.5 bg-indigo-600 text-white text-sm font-medium rounded-xl hover:bg-indigo-500 transition-colors">Start Tracking</a>
    </div>
    @else

    {{-- Trip Cards --}}
    <div class="space-y-3">
        @foreach($trips as $trip)
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-4">
            <div class="flex items-start justify-between mb-3">
                <div>
                    <p class="font-mono text-xs text-indigo-600 dark:text-indigo-400">{{ $trip->trip_code }}</p>
                    <p class="text-xs text-slate-500 mt-0.5">{{ $trip->started_at->format('M d, Y · H:i') }}</p>
                </div>
                <span class="px-2 py-0.5 rounded-full text-xs font-medium
                    {{ $trip->status === 'active' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/20 dark:text-emerald-400' :
                       ($trip->status === 'completed' ? 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400' :
                       'bg-rose-100 text-rose-700') }}">
                    {{ ucfirst($trip->status) }}
                </span>
            </div>
            <div class="grid grid-cols-3 gap-3">
                <div class="bg-slate-50 dark:bg-slate-800 rounded-xl p-3 text-center">
                    <p class="text-lg font-bold text-slate-900 dark:text-white">{{ round($trip->total_distance, 1) }}</p>
                    <p class="text-[10px] text-slate-500 uppercase tracking-wide">km</p>
                </div>
                <div class="bg-slate-50 dark:bg-slate-800 rounded-xl p-3 text-center">
                    <p class="text-lg font-bold text-slate-900 dark:text-white">{{ round($trip->max_speed) }}</p>
                    <p class="text-[10px] text-slate-500 uppercase tracking-wide">max km/h</p>
                </div>
                <div class="bg-slate-50 dark:bg-slate-800 rounded-xl p-3 text-center">
                    <p class="text-lg font-bold text-slate-900 dark:text-white font-mono text-sm">{{ $trip->duration_formatted }}</p>
                    <p class="text-[10px] text-slate-500 uppercase tracking-wide">duration</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    @if($trips->hasPages())
    <div class="mt-4">{{ $trips->links() }}</div>
    @endif
    @endif
</div>
@endsection
