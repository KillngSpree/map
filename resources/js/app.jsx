import './bootstrap';
import React from 'react';
import { createRoot } from 'react-dom/client';
import LiveMap from './Pages/Admin/LiveMap';
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

window.Echo = new Echo({
    broadcaster:   'reverb',
    key:           import.meta.env.VITE_REVERB_APP_KEY,
    wsHost:        import.meta.env.VITE_REVERB_HOST,
    wsPort:        import.meta.env.VITE_REVERB_PORT ?? 8080,
    wssPort:       import.meta.env.VITE_REVERB_PORT ?? 443,
    forceTLS:      (import.meta.env.VITE_REVERB_SCHEME ?? 'http') === 'https',
    enabledTransports: ['ws', 'wss'],
    disableStats:  true,
});

const rootElement = document.getElementById('app');

if (rootElement) {
    const root = createRoot(rootElement);
    const drivers = JSON.parse(rootElement.dataset.drivers || '[]');
    const geofences = JSON.parse(rootElement.dataset.geofences || '[]');
    
    root.render(
        <LiveMap 
            initialDrivers={drivers} 
            initialGeofences={geofences} 
        />
    );
}
