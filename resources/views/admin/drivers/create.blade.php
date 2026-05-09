@extends('layouts.admin')

@section('title', 'Add Driver')
@section('page-title', 'Add New Driver')

@section('header-actions')
    <a href="{{ route('admin.drivers.index') }}" class="flex items-center gap-1.5 text-sm text-slate-500 hover:text-slate-900 dark:hover:text-white">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
        Back
    </a>
@endsection

@section('content-inner')
<div class="max-w-2xl mx-auto">
    <form method="POST" action="{{ route('admin.drivers.store') }}" class="space-y-6">
        @csrf

        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 space-y-4">
            <h3 class="font-semibold text-slate-900 dark:text-white border-b border-slate-100 dark:border-slate-800 pb-3">Account Information</h3>
            <div class="grid sm:grid-cols-2 gap-4">
                @foreach([['name','Full Name','text'],['email','Email Address','email'],['password','Password','password'],['phone','Phone Number','text']] as [$field,$label,$type])
                <div class="{{ $field === 'name' || $field === 'email' ? '' : '' }}">
                    <label class="block text-xs font-medium text-slate-500 dark:text-slate-400 mb-1.5">{{ $label }}</label>
                    <input type="{{ $type }}" name="{{ $field }}" value="{{ $field !== 'password' ? old($field) : '' }}"
                        class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 @error($field) border-rose-500 @enderror">
                    @error($field)<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
                </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 space-y-4">
            <h3 class="font-semibold text-slate-900 dark:text-white border-b border-slate-100 dark:border-slate-800 pb-3">Vehicle Information</h3>
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-slate-500 dark:text-slate-400 mb-1.5">License Plate</label>
                    <input type="text" name="vehicle_plate" value="{{ old('vehicle_plate') }}" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-500 dark:text-slate-400 mb-1.5">Vehicle Type</label>
                    <select name="vehicle_type" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        @foreach(['sedan','van','truck','motorcycle'] as $type)
                        <option value="{{ $type }}" {{ old('vehicle_type') === $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-500 dark:text-slate-400 mb-1.5">Vehicle Model</label>
                    <input type="text" name="vehicle_model" value="{{ old('vehicle_model') }}" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-500 dark:text-slate-400 mb-1.5">Vehicle Color</label>
                    <input type="text" name="vehicle_color" value="{{ old('vehicle_color') }}" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-medium text-slate-500 dark:text-slate-400 mb-1.5">License Number</label>
                    <input type="text" name="license_number" value="{{ old('license_number') }}" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="flex-1 py-3 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold rounded-xl transition-colors shadow-lg shadow-indigo-600/20">Create Driver</button>
            <a href="{{ route('admin.drivers.index') }}" class="px-6 py-3 bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 font-medium rounded-xl hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">Cancel</a>
        </div>
    </form>
</div>
@endsection
