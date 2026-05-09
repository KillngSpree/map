@extends('layouts.admin')

@section('title', 'Live Map')
@section('page-title', 'Live Tracking Map')
@section('page-subtitle', 'Real-time driver positions')

@section('header-actions')
    <div class="flex items-center gap-2">
        <div class="w-2 h-2 bg-emerald-400 rounded-full animate-pulse"></div>
        <span class="text-xs text-emerald-600 dark:text-emerald-400 font-medium">Live</span>
        <span class="text-xs text-slate-400 ml-2">Drivers: <span>{{ count($drivers) }}</span></span>
    </div>
@endsection

@section('content-inner')
    <div id="app" 
         data-drivers="{{ json_encode($drivers) }}" 
         data-geofences="{{ json_encode($geofences) }}">
    </div>
@endsection

@push('scripts')
    @viteReactRefresh
    @vite('resources/js/app.jsx')
@endpush
