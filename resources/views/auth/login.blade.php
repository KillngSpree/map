<!DOCTYPE html>
<html lang="en" class="h-full" x-data="themeManager()" :class="{ 'dark': isDark }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login — FleetTrack DTS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-inter bg-slate-950 overflow-hidden">

{{-- Animated background --}}
<div class="absolute inset-0 overflow-hidden pointer-events-none">
    <div class="absolute -top-40 -right-40 w-96 h-96 bg-indigo-600/20 rounded-full blur-3xl animate-pulse"></div>
    <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-purple-600/20 rounded-full blur-3xl animate-pulse" style="animation-delay:1s"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-indigo-900/10 rounded-full blur-3xl"></div>
</div>

<div class="relative h-full flex items-center justify-center p-4">
    <div class="w-full max-w-sm">

        {{-- Logo --}}
        <div class="text-center mb-8">
            <div class="inline-flex w-16 h-16 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl items-center justify-center mb-4 shadow-xl shadow-indigo-500/30">
                <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-white">FleetTrack</h1>
            <p class="text-slate-400 text-sm mt-1">Driver Tracking Management System</p>
        </div>

        {{-- Login Card --}}
        <div class="bg-slate-900/80 backdrop-blur-xl border border-slate-800 rounded-2xl p-8 shadow-2xl shadow-black/50">
            <h2 class="text-lg font-semibold text-white mb-6">Sign in to your account</h2>

            @if($errors->any())
                <div class="mb-4 px-4 py-3 bg-rose-500/10 border border-rose-500/30 rounded-xl text-rose-400 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}" id="login-form">
                @csrf

                {{-- Role Tabs --}}
                <div class="flex bg-slate-800 rounded-xl p-1 mb-6">
                    <button type="button" id="tab-admin"
                        class="flex-1 py-2 rounded-lg text-sm font-medium transition-all bg-indigo-600 text-white shadow">
                        Admin
                    </button>
                    <button type="button" id="tab-driver"
                        class="flex-1 py-2 rounded-lg text-sm font-medium transition-all text-slate-400 hover:text-white">
                        Driver
                    </button>
                </div>

                {{-- Email --}}
                <div class="mb-4">
                    <label class="block text-xs font-medium text-slate-400 mb-1.5">Email Address</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required autocomplete="email"
                        placeholder="Enter your email"
                        class="w-full px-4 py-3 bg-slate-800 border border-slate-700 rounded-xl text-white text-sm placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all">
                </div>

                {{-- Password --}}
                <div class="mb-6">
                    <label class="block text-xs font-medium text-slate-400 mb-1.5">Password</label>
                    <div class="relative">
                        <input type="password" name="password" id="password" required autocomplete="current-password"
                            placeholder="Enter your password"
                            class="w-full px-4 py-3 bg-slate-800 border border-slate-700 rounded-xl text-white text-sm placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all pr-11">
                        <button type="button" id="toggle-pwd" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-500 hover:text-slate-300">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- Remember Me --}}
                <div class="flex items-center justify-between mb-6">
                    <label class="flex items-center gap-2 text-sm text-slate-400 cursor-pointer select-none">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-600 bg-slate-800 text-indigo-600 focus:ring-indigo-500">
                        Remember me
                    </label>
                </div>

                <button type="submit" id="login-btn"
                    class="w-full py-3 bg-gradient-to-r from-indigo-600 to-indigo-500 hover:from-indigo-500 hover:to-indigo-400 text-white font-semibold rounded-xl transition-all duration-200 shadow-lg shadow-indigo-600/30 active:scale-[0.98] flex items-center justify-center gap-2">
                    <span id="btn-text">Sign In</span>
                    <svg id="btn-spinner" class="hidden w-5 h-5 animate-spin" viewBox="0 0 24 24" fill="none">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                    </svg>
                </button>
            </form>

            {{-- Demo Credentials --}}
            <div class="mt-6 pt-5 border-t border-slate-800">
                <p class="text-xs text-slate-500 font-medium mb-3">Demo credentials:</p>
                <div class="grid grid-cols-2 gap-2">
                    <button onclick="fillCreds('admin@driver-tracking.test','admin123')"
                        class="px-3 py-2 bg-slate-800 hover:bg-slate-700 rounded-lg text-xs text-slate-400 hover:text-white transition-all text-left">
                        <span class="block font-semibold text-indigo-400">Admin</span>
                        admin / admin123
                    </button>
                    <button onclick="fillCreds('juan@driver-tracking.test','driver123')"
                        class="px-3 py-2 bg-slate-800 hover:bg-slate-700 rounded-lg text-xs text-slate-400 hover:text-white transition-all text-left">
                        <span class="block font-semibold text-emerald-400">Driver</span>
                        juan / driver123
                    </button>
                </div>
            </div>
        </div>

        <p class="text-center text-xs text-slate-600 mt-6">FleetTrack DTS &copy; {{ date('Y') }}</p>
    </div>
</div>

<script>
    // Role tab switching
    const tabAdmin  = document.getElementById('tab-admin');
    const tabDriver = document.getElementById('tab-driver');
    const emailInput = document.getElementById('email');

    function activateTab(active, inactive) {
        active.classList.add('bg-indigo-600', 'text-white', 'shadow');
        active.classList.remove('text-slate-400');
        inactive.classList.remove('bg-indigo-600', 'text-white', 'shadow');
        inactive.classList.add('text-slate-400');
    }

    tabAdmin.addEventListener('click', () => activateTab(tabAdmin, tabDriver));
    tabDriver.addEventListener('click', () => activateTab(tabDriver, tabAdmin));

    // Password toggle
    document.getElementById('toggle-pwd').addEventListener('click', function () {
        const pwd = document.getElementById('password');
        pwd.type = pwd.type === 'password' ? 'text' : 'password';
    });

    // Loading state on submit
    document.getElementById('login-form').addEventListener('submit', function () {
        document.getElementById('btn-text').textContent = 'Signing in...';
        document.getElementById('btn-spinner').classList.remove('hidden');
        document.getElementById('login-btn').disabled = true;
    });

    // Fill demo credentials
    function fillCreds(email, password) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = password;
    }

    // Theme on login page
    function themeManager() {
        return {
            isDark: true,
            toggle() { this.isDark = !this.isDark; }
        };
    }
</script>
</body>
</html>
