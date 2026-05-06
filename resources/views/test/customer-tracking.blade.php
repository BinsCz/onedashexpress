<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Tracking Test - OneDash Express</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-md p-6">
            <h1 class="text-2xl font-bold text-center mb-6">Customer Live Tracking Test</h1>
            
            <div class="space-y-4">
                <!-- Delivery Status -->
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h3 class="font-semibold mb-2">Delivery Status</h3>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">Status:</span>
                        <span id="deliveryStatus" class="font-bold">Out for delivery</span>
                    </div>
                    <div class="flex items-center justify-between mt-2">
                        <span class="text-gray-600">Tracking:</span>
                        <span class="font-mono text-xs">DEL-12345</span>
                    </div>
                </div>

                <!-- Live Location Section -->
                <div class="bg-blue-50 p-4 rounded-lg" id="deliveryLocationSection">
                    <div class="flex items-center justify-between gap-2" id="deliveryLocationRow">
                        <span class="text-gray-600">Live location</span>
                        <div class="flex items-center gap-2">
                            <div class="flex items-center gap-1">
                                <div class="h-2 w-2 bg-green-500 rounded-full animate-pulse"></div>
                                <span class="text-xs text-green-600 font-medium">Live</span>
                            </div>
                            <button id="livemapToggle" class="flex items-center gap-1 rounded-full bg-orange-500 px-3 py-1.5 text-xs font-bold text-white shadow-lg hover:bg-orange-600 transition-colors">
                                <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span id="mapToggleText">Show Map</span>
                            </button>
                        </div>
                    </div>
                    <div id="deliveryLocationUpdated" class="mt-1 text-xs text-gray-500">Updated Dec 6, 14:30</div>
                    
                    <div id="livemapContainer" class="mt-3 rounded-2xl bg-gray-200 hidden overflow-hidden shadow-sm" style="height: 350px;">
                        <div id="mapLoading" class="flex items-center justify-center h-full">
                            <div class="text-center">
                                <div class="inline-block h-8 w-8 animate-spin rounded-full border-4 border-solid border-orange-500 border-r-transparent"></div>
                                <p class="mt-2 text-sm text-gray-600">Loading map...</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Test Controls -->
                <div class="bg-yellow-50 p-4 rounded-lg">
                    <h3 class="font-semibold mb-2">Test Controls</h3>
                    <div class="space-y-2">
                        <button id="simulateLocationUpdate" class="w-full bg-blue-500 text-white py-2 px-4 rounded hover:bg-blue-600">
                            Simulate Location Update
                        </button>
                        <button id="simulateRiderStart" class="w-full bg-green-500 text-white py-2 px-4 rounded hover:bg-green-600">
                            Simulate Rider Starts Sharing
                        </button>
                        <button id="clearMap" class="w-full bg-red-500 text-white py-2 px-4 rounded hover:bg-red-600">
                            Clear Map
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Test data
        const testLocations = [
            { lat: 14.5995, lng: 120.9842, name: "Manila City Hall" },
            { lat: 14.6042, lng: 120.9822, name: "Rizal Park" },
            { lat: 14.6091, lng: 120.9794, name: "Intramuros" },
            { lat: 14.6137, lng: 120.9763, name: "Manila Bay" }
        ];
        
        const shipLat = 14.6200;
        const shipLng = 120.9700;
        
        let map = null;
        let riderMarker = null;
        let shipMarker = null;
        let currentLocationIndex = 0;

        const el = (id) => document.getElementById(id);
        const setText = (id, text) => { const e = el(id); if (e) e.textContent = text; };
        const show = (id) => el(id)?.classList.remove('hidden');
        const hide = (id) => el(id)?.classList.add('hidden');

        const toggleClass = (id, className) => {
            const element = document.getElementById(id);
            if (element) element.classList.toggle(className);
        };

        const initMap = () => {
            const container = el('livemapContainer');
            if (!container) return;

            const loadingEl = el('mapLoading');
            if (loadingEl) loadingEl.style.display = 'none';

            map = L.map('livemapContainer').setView([14.5995, 120.9842], 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors'
            }).addTo(map);

            // Drop-off marker (green)
            shipMarker = L.marker([shipLat, shipLng], {
                icon: L.divIcon({
                    className: 'ship-marker',
                    html: '<div class="w-8 h-8 bg-green-500 rounded-full shadow-lg border-4 border-white flex items-center justify-center"><svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/></svg></div>',
                    iconSize: [32, 32],
                    iconAnchor: [16, 16]
                })
            }).addTo(map).bindPopup('📍 Your Delivery Address');

            console.log('Map initialized successfully');
        };

        const updateRiderLocation = (lat, lng) => {
            console.log('Updating rider location:', lat, lng);
            
            if (!riderMarker && map) {
                riderMarker = L.marker([lat, lng], {
                    icon: L.divIcon({
                        className: 'rider-marker',
                        html: '<div class="w-8 h-8 bg-orange-500 rounded-full shadow-lg border-4 border-white flex items-center justify-center"><svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"/><path d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1V5a1 1 0 00-1-1H3zM14 7a1 1 0 00-1 1v6.05A2.5 2.5 0 0115.95 16H17a1 1 0 001-1V8a1 1 0 00-.293-.707L15 4.586A1 1 0 0014.414 4H14v3z"/></svg></div>',
                        iconSize: [32, 32],
                        iconAnchor: [16, 16]
                    })
                }).addTo(map).bindPopup('🚚 Rider Location');
                
                console.log('Created new rider marker');
            }
            
            if (riderMarker) {
                riderMarker.setLatLng([lat, lng]);
                if (map) {
                    map.panTo([lat, lng], { animate: true });
                }
            }
            
            const now = new Date();
            setText('deliveryLocationUpdated', `Updated ${now.toLocaleString()}`);
        };

        const showLocationNotification = () => {
            const notification = document.createElement('div');
            notification.className = 'fixed top-4 right-4 bg-green-500 text-white px-4 py-2 rounded-lg shadow-lg z-50';
            notification.innerHTML = '📍 Rider is now sharing live location!';
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.remove();
            }, 3000);
        };

        // Event listeners
        el('livemapToggle')?.addEventListener('click', (e) => {
            e.preventDefault();
            toggleClass('livemapContainer', 'hidden');
            const toggleText = el('mapToggleText');
            if (toggleText) {
                const isHidden = el('livemapContainer')?.classList.contains('hidden');
                toggleText.textContent = isHidden ? 'Show Map' : 'Hide Map';
            }
            if (!map) initMap();
        });

        el('simulateLocationUpdate')?.addEventListener('click', () => {
            const location = testLocations[currentLocationIndex % testLocations.length];
            updateRiderLocation(location.lat, location.lng);
            currentLocationIndex++;
            console.log('Simulated location update to:', location.name);
        });

        el('simulateRiderStart')?.addEventListener('click', () => {
            const location = testLocations[0];
            updateRiderLocation(location.lat, location.lng);
            showLocationNotification();
            console.log('Simulated rider start sharing location');
        });

        el('clearMap')?.addEventListener('click', () => {
            if (riderMarker && map) {
                map.removeLayer(riderMarker);
                riderMarker = null;
                console.log('Cleared rider marker');
            }
        });

        console.log('Customer tracking test page loaded');
    </script>

    <style>
        .rider-marker { background: none !important; }
        .ship-marker { background: none !important; }
    </style>
</body>
</html>