@extends('layouts.driver')

@section('driver-content')
<div class="relative h-[calc(100vh-7rem)]" x-data="driverTracking(@json(auth()->user()?->createToken('map-view')?->plainTextToken ?? ''))">

    {{-- GPS Toggle Banner --}}
    <div class="absolute top-0 left-0 right-0 z-[1000] p-3">
        <div class="bg-slate-900/90 backdrop-blur-lg rounded-2xl px-4 py-3 flex items-center gap-3 shadow-xl border border-slate-800">
            {{-- Status indicator --}}
            <div class="flex items-center gap-2 flex-1 min-w-0">
                <div id="gps-dot" class="w-2.5 h-2.5 rounded-full bg-slate-600 transition-colors shrink-0"></div>
                <div class="min-w-0">
                    <p class="text-xs font-semibold text-white" id="gps-status-text">GPS Tracking Off</p>
                    <p class="text-[10px] text-slate-400 font-mono" id="gps-coords">---, ---</p>
                </div>
            </div>

            {{-- Speed badge --}}
            <div class="text-right shrink-0">
                <p class="text-xl font-bold text-white font-mono" id="gps-speed">0</p>
                <p class="text-[10px] text-slate-400">km/h</p>
            </div>

            {{-- Toggle Button --}}
            <button id="gps-toggle"
                class="shrink-0 px-4 py-2 rounded-xl text-xs font-bold transition-all duration-300 bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-600/30">
                Start GPS
            </button>
        </div>
    </div>

    {{-- Map --}}
    <div id="driver-map" class="w-full h-full"></div>

    {{-- SOS Floating Button --}}
    <button id="sos-btn"
        class="absolute bottom-6 right-4 z-[1000] w-16 h-16 rounded-full bg-rose-600 hover:bg-rose-500 active:scale-95 text-white font-bold text-sm shadow-2xl shadow-rose-600/50 flex flex-col items-center justify-center gap-0.5 border-4 border-rose-400/40 transition-all duration-200">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        SOS
    </button>

    {{-- SOS Confirmation Modal --}}
    <div id="sos-modal" class="hidden fixed inset-0 z-[2000] flex items-end justify-center p-4">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" id="sos-backdrop"></div>
        <div class="relative bg-slate-900 border border-rose-500/50 rounded-2xl p-6 w-full max-w-sm shadow-2xl">
            <div class="w-14 h-14 bg-rose-500/20 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-7 h-7 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
            <h3 class="text-lg font-bold text-white text-center mb-1">Send SOS Alert?</h3>
            <p class="text-sm text-slate-400 text-center mb-5">This will immediately notify all admins with your current location.</p>
            <div class="flex gap-3">
                <button id="sos-cancel-btn" class="flex-1 py-3 bg-slate-800 hover:bg-slate-700 text-slate-300 font-semibold rounded-xl transition-colors">Cancel</button>
                <button id="sos-confirm-btn" class="flex-1 py-3 bg-rose-600 hover:bg-rose-500 text-white font-bold rounded-xl transition-colors">🚨 Send SOS</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function driverTracking(apiToken) {
    return {
        // ── State ────────────────────────────────────────────────
        tracking:    false,
        watchId:     null,
        apiToken:    apiToken,
        map:         null,
        marker:      null,
        pathLine:    null,
        pathPoints:  [],
        currentLat:  null,
        currentLng:  null,
        sosActive:   false,

        // ── Init ─────────────────────────────────────────────────
        init() {
            this.initMap();
            this.initSOS();
            document.getElementById('gps-toggle').addEventListener('click', () => this.toggleTracking());
            document.getElementById('sos-nav-btn')?.addEventListener('click', () => this.showSOS());
        },

        initMap() {
            this.map = L.map('driver-map', { zoomControl: false })
                .setView([14.5995, 120.9842], 14);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap', maxZoom: 19,
            }).addTo(this.map);
            L.control.zoom({ position: 'bottomleft' }).addTo(this.map);
        },

        // ── GPS Toggle ────────────────────────────────────────────
        toggleTracking() {
            this.tracking ? this.stopTracking() : this.startTracking();
        },

        startTracking() {
            if (!navigator.geolocation) {
                showToast('Geolocation not supported by this browser.', 'error');
                return;
            }
            this.tracking = true;
            this.setOnline();

            this.watchId = navigator.geolocation.watchPosition(
                pos => this.onPosition(pos),
                err => this.onGPSError(err),
                { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
            );

            document.getElementById('gps-toggle').textContent = 'Stop GPS';
            document.getElementById('gps-toggle').className = 'shrink-0 px-4 py-2 rounded-xl text-xs font-bold transition-all duration-300 bg-rose-600 hover:bg-rose-500 text-white shadow-lg shadow-rose-600/30';
            document.getElementById('gps-status-text').textContent = 'GPS Active — Transmitting';
            document.getElementById('gps-dot').className = 'w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse transition-colors shrink-0';
            document.getElementById('gps-status-dot').className = 'w-2 h-2 rounded-full bg-emerald-400 animate-pulse';
            showToast('GPS tracking started. Broadcasting location...', 'success');
        },

        stopTracking() {
            if (this.watchId !== null) {
                navigator.geolocation.clearWatch(this.watchId);
                this.watchId = null;
            }
            this.tracking = false;
            this.setOffline();

            document.getElementById('gps-toggle').textContent = 'Start GPS';
            document.getElementById('gps-toggle').className = 'shrink-0 px-4 py-2 rounded-xl text-xs font-bold transition-all duration-300 bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-600/30';
            document.getElementById('gps-status-text').textContent = 'GPS Tracking Off';
            document.getElementById('gps-dot').className = 'w-2.5 h-2.5 rounded-full bg-slate-600 transition-colors shrink-0';
            document.getElementById('gps-status-dot').className = 'w-2 h-2 rounded-full bg-slate-600';
            showToast('GPS tracking stopped.', 'info');
        },

        // ── Position Update ───────────────────────────────────────
        onPosition(pos) {
            const { latitude, longitude, speed, heading, accuracy, altitude } = pos.coords;
            this.currentLat = latitude;
            this.currentLng = longitude;
            const speedKmh = speed ? speed * 3.6 : 0;

            // Update UI
            document.getElementById('gps-coords').textContent = `${latitude.toFixed(5)}, ${longitude.toFixed(5)}`;
            document.getElementById('gps-speed').textContent = Math.round(speedKmh);

            // Update map marker
            const latlng = [latitude, longitude];
            if (!this.marker) {
                this.marker = L.marker(latlng, { icon: this.createDriverIcon() }).addTo(this.map);
            } else {
                this.marker.setLatLng(latlng);
            }
            this.map.panTo(latlng);

            // Update path
            this.pathPoints.push(latlng);
            if (this.pathLine) {
                this.pathLine.setLatLngs(this.pathPoints);
            } else {
                this.pathLine = L.polyline(this.pathPoints, { color:'#6366f1', weight:3, opacity:0.7 }).addTo(this.map);
            }

            // Send to server
            this.pushLocation({ latitude, longitude, speed: speedKmh, heading: heading || 0, accuracy: accuracy || 0, altitude });
        },

        onGPSError(err) {
            showToast(`GPS Error: ${err.message}`, 'error');
        },

        // ── API Calls ─────────────────────────────────────────────
        async pushLocation(data) {
            try {
                const resp = await fetch('/api/locations', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Authorization': `Bearer ${this.apiToken}`,
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    },
                    body: JSON.stringify(data),
                });
                if (!resp.ok) throw new Error('Server error');
            } catch (e) {
                document.getElementById('gps-status-text').textContent = '⚠ Connection lost — retrying...';
            }
        },

        async setOnline() {
            await fetch('/api/driver/status', {
                method: 'POST',
                headers: { 'Content-Type':'application/json', 'Authorization':`Bearer ${this.apiToken}`, 'Accept':'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
                body: JSON.stringify({ status: 'online' }),
            });
        },

        async setOffline() {
            await fetch('/api/driver/status', {
                method: 'POST',
                headers: { 'Content-Type':'application/json', 'Authorization':`Bearer ${this.apiToken}`, 'Accept':'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
                body: JSON.stringify({ status: 'offline' }),
            });
        },

        // ── SOS ───────────────────────────────────────────────────
        initSOS() {
            document.getElementById('sos-btn').addEventListener('click', () => this.showSOS());
            document.getElementById('sos-backdrop').addEventListener('click', () => this.hideSOS());
            document.getElementById('sos-cancel-btn').addEventListener('click', () => this.hideSOS());
            document.getElementById('sos-confirm-btn').addEventListener('click', () => this.sendSOS());
        },

        showSOS() { document.getElementById('sos-modal').classList.remove('hidden'); },
        hideSOS()  { document.getElementById('sos-modal').classList.add('hidden'); },

        async sendSOS() {
            this.hideSOS();
            if (!this.currentLat) {
                showToast('Enable GPS first to send SOS with location.', 'warning');
                return;
            }
            try {
                await fetch('/api/sos', {
                    method: 'POST',
                    headers: { 'Content-Type':'application/json', 'Authorization':`Bearer ${this.apiToken}`, 'Accept':'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
                    body: JSON.stringify({ latitude: this.currentLat, longitude: this.currentLng }),
                });
                document.getElementById('sos-btn').className = document.getElementById('sos-btn').className.replace('bg-rose-600','bg-rose-800');
                showToast('🚨 SOS Alert sent! Help is on the way.', 'sos', 8000);
            } catch (e) {
                showToast('Failed to send SOS. Try again.', 'error');
            }
        },

        createDriverIcon() {
            return L.divIcon({
                className: '',
                iconSize:  [40, 40],
                iconAnchor:[20, 40],
                html: `<div style="width:40px;height:40px;border-radius:50%;background:linear-gradient(135deg,#6366f1,#a855f7);border:3px solid white;box-shadow:0 4px 14px rgba(99,102,241,0.5);display:flex;align-items:center;justify-content:center;font-size:18px;">🚗</div>`,
            });
        },
    };
}
</script>
@endpush
