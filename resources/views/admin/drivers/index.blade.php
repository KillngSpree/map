@extends('layouts.admin')

@section('title', 'Drivers')
@section('page-title', 'Driver Management')
@section('page-subtitle', 'All registered drivers')

@section('header-actions')
    <a href="{{ route('admin.drivers.create') }}"
        class="flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-medium rounded-xl transition-colors shadow-lg shadow-indigo-600/20">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
        Add Driver
    </a>
@endsection

@section('content-inner')

{{-- Search & Filter Bar --}}
<form method="GET" action="{{ route('admin.drivers.index') }}" class="flex flex-wrap gap-3 mb-6">
    <div class="relative flex-1 min-w-48">
        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, plate, email..."
            class="w-full pl-9 pr-4 py-2.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 text-slate-900 dark:text-white placeholder:text-slate-400">
    </div>
    <select name="status" class="px-4 py-2.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl text-sm text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
        <option value="">All Status</option>
        <option value="online"  {{ request('status') === 'online'  ? 'selected' : '' }}>Online</option>
        <option value="moving"  {{ request('status') === 'moving'  ? 'selected' : '' }}>Moving</option>
        <option value="offline" {{ request('status') === 'offline' ? 'selected' : '' }}>Offline</option>
    </select>
    <button type="submit" class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-medium rounded-xl transition-colors">Search</button>
    @if(request()->hasAny(['search','status']))
        <a href="{{ route('admin.drivers.index') }}" class="px-4 py-2.5 bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 text-sm font-medium rounded-xl hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">Clear</a>
    @endif
</form>

{{-- Drivers Table --}}
<div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 dark:bg-slate-800/50 border-b border-slate-200 dark:border-slate-800">
                <tr>
                    <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wide">Driver</th>
                    <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wide">Vehicle</th>
                    <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wide">Status</th>
                    <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wide">Speed</th>
                    <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wide">Last Seen</th>
                    <th class="px-5 py-3.5 text-right text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wide">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse($drivers as $driver)
                <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors group">
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-3">
                            <div class="relative shrink-0">
                                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-xs font-bold">
                                    {{ strtoupper(substr($driver->user->name, 0, 2)) }}
                                </div>
                                <div class="absolute -bottom-0.5 -right-0.5 w-3 h-3 rounded-full border-2 border-white dark:border-slate-900 {{ $driver->status === 'online' ? 'bg-emerald-400' : ($driver->status === 'moving' ? 'bg-amber-400' : 'bg-slate-400') }}"></div>
                            </div>
                            <div>
                                <p class="font-semibold text-slate-900 dark:text-white">{{ $driver->user->name }}</p>
                                <p class="text-xs text-slate-500">{{ $driver->user->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-4">
                        <p class="font-medium text-slate-900 dark:text-white">{{ $driver->vehicle_plate ?? '—' }}</p>
                        <p class="text-xs text-slate-500">{{ $driver->vehicle_model ?? $driver->vehicle_type }}</p>
                    </td>
                    <td class="px-5 py-4">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium {{ $driver->status_badge }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $driver->status === 'online' ? 'bg-emerald-500' : ($driver->status === 'moving' ? 'bg-amber-500 animate-pulse' : 'bg-slate-400') }}"></span>
                            {{ ucfirst($driver->status) }}
                        </span>
                        @if($driver->sos_active)
                            <span class="ml-1 inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-bold bg-rose-100 text-rose-700 dark:bg-rose-900/30 dark:text-rose-400 animate-pulse">🚨 SOS</span>
                        @endif
                    </td>
                    <td class="px-5 py-4 font-mono text-slate-900 dark:text-white">{{ round($driver->current_speed) }} km/h</td>
                    <td class="px-5 py-4 text-slate-500 dark:text-slate-400 text-xs">{{ $driver->last_seen_at?->diffForHumans() ?? 'Never' }}</td>
                    <td class="px-5 py-4">
                        <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                            <a href="{{ route('admin.drivers.show', $driver) }}"
                                class="px-3 py-1.5 bg-slate-100 dark:bg-slate-800 hover:bg-indigo-100 dark:hover:bg-indigo-900/30 text-slate-600 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 rounded-lg text-xs font-medium transition-colors">View</a>
                            <form method="POST" action="{{ route('admin.drivers.destroy', $driver) }}" onsubmit="return confirm('Remove this driver?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 bg-rose-50 dark:bg-rose-900/20 hover:bg-rose-100 dark:hover:bg-rose-900/30 text-rose-600 dark:text-rose-400 rounded-lg text-xs font-medium transition-colors">Remove</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-5 py-12 text-center text-slate-400">
                        <div class="w-12 h-12 bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center mx-auto mb-3">
                            <svg class="w-6 h-6 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        No drivers found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($drivers->hasPages())
    <div class="px-5 py-4 border-t border-slate-100 dark:border-slate-800">
        {{ $drivers->links() }}
    </div>
    @endif
</div>
@endsection
