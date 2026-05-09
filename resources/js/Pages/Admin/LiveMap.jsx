import React, { useState, useEffect, useRef } from 'react';
import { MapContainer, TileLayer, Marker, Popup, Circle, Polyline, useMap } from 'react-leaflet';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

// Fix Leaflet marker icon issues in React
delete L.Icon.Default.prototype._getIconUrl;
L.Icon.Default.mergeOptions({
    iconRetinaUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon-2x.png',
    iconUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png',
    shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
});

const LiveMap = ({ initialDrivers, initialGeofences }) => {
    const [drivers, setDrivers] = useState(initialDrivers);
    const [searchTerm, setSearchTerm] = useState('');
    const [filter, setFilter] = useState('all');
    const [selectedDriver, setSelectedDriver] = useState(null);

    useEffect(() => {
        // Initialize Laravel Echo for real-time updates
        if (window.Echo) {
            window.Echo.join('drivers')
                .listen('.location.updated', (data) => {
                    setDrivers(prev => prev.map(d => 
                        d.id === data.driver_id ? { ...d, ...data, status: data.status } : d
                    ));
                })
                .listen('.driver.status', (data) => {
                    setDrivers(prev => prev.map(d => 
                        d.id === data.driver_id ? { ...d, status: data.status, sos_active: data.sos_active } : d
                    ));
                });
        }
    }, []);

    const filteredDrivers = drivers.filter(d => {
        const matchesSearch = d.name.toLowerCase().includes(searchTerm.toLowerCase()) || 
                             (d.vehicle?.plate || '').toLowerCase().includes(searchTerm.toLowerCase());
        const matchesFilter = filter === 'all' || d.status === filter;
        return matchesSearch && matchesFilter;
    });

    const createIcon = (status, sos = false) => {
        const colors = { online: '#10b981', moving: '#f59e0b', offline: '#64748b' };
        const color = sos ? '#ef4444' : (colors[status] || '#6366f1');
        const pulse = (status === 'online' || status === 'moving') && !sos;

        return L.divIcon({
            className: '',
            iconSize: [36, 36],
            iconAnchor: [18, 36],
            popupAnchor: [0, -36],
            html: `
                <div style="position:relative;width:36px;height:36px;">
                    ${pulse ? `<div style="position:absolute;inset:0;border-radius:50%;background:${color};opacity:0.3;animation:ping 1.5s cubic-bezier(0,0,0.2,1) infinite;"></div>` : ''}
                    <div style="width:36px;height:36px;border-radius:50%;background:${color};border:3px solid white;box-shadow:0 4px 12px rgba(0,0,0,0.3);display:flex;align-items:center;justify-content:center;">
                        ${sos ? '<span style="font-size:14px;">🚨</span>' :
                          status === 'moving' ? '<span style="font-size:14px;">🚗</span>' :
                          status === 'online' ? '<span style="font-size:14px;">👤</span>' :
                                               '<span style="font-size:14px;">💤</span>'}
                    </div>
                </div>`,
        });
    };

    return (
        <div className="flex gap-4 h-[calc(100vh-9rem)] -m-6 bg-slate-50 dark:bg-slate-950">
            {/* Sidebar */}
            <div className="w-72 bg-white dark:bg-slate-900 border-r border-slate-200 dark:border-slate-800 flex flex-col shrink-0">
                <div className="p-4 border-b border-slate-100 dark:border-slate-800 space-y-3">
                    <input 
                        type="text" 
                        placeholder="Search drivers..." 
                        className="w-full px-4 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm"
                        value={searchTerm}
                        onChange={(e) => setSearchTerm(e.target.value)}
                    />
                    <div className="flex gap-2">
                        {['all', 'online', 'moving', 'offline'].map(f => (
                            <button 
                                key={f}
                                className={`flex-1 py-1.5 rounded-lg text-xs font-medium transition-all ${filter === f ? 'bg-indigo-600 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-500'}`}
                                onClick={() => setFilter(f)}
                            >
                                {f.charAt(0).toUpperCase() + f.slice(1)}
                            </button>
                        ))}
                    </div>
                </div>
                <div className="flex-1 overflow-y-auto divide-y divide-slate-100 dark:divide-slate-800">
                    {filteredDrivers.map(d => (
                        <div 
                            key={d.id} 
                            className="flex items-center gap-3 px-4 py-3 hover:bg-slate-50 dark:hover:bg-slate-800/50 cursor-pointer"
                            onClick={() => setSelectedDriver(d)}
                        >
                            <div className="relative shrink-0">
                                <div className="w-9 h-9 rounded-full bg-indigo-500 flex items-center justify-center text-white text-xs font-bold">
                                    {d.name.substring(0, 2).toUpperCase()}
                                </div>
                                <div className={`absolute -bottom-0.5 -right-0.5 w-3 h-3 rounded-full border-2 border-white dark:border-slate-900 ${d.status === 'online' ? 'bg-emerald-400' : 'bg-slate-400'}`}></div>
                            </div>
                            <div className="flex-1 min-w-0">
                                <p className="text-sm font-semibold text-slate-900 dark:text-white truncate">{d.name}</p>
                                <p className="text-xs text-slate-500 truncate">{d.vehicle?.plate || 'No plate'}</p>
                            </div>
                        </div>
                    ))}
                </div>
            </div>

            {/* Map */}
            <div className="flex-1 relative">
                <MapContainer center={[14.5995, 120.9842]} zoom={12} style={{ height: '100%', width: '100%' }}>
                    <TileLayer url="https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png" />
                    {drivers.map(d => d.latitude && (
                        <Marker 
                            key={d.id} 
                            position={[d.latitude, d.longitude]} 
                            icon={createIcon(d.status, d.sos_active)}
                        >
                            <Popup>
                                <div className="p-1">
                                    <h3 className="font-bold">{d.name}</h3>
                                    <p className="text-xs">{d.vehicle?.plate}</p>
                                    <p className="text-xs text-slate-500">Status: {d.status}</p>
                                </div>
                            </Popup>
                        </Marker>
                    ))}
                    {initialGeofences.map(g => (
                        <Circle 
                            key={g.id} 
                            center={[g.latitude, g.longitude]} 
                            radius={g.radius}
                            pathOptions={{ color: g.color || '#6366f1', fillColor: g.color || '#6366f1', fillOpacity: 0.1 }}
                        />
                    ))}
                    <MapController selectedDriver={selectedDriver} />
                </MapContainer>
            </div>
            
            <style>{`
                @keyframes ping { 0%{transform:scale(1);opacity:0.8} 100%{transform:scale(2.5);opacity:0} }
            `}</style>
        </div>
    );
};

const MapController = ({ selectedDriver }) => {
    const map = useMap();
    useEffect(() => {
        if (selectedDriver && selectedDriver.latitude) {
            map.flyTo([selectedDriver.latitude, selectedDriver.longitude], 16);
        }
    }, [selectedDriver, map]);
    return null;
};

export default LiveMap;
