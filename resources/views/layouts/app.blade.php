<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full" x-data="themeManager()" :class="{ 'dark': isDark }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Driver Tracking Management System — Real-time fleet tracking powered by GPS">
    <title>@yield('title', 'Driver Tracking') — DTS</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

    <!-- Tailwind + App CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('head')
</head>
<body class="h-full bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 font-inter transition-colors duration-300">

    @yield('content')

    <!-- Toast Notification Container -->
    <div id="toast-container" class="fixed top-4 right-4 z-[9999] flex flex-col gap-2 pointer-events-none"></div>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <!-- Alpine.js Theme Manager -->
    <script>
        function themeManager() {
            return {
                isDark: localStorage.getItem('theme') === 'dark' ||
                    (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches),
                toggle() {
                    this.isDark = !this.isDark;
                    localStorage.setItem('theme', this.isDark ? 'dark' : 'light');
                }
            };
        }

        // Global toast function
        function showToast(message, type = 'info', duration = 4000) {
            const container = document.getElementById('toast-container');
            const colors = {
                info:    'bg-indigo-600',
                success: 'bg-emerald-600',
                warning: 'bg-amber-500',
                error:   'bg-rose-600',
                sos:     'bg-rose-700 animate-pulse',
            };
            const toast = document.createElement('div');
            toast.className = `pointer-events-auto px-4 py-3 rounded-xl text-white text-sm font-medium shadow-lg shadow-black/20 flex items-center gap-3 transform translate-x-full transition-transform duration-300 ${colors[type] || colors.info}`;
            toast.innerHTML = `<span class="flex-1">${message}</span><button onclick="this.parentElement.remove()" class="opacity-70 hover:opacity-100 text-lg leading-none">×</button>`;
            container.appendChild(toast);
            setTimeout(() => toast.classList.remove('translate-x-full'), 10);
            setTimeout(() => {
                toast.classList.add('translate-x-full');
                setTimeout(() => toast.remove(), 300);
            }, duration);
        }
    </script>

    @stack('scripts')
</body>
</html>
