@extends('layouts.app')

@section('content')
<div x-data="themeManager()" :class="{ 'dark': isDark }" class="flex h-screen overflow-hidden">
    <main class="flex-1 flex flex-col overflow-hidden pt-14 lg:pt-0">
        <header class="fixed top-0 left-0 right-0 z-50 h-14 bg-slate-900 flex items-center justify-between px-4 lg:hidden">
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 bg-indigo-600 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                </div>
                <span class="text-white font-bold text-sm">FleetTrack Driver</span>
            </div>
            <div class="flex items-center gap-3">
                <div id="gps-status-dot" class="w-2 h-2 rounded-full bg-slate-600 transition-colors"></div>
                <button @click="toggle()" class="text-slate-400 hover:text-white">
                    <svg x-show="!isDark" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                    <svg x-show="isDark" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </button>
            </div>
        </header>
        <div class="flex-1 overflow-y-auto bg-slate-50 dark:bg-slate-950 pb-20">
            @if(session('success'))
                <div class="mx-4 mt-4 px-4 py-3 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 rounded-xl text-emerald-700 dark:text-emerald-400 text-sm">{{ session('success') }}</div>
            @endif
            @yield('driver-content')
        </div>
    </main>
    <nav class="fixed bottom-0 left-0 right-0 bg-slate-900 border-t border-slate-800 flex z-50 lg:hidden">
        @php
            $driverNav = [
                ['route'=>'driver.map',     'label'=>'Track',   'path'=>'M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7'],
                ['route'=>'driver.trips',   'label'=>'Trips',   'path'=>'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
                ['route'=>'driver.profile', 'label'=>'Profile', 'path'=>'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
            ];
        @endphp
        @foreach($driverNav as $item)
            @php $active = request()->routeIs($item['route']); @endphp
            <a href="{{ route($item['route']) }}" class="flex-1 flex flex-col items-center justify-center py-3 gap-1 text-xs font-medium transition-colors {{ $active ? 'text-indigo-400' : 'text-slate-500 hover:text-slate-300' }}">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['path'] }}"/></svg>
                {{ $item['label'] }}
            </a>
        @endforeach
        <button id="sos-nav-btn" class="flex-1 flex flex-col items-center justify-center py-3 gap-1 text-xs font-bold text-rose-400 hover:text-rose-300 active:scale-95 transition-all">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            SOS
        </button>
        <form method="POST" action="{{ route('logout') }}" class="flex-1">
            @csrf
            <button type="submit" class="w-full h-full flex flex-col items-center justify-center py-3 gap-1 text-xs font-medium text-slate-500 hover:text-slate-300">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                Logout
            </button>
        </form>
    </nav>
</div>
@endsection
