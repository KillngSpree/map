@extends('layouts.admin')

@section('title', 'Reports')
@section('page-title', 'Trip Reports')
@section('page-subtitle', 'Filter, analyze, and export trip data')

@section('header-actions')
    <a href="{{ request()->fullUrlWithQuery(['export' => 1]) }}" class="flex items-center gap-2 px-4 py-2 bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-medium rounded-xl transition-colors">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
        Export CSV
    </a>
@endsection

@section('content-inner')

{{-- Filters --}}
<form method="GET" action="{{ route('admin.reports.index') }}" class="flex flex-wrap gap-3 mb-6">
    <select name="driver_id" class="px-4 py-2.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl text-sm text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
        <option value="">All Drivers</option>
        @foreach($drivers as $d)
        <option value="{{ $d->id }}" {{ request('driver_id') == $d->id ? 'selected' : '' }}>{{ $d->user->name }}</option>
        @endforeach
    </select>
    <select name="status" class="px-4 py-2.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl text-sm text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
        <option value="">All Status</option>
        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
        <option value="active"    {{ request('status') === 'active'    ? 'selected' : '' }}>Active</option>
        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
    </select>
    <input type="date" name="date_from" value="{{ request('date_from') }}" class="px-4 py-2.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl text-sm text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
    <input type="date" name="date_to"   value="{{ request('date_to') }}"   class="px-4 py-2.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl text-sm text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
    <button type="submit" class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-medium rounded-xl transition-colors">Apply</button>
    @if(request()->hasAny(['driver_id','status','date_from','date_to']))
    <a href="{{ route('admin.reports.index') }}" class="px-4 py-2.5 bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 text-sm font-medium rounded-xl hover:bg-slate-200 transition-colors">Clear</a>
    @endif
</form>

{{-- Summary Stats --}}
<div class="grid grid-cols-3 gap-4 mb-6">
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5">
        <p class="text-xs text-slate-500 uppercase tracking-wide">Total Trips</p>
        <p class="text-2xl font-bold text-slate-900 dark:text-white mt-1">{{ number_format($stats['total']) }}</p>
    </div>
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5">
        <p class="text-xs text-slate-500 uppercase tracking-wide">Total Distance</p>
        <p class="text-2xl font-bold text-slate-900 dark:text-white mt-1">{{ number_format($stats['distance']) }} <span class="text-sm font-normal text-slate-500">km</span></p>
    </div>
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5">
        <p class="text-xs text-slate-500 uppercase tracking-wide">Avg Distance</p>
        <p class="text-2xl font-bold text-slate-900 dark:text-white mt-1">{{ number_format($stats['avg_dist'], 1) }} <span class="text-sm font-normal text-slate-500">km</span></p>
    </div>
</div>

{{-- Trips Table --}}
<div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 dark:bg-slate-800/50 border-b border-slate-200 dark:border-slate-800">
                <tr>
                    @foreach(['Trip Code','Driver','Vehicle','Status','Distance','Max Speed','Duration','Started'] as $h)
                    <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">{{ $h }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse($trips as $trip)
                <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                    <td class="px-5 py-3 font-mono text-xs text-indigo-600 dark:text-indigo-400">{{ $trip->trip_code }}</td>
                    <td class="px-5 py-3 font-medium text-slate-900 dark:text-white">{{ $trip->driver->user->name }}</td>
                    <td class="px-5 py-3 text-slate-500 text-xs">{{ $trip->driver->vehicle_plate }}</td>
                    <td class="px-5 py-3">
                        <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $trip->status === 'active' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/20 dark:text-emerald-400' : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400' }}">{{ ucfirst($trip->status) }}</span>
                    </td>
                    <td class="px-5 py-3 text-slate-900 dark:text-white">{{ round($trip->total_distance, 1) }} km</td>
                    <td class="px-5 py-3 text-slate-900 dark:text-white">{{ round($trip->max_speed) }} km/h</td>
                    <td class="px-5 py-3 font-mono text-xs text-slate-700 dark:text-slate-300">{{ $trip->duration_formatted }}</td>
                    <td class="px-5 py-3 text-xs text-slate-500">{{ $trip->started_at->format('M d, Y H:i') }}</td>
                </tr>
                @empty
                <tr><td colspan="8" class="px-5 py-10 text-center text-slate-400">No trips match the filters</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($trips->hasPages())
    <div class="px-5 py-4 border-t border-slate-100 dark:border-slate-800">{{ $trips->links() }}</div>
    @endif
</div>
@endsection
