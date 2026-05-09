@extends('layouts.driver')

@section('driver-content')
<div class="p-4 space-y-4">

    {{-- Profile Header --}}
    <div class="bg-gradient-to-br from-indigo-600 to-purple-700 rounded-2xl p-6 text-white">
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-2xl bg-white/20 backdrop-blur flex items-center justify-center text-2xl font-bold">
                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
            </div>
            <div>
                <h1 class="text-xl font-bold">{{ auth()->user()->name }}</h1>
                <p class="text-indigo-200 text-sm">{{ $driver?->employee_id ?? 'Driver' }}</p>
                <div class="flex items-center gap-1.5 mt-1">
                    <div class="w-2 h-2 rounded-full {{ $driver?->status === 'online' || $driver?->status === 'moving' ? 'bg-emerald-400 animate-pulse' : 'bg-slate-400' }}"></div>
                    <span class="text-xs text-indigo-200">{{ ucfirst($driver?->status ?? 'offline') }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Edit Profile --}}
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5">
        <h2 class="font-semibold text-slate-900 dark:text-white mb-4">Edit Profile</h2>
        <form method="POST" action="{{ route('driver.profile.update') }}" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="text-xs font-medium text-slate-500 block mb-1.5">Full Name</label>
                <input type="text" name="name" value="{{ auth()->user()->name }}" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <label class="text-xs font-medium text-slate-500 block mb-1.5">Phone</label>
                <input type="text" name="phone" value="{{ $driver?->phone }}" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <button type="submit" class="w-full py-3 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold rounded-xl transition-colors">Save Changes</button>
        </form>
    </div>

    {{-- Vehicle Info --}}
    @if($driver)
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5">
        <h2 class="font-semibold text-slate-900 dark:text-white mb-4">Vehicle</h2>
        <div class="space-y-3">
            @foreach([
                ['Plate',   $driver->vehicle_plate],
                ['Model',   $driver->vehicle_model],
                ['Type',    ucfirst($driver->vehicle_type)],
                ['Color',   $driver->vehicle_color],
                ['License', $driver->license_number],
            ] as [$label, $value])
            <div class="flex justify-between text-sm">
                <span class="text-slate-500 dark:text-slate-400">{{ $label }}</span>
                <span class="font-medium text-slate-900 dark:text-white">{{ $value ?? '—' }}</span>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Logout --}}
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="w-full py-3 bg-slate-100 dark:bg-slate-800 hover:bg-rose-50 dark:hover:bg-rose-900/20 text-slate-600 dark:text-slate-400 hover:text-rose-600 dark:hover:text-rose-400 font-medium rounded-2xl transition-colors text-sm">
            Sign Out
        </button>
    </form>
</div>
@endsection
