<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header
            :title="($delivery->tracking_number ?? ('DEL-'.$delivery->id))"
            subtitle="Delivery details"
        >
            <x-slot name="actions">
                <a href="{{ route('rider.deliveries.index') }}"
                   class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm font-bold text-gray-700 shadow-sm transition hover:shadow-md hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 18l-6-6 6-6" />
                    </svg>
                    Back
                </a>
            </x-slot>
        </x-ui.page-header>
    </x-slot>

    @php
        $address = (array) ($delivery->order->shipping_address ?? []);
        $addressLine = trim(($address['line1'] ?? '').' '.($address['city'] ?? ''));
        $dropLat = $address['lat'] ?? null;
        $dropLng = $address['lng'] ?? null;
        $pickupLat = $delivery->order->shop->lat ?? null;
        $pickupLng = $delivery->order->shop->lng ?? null;
        $isActive = in_array($delivery->status->value, ['picked_up', 'out_for_delivery']);
        $hasValidRiderLocation = !is_null($delivery->last_lat) && !is_null($delivery->last_lng);
        $hasValidPickup = !is_null($pickupLat) && !is_null($pickupLng);
        $hasValidDrop = !is_null($dropLat) && !is_null($dropLng);
        $persistentLocationUpdateUrl = \Illuminate\Support\Facades\URL::signedRoute('api.deliveries.location.share', [
            'delivery' => $delivery,
            'rider' => $delivery->rider_id,
        ]);
        $persistentLocationCancelUrl = \Illuminate\Support\Facades\URL::signedRoute('api.deliveries.location.share.cancel', [
            'delivery' => $delivery,
            'rider' => $delivery->rider_id,
        ]);
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <x-flash-messages />

        {{-- STATUS BANNER --}}
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-gray-100 bg-white p-4 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <div class="flex items-center gap-3">
                <x-delivery-status-badge :status="$delivery->status" />
                <div class="text-sm text-gray-600 dark:text-gray-300">
                    {{ $delivery->order->shop->name ?? '—' }} · {{ $delivery->order->order_number ?? '' }}
                </div>
            </div>
            @if ($next)
                <form method="POST" action="{{ route('rider.deliveries.update', $delivery) }}">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="{{ $next }}">
                    <button class="rounded-xl px-5 py-2.5 text-sm font-bold text-white {{ $nextBtnClass }} shadow-md hover:shadow-lg transition">
                        {{ $nextLabel }}
                    </button>
                </form>
            @endif
        </div>

        {{-- MAIN GRID --}}
        <div class="grid gap-6 lg:grid-cols-12">

            {{-- LEFT COLUMN --}}
            <div class="lg:col-span-8 space-y-6">

                {{-- LIVE MAP --}}
                <x-ui.card class="shadow-sm border border-gray-100 dark:border-gray-800 overflow-hidden">
                    <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4 dark:border-gray-800 flex-wrap gap-2">
                        <div>
                            <h2 class="text-sm font-bold">Live Location</h2>
                            <p class="text-xs text-gray-500 mt-0.5" id="locationStatus">
                                @if ($isActive)
                                    Ready to share your location
                                @else
                                    Location sharing available when delivery is active
                                @endif
                            </p>
                        </div>
                        @if ($isActive)
                            <div class="flex items-center gap-2">
                                <button id="shareLocationBtn"
                                    class="inline-flex items-center gap-2 rounded-xl bg-orange-500 px-4 py-2 text-sm font-bold text-white shadow-sm transition hover:bg-orange-600 active:scale-95">
                                    <span class="relative flex h-2 w-2">
                                        <span id="locationPulse" class="hidden absolute inline-flex h-full w-full animate-ping rounded-full bg-white opacity-75"></span>
                                        <span class="relative inline-flex h-2 w-2 rounded-full bg-white"></span>
                                    </span>
                                    <span id="shareLocationLabel">Share Location</span>
                                </button>
                                <button id="cancelSharingBtn"
                                    class="hidden inline-flex items-center gap-2 rounded-xl bg-red-500 px-4 py-2 text-sm font-bold text-white shadow-sm transition hover:bg-red-600 active:scale-95">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                    Cancel Sharing
                                </button>
                            </div>
                        @endif
                    </div>

                    {{-- Map container --}}
                    <div id="riderMap" class="w-full bg-gray-100 dark:bg-gray-800" style="height: 400px; min-height: 400px; position: relative;">
                        <div id="mapLoading" class="absolute inset-0 flex items-center justify-center bg-gray-100 dark:bg-gray-800">
                            <div class="text-center">
                                <div class="inline-block h-8 w-8 animate-spin rounded-full border-4 border-solid border-orange-500 border-r-transparent"></div>
                                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Loading map...</p>
                            </div>
                        </div>
                    </div>

                    @if ($isActive)
                        <div class="px-6 py-3 bg-orange-50 dark:bg-orange-900/20 border-t border-orange-100 dark:border-orange-900/30">
                            <p class="text-xs text-orange-700 dark:text-orange-300">
                                <svg class="inline h-3.5 w-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                When sharing is active, your location updates every 10 seconds and is visible to the customer.
                            </p>
                        </div>
                    @endif
                </x-ui.card>

                {{-- STOPS --}}
                <x-ui.card class="shadow-sm border border-gray-100 dark:border-gray-800">
                    <div class="border-b border-gray-100 px-6 py-4 dark:border-gray-800">
                        <h2 class="text-sm font-bold">Stops</h2>
                    </div>
                    <div class="grid gap-4 p-6 sm:grid-cols-2">
                        <div class="rounded-2xl border border-gray-100 bg-gray-50 p-5 shadow-sm dark:border-gray-800 dark:bg-gray-950">
                            <div class="text-xs font-bold uppercase tracking-wider text-gray-500">Pickup</div>
                            <div class="mt-2 text-sm font-semibold">{{ $delivery->order->shop->name ?? '—' }}</div>
                            <div class="mt-1 text-xs text-gray-500">Order {{ $delivery->order->order_number ?? '' }}</div>
                            @if($hasValidPickup)
                                <div class="mt-3 flex gap-2">
                                    <a href="https://www.google.com/maps/dir/?api=1&destination={{ $pickupLat }},{{ $pickupLng }}"
                                       target="_blank" rel="noopener"
                                       class="rounded-xl bg-gray-900 px-3 py-2 text-xs font-bold text-white hover:bg-gray-800">
                                        Navigate to Pickup
                                    </a>
                                </div>
                            @endif
                        </div>
                        <div class="rounded-2xl border border-gray-100 bg-gray-50 p-5 shadow-sm dark:border-gray-800 dark:bg-gray-950">
                            <div class="text-xs font-bold uppercase tracking-wider text-gray-500">Drop-off</div>
                            <div class="mt-2 text-sm font-semibold">{{ $address['name'] ?? '—' }}</div>
                            <div class="mt-1 text-xs text-gray-500">{{ $address['phone'] ?? '' }}</div>
                            <div class="mt-2 text-sm text-gray-800 dark:text-gray-200">{{ $address['line1'] ?? '' }}</div>
                            <div class="text-xs text-gray-500">{{ $address['city'] ?? '' }}</div>
                            <div class="mt-3 flex gap-2">
                                @if (!empty($address['phone']))
                                    <a href="tel:{{ $address['phone'] }}"
                                       class="rounded-xl bg-gray-900 px-3 py-2 text-xs font-bold text-white hover:bg-gray-800">
                                        Call
                                    </a>
                                @endif
                                @if ($hasValidDrop)
                                    <a href="https://www.google.com/maps/dir/?api=1&destination={{ $dropLat }},{{ $dropLng }}"
                                       target="_blank" rel="noopener"
                                       class="rounded-xl bg-orange-500 px-3 py-2 text-xs font-bold text-white hover:bg-orange-600">
                                        Navigate to Drop-off
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </x-ui.card>

                {{-- ITEMS --}}
                <x-ui.card class="shadow-sm border border-gray-100 dark:border-gray-800">
                    <div class="border-b border-gray-100 px-6 py-4 dark:border-gray-800">
                        <h2 class="text-sm font-bold">Order items</h2>
                    </div>
                    <div class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach ($delivery->order->items as $item)
                            <div class="flex items-center justify-between px-6 py-4 hover:bg-gray-50 dark:hover:bg-gray-900 transition">
                                <div class="flex items-center gap-3">
                                    <div class="h-12 w-12 rounded-xl bg-gray-100 overflow-hidden dark:bg-gray-800">
                                        @if ($item->product?->thumbnail_path)
                                            <img src="{{ asset('storage/'.$item->product->thumbnail_path) }}"
                                                 class="h-full w-full object-cover" />
                                        @endif
                                    </div>
                                    <div class="text-sm font-semibold">{{ $item->product_name }}</div>
                                </div>
                                <div class="text-xs text-gray-500">Qty {{ $item->quantity }}</div>
                            </div>
                        @endforeach
                    </div>
                </x-ui.card>

                {{-- CHAT --}}
                <x-ui.card class="shadow-sm border border-gray-100 dark:border-gray-800">
                    @include('partials.delivery-chat', [
                        'delivery' => $delivery,
                        'title' => 'Chat with customer',
                        'subtitle' => $delivery->order->customer->name ?? ($address['name'] ?? 'Customer'),
                        'counterpartPhone' => $address['phone'] ?? null,
                        'postUrl' => route('rider.deliveries.messages.store', $delivery),
                        'quickMessages' => [
                            "I'm on my way.",
                            "I'm near your location.",
                            "I'm having trouble finding your address.",
                        ],
                    ])
                </x-ui.card>

            </div>

            {{-- RIGHT COLUMN --}}
            <div class="lg:col-span-4 space-y-6">

                {{-- TIMELINE --}}
                <x-ui.card class="shadow-sm border border-gray-100 dark:border-gray-800">
                    <h2 class="text-sm font-bold">Timeline</h2>
                    <div class="mt-4 space-y-3 text-sm">
                        @foreach ([
                            'Preparing' => $delivery->preparing_at,
                            'Picked up' => $delivery->picked_up_at,
                            'Out for delivery' => $delivery->out_for_delivery_at,
                            'Delivered' => $delivery->delivered_at
                        ] as $label => $time)
                            <div class="flex justify-between">
                                <span class="font-semibold">{{ $label }}</span>
                                <span class="text-xs text-gray-500">{{ $time?->format('M d, H:i') ?? '—' }}</span>
                            </div>
                        @endforeach
                    </div>
                </x-ui.card>

                {{-- ETA --}}
                <x-ui.card class="shadow-sm border border-gray-100 dark:border-gray-800">
                    <h2 class="text-sm font-bold">ETA</h2>
                    <div class="mt-3 rounded-2xl border border-gray-100 bg-gray-50 p-4 dark:border-gray-800 dark:bg-gray-950">
                        <div class="flex justify-between text-sm">
                            <span class="font-semibold">Estimated Delivery</span>
                            <span class="text-xs text-gray-500">
                                {{ $delivery->estimated_delivery_at?->format('M d, H:i') ?? '—' }}
                            </span>
                        </div>
                    </div>
                </x-ui.card>

                {{-- PROOF OF DELIVERY --}}
                @if ($delivery->status->value === 'out_for_delivery')
                    <x-ui.card class="shadow-sm border border-gray-100 dark:border-gray-800">
                        <h2 class="text-sm font-bold">Proof of Delivery</h2>
                        <p class="mt-2 text-xs text-gray-500">Upload photo proof before marking as delivered</p>
                        
                        @php $uploadedProofs = ($delivery->proofs ?? collect())->sortByDesc('id'); @endphp
                        @if ($uploadedProofs->count() > 0)
                            <div class="mt-3 grid gap-2 grid-cols-2">
                                @foreach ($uploadedProofs as $proof)
                                    <div class="overflow-hidden rounded-xl bg-gray-50 dark:bg-gray-900">
                                        <img src="{{ asset('storage/'.$proof->file_path) }}" alt="Proof" class="h-24 w-full object-cover" />
                                    </div>
                                @endforeach
                            </div>
                        @endif
                        
                        <form method="POST" action="{{ route('rider.deliveries.proofs.store', $delivery) }}" enctype="multipart/form-data" class="mt-4">
                            @csrf
                            <input type="file" name="photo" accept="image/*" capture="environment" required
                                   class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-900">
                            <button type="submit" class="mt-3 w-full rounded-xl bg-blue-600 px-4 py-3 text-sm font-bold text-white shadow-md hover:shadow-lg transition">
                                Upload Proof
                            </button>
                        </form>
                    </x-ui.card>
                @endif

                {{-- ACTIONS --}}
                @if ($next)
                    <x-ui.card class="shadow-sm border border-gray-100 dark:border-gray-800">
                        <h2 class="text-sm font-bold">Actions</h2>
                        <form method="POST" action="{{ route('rider.deliveries.update', $delivery) }}" class="mt-4">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="{{ $next }}">
                            <button class="w-full rounded-xl px-4 py-3 text-sm font-bold text-white {{ $nextBtnClass }} shadow-md hover:shadow-lg transition">
                                {{ $nextLabel }}
                            </button>
                        </form>
                    </x-ui.card>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>

<script>
    let riderMap = null;
    let riderMarker = null;
    let pickupMarker = null;
    let dropMarker = null;
    let directionsService = null;
    let directionsRenderer = null;
    let locationWatchId = null;
    let locationUpdateInterval = null;
    let isSharing = false;

    // Data passed from backend
    const isActive = @json($isActive);
    const deliveryId = @json($delivery->id);
    const locationUpdateUrl = @json(route('rider.deliveries.location.update', $delivery));
    const persistentLocationUpdateUrl = @json($persistentLocationUpdateUrl);
    const persistentLocationCancelUrl = @json($persistentLocationCancelUrl);
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
    
    const initialLat = @json($delivery->last_lat);
    const initialLng = @json($delivery->last_lng);
    const dropLat = @json($dropLat);
    const dropLng = @json($dropLng);
    const pickupLat = @json($pickupLat);
    const pickupLng = @json($pickupLng);
    
    const hasValidRiderLocation = @json($hasValidRiderLocation);
    const hasValidDropLocation = @json($hasValidDrop);
    const hasValidPickupLocation = @json($hasValidPickup);

    // Helper function to get default center (prioritize drop-off, then pickup, then a default location)
    function getDefaultCenter() {
        if (hasValidDropLocation) return { lat: parseFloat(dropLat), lng: parseFloat(dropLng) };
        if (hasValidPickupLocation) return { lat: parseFloat(pickupLat), lng: parseFloat(pickupLng) };
        if (hasValidRiderLocation) return { lat: parseFloat(initialLat), lng: parseFloat(initialLng) };
        return { lat: 40.7128, lng: -74.0060 }; // Default center (New York City)
    }

    // Initialize map
    function initRiderMap() {
        console.log('initRiderMap called');
        
        const mapElement = document.getElementById('riderMap');
        if (!mapElement) {
            console.error('Map element #riderMap not found!');
            return;
        }
        
        if (typeof google === 'undefined' || !google.maps) {
            console.error('Google Maps API not loaded!');
            return;
        }
        
        // Hide loading indicator
        const loadingEl = document.getElementById('mapLoading');
        if (loadingEl) loadingEl.style.display = 'none';
        
        const defaultCenter = getDefaultCenter();
        console.log('Map center:', defaultCenter);
        
        riderMap = new google.maps.Map(mapElement, {
            center: defaultCenter,
            zoom: 13,
            mapTypeControl: true,
            streetViewControl: true,
            fullscreenControl: true,
            zoomControl: true,
        });
        
        console.log('Map initialized successfully');

        // Initialize directions service and renderer
        directionsService = new google.maps.DirectionsService();
        directionsRenderer = new google.maps.DirectionsRenderer({
            map: riderMap,
            suppressMarkers: true, // We'll use custom markers
            polylineOptions: {
                strokeColor: '#3b82f6',
                strokeWeight: 4,
                strokeOpacity: 0.7,
            }
        });

        // Add rider marker if exists
        if (hasValidRiderLocation) {
            riderMarker = new google.maps.Marker({
                position: { lat: parseFloat(initialLat), lng: parseFloat(initialLng) },
                map: riderMap,
                title: 'Your Location',
                icon: {
                    url: 'https://maps.google.com/mapfiles/ms/icons/blue-dot.png',
                    scaledSize: new google.maps.Size(32, 32),
                },
                zIndex: 100,
            });
        }

        // Add pickup marker if exists
        if (hasValidPickupLocation) {
            pickupMarker = new google.maps.Marker({
                position: { lat: parseFloat(pickupLat), lng: parseFloat(pickupLng) },
                map: riderMap,
                title: 'Pickup Location',
                icon: {
                    url: 'https://maps.google.com/mapfiles/ms/icons/green-dot.png',
                    scaledSize: new google.maps.Size(32, 32),
                },
                label: {
                    text: 'P',
                    color: 'white',
                    fontSize: '12px',
                    fontWeight: 'bold',
                },
            });
        }

        // Add drop-off marker if exists
        if (hasValidDropLocation) {
            dropMarker = new google.maps.Marker({
                position: { lat: parseFloat(dropLat), lng: parseFloat(dropLng) },
                map: riderMap,
                title: 'Drop-off Location',
                icon: {
                    url: 'https://maps.google.com/mapfiles/ms/icons/red-dot.png',
                    scaledSize: new google.maps.Size(32, 32),
                },
                label: {
                    text: 'D',
                    color: 'white',
                    fontSize: '12px',
                    fontWeight: 'bold',
                },
            });
        }

        // Calculate and display route if both rider and drop locations exist
        updateRoute();

        // Adjust map bounds to show all markers
        fitBoundsToMarkers();
    }

    // Update route between rider and drop-off
    function updateRoute() {
        if (!directionsService || !directionsRenderer) return;
        
        let origin = null;
        let destination = null;
        
        // Use rider's current location if available, otherwise use pickup
        if (riderMarker && riderMarker.getPosition()) {
            origin = riderMarker.getPosition();
        } else if (hasValidPickupLocation) {
            origin = new google.maps.LatLng(parseFloat(pickupLat), parseFloat(pickupLng));
        } else {
            return;
        }
        
        // Use drop-off as destination
        if (hasValidDropLocation) {
            destination = new google.maps.LatLng(parseFloat(dropLat), parseFloat(dropLng));
        } else {
            return;
        }
        
        const request = {
            origin: origin,
            destination: destination,
            travelMode: google.maps.TravelMode.DRIVING,
            provideRouteAlternatives: false,
        };
        
        directionsService.route(request, (result, status) => {
            if (status === 'OK') {
                directionsRenderer.setDirections(result);
            } else {
                console.warn('Directions request failed:', status);
            }
        });
    }

    // Fit map bounds to show all markers
    function fitBoundsToMarkers() {
        const bounds = new google.maps.LatLngBounds();
        let hasBounds = false;
        
        if (riderMarker && riderMarker.getPosition()) {
            bounds.extend(riderMarker.getPosition());
            hasBounds = true;
        }
        if (pickupMarker && pickupMarker.getPosition()) {
            bounds.extend(pickupMarker.getPosition());
            hasBounds = true;
        }
        if (dropMarker && dropMarker.getPosition()) {
            bounds.extend(dropMarker.getPosition());
            hasBounds = true;
        }
        
        if (hasBounds) {
            riderMap.fitBounds(bounds);
            // Don't zoom too far out
            const listener = google.maps.event.addListener(riderMap, 'idle', function() {
                if (riderMap.getZoom() > 15) {
                    riderMap.setZoom(15);
                }
                google.maps.event.removeListener(listener);
            });
        }
    }

    // Update rider's location on map and recalculate route
    function updateRiderLocation(lat, lng) {
        const position = new google.maps.LatLng(parseFloat(lat), parseFloat(lng));
        
        if (!riderMarker) {
            riderMarker = new google.maps.Marker({
                position: position,
                map: riderMap,
                title: 'Your Location',
                icon: {
                    url: 'https://maps.google.com/mapfiles/ms/icons/blue-dot.png',
                    scaledSize: new google.maps.Size(32, 32),
                },
                zIndex: 100,
            });
        } else {
            riderMarker.setPosition(position);
        }
        
        // Center map on rider's location if sharing is active
        if (isSharing) {
            riderMap.panTo(position);
        }
        
        // Recalculate route
        updateRoute();
    }

    // Send location to server
    async function sendLocationToServer(lat, lng) {
        try {
            const response = await fetch(persistentLocationUpdateUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ 
                    lat: parseFloat(lat), 
                    lng: parseFloat(lng) 
                }),
            });
            
            const result = await response.json();
            if (!response.ok || !result.ok) {
                console.error('Failed to update location on server:', result.message || 'Unknown error');
                const statusEl = document.getElementById('locationStatus');
                if (statusEl) statusEl.textContent = 'Location update failed. Retrying...';
            } else {
                console.log('Location updated successfully');
            }
        } catch (error) {
            console.error('Error sending location:', error);
            const statusEl = document.getElementById('locationStatus');
            if (statusEl) statusEl.textContent = 'Network error. Retrying...';
        }
    }

    // Legacy page-local sharing kept as a fallback; setupSharingButton below uses the persistent tracker.
    function legacyStartSharing() {
        if (!navigator.geolocation) {
            const statusEl = document.getElementById('locationStatus');
            if (statusEl) statusEl.textContent = 'Geolocation is not supported by your browser.';
            return;
        }
        
        isSharing = true;
        const btn = document.getElementById('shareLocationBtn');
        const label = document.getElementById('shareLocationLabel');
        const pulse = document.getElementById('locationPulse');
        const statusEl = document.getElementById('locationStatus');
        
        if (btn) {
            btn.classList.remove('bg-orange-500', 'hover:bg-orange-600');
            btn.classList.add('bg-red-500', 'hover:bg-red-600');
        }
        if (label) label.textContent = 'Stop Sharing';
        if (pulse) pulse.classList.remove('hidden');
        if (statusEl) statusEl.textContent = 'Sharing location...';
        
        // Watch position with high accuracy
        locationWatchId = navigator.geolocation.watchPosition(
            (position) => {
                const { latitude, longitude, accuracy } = position.coords;
                updateRiderLocation(latitude, longitude);
                
                // Send to server immediately
                sendLocationToServer(latitude, longitude);
                
                // Set up interval for continuous updates every 10 seconds
                if (locationUpdateInterval) clearInterval(locationUpdateInterval);
                locationUpdateInterval = setInterval(() => {
                    // Get current position again for most accurate data
                    navigator.geolocation.getCurrentPosition(
                        (pos) => {
                            const { latitude: lat, longitude: lng } = pos.coords;
                            updateRiderLocation(lat, lng);
                            sendLocationToServer(lat, lng);
                        },
                        (error) => console.warn('Position update error:', error),
                        { enableHighAccuracy: true, maximumAge: 5000, timeout: 10000 }
                    );
                }, 10000);
                
                const statusEl = document.getElementById('locationStatus');
                if (statusEl) {
                    statusEl.textContent = `Sharing · Accuracy: ${Math.round(accuracy)}m · ${latitude.toFixed(5)}, ${longitude.toFixed(5)}`;
                }
            },
            (error) => {
                console.error('Geolocation error:', error);
                const statusEl = document.getElementById('locationStatus');
                if (statusEl) {
                    let errorMsg = 'Location error: ';
                    switch(error.code) {
                        case error.PERMISSION_DENIED:
                            errorMsg += 'Permission denied. Please allow location access.';
                            break;
                        case error.POSITION_UNAVAILABLE:
                            errorMsg += 'Position unavailable. Check GPS/network.';
                            break;
                        case error.TIMEOUT:
                            errorMsg += 'Location timeout. Retrying...';
                            break;
                        default:
                            errorMsg += error.message;
                    }
                    statusEl.textContent = errorMsg;
                }
            },
            {
                enableHighAccuracy: true,
                maximumAge: 5000,
                timeout: 15000,
            }
        );
    }
    
    function legacyStopSharing() {
        isSharing = false;
        
        if (locationWatchId !== null) {
            navigator.geolocation.clearWatch(locationWatchId);
            locationWatchId = null;
        }
        
        if (locationUpdateInterval !== null) {
            clearInterval(locationUpdateInterval);
            locationUpdateInterval = null;
        }
        
        const btn = document.getElementById('shareLocationBtn');
        const label = document.getElementById('shareLocationLabel');
        const pulse = document.getElementById('locationPulse');
        const statusEl = document.getElementById('locationStatus');
        
        if (btn) {
            btn.classList.remove('bg-red-500', 'hover:bg-red-600');
            btn.classList.add('bg-orange-500', 'hover:bg-orange-600');
        }
        if (label) label.textContent = 'Share Location';
        if (pulse) pulse.classList.add('hidden');
        if (statusEl) statusEl.textContent = 'Location sharing stopped.';
    }
    
    function legacySetupSharingButton() {
        const btn = document.getElementById('shareLocationBtn');
        if (!btn) return;
        
        btn.addEventListener('click', () => {
            if (isSharing) {
                legacyStopSharing();
            } else {
                legacyStartSharing();
            }
        });
    }
    
    // Clean up on page unload
    window.addEventListener('beforeunload', () => {
        if (locationWatchId !== null) {
            navigator.geolocation.clearWatch(locationWatchId);
        }
        if (locationUpdateInterval !== null) {
            clearInterval(locationUpdateInterval);
        }
    });

    function setSharingUi(active) {
        isSharing = active;

        const btn = document.getElementById('shareLocationBtn');
        const label = document.getElementById('shareLocationLabel');
        const cancelBtn = document.getElementById('cancelSharingBtn');
        const pulse = document.getElementById('locationPulse');
        const statusEl = document.getElementById('locationStatus');

        if (btn) {
            btn.disabled = active;
            btn.classList.toggle('opacity-70', active);
            btn.classList.toggle('cursor-not-allowed', active);
        }
        if (label) label.textContent = active ? 'Sharing Location' : 'Share Location';
        if (cancelBtn) cancelBtn.classList.toggle('hidden', !active);
        if (pulse) pulse.classList.toggle('hidden', !active);
        if (statusEl && !active) statusEl.textContent = 'Location sharing stopped.';
    }

    function liveLocationCallbacks() {
        return {
            start: () => setSharingUi(true),
            position: ({ lat, lng, accuracy }) => {
                updateRiderLocation(lat, lng);

                const statusEl = document.getElementById('locationStatus');
                if (statusEl) {
                    statusEl.textContent = `Sharing - Accuracy: ${Math.round(accuracy)}m - ${lat.toFixed(5)}, ${lng.toFixed(5)}`;
                }
            },
            error: ({ message }) => {
                const statusEl = document.getElementById('locationStatus');
                if (statusEl) statusEl.textContent = message || 'Location update failed. Retrying...';
            },
            cancel: () => setSharingUi(false),
        };
    }

    function startSharing() {
        if (!window.OneDashLiveLocation) {
            const statusEl = document.getElementById('locationStatus');
            if (statusEl) statusEl.textContent = 'Location sharing is still loading. Try again in a moment.';
            return;
        }

        window.OneDashLiveLocation.start({
            deliveryId,
            updateUrl: persistentLocationUpdateUrl,
            cancelUrl: persistentLocationCancelUrl,
            trackingNumber: @json($delivery->tracking_number ?? ('DEL-'.$delivery->id)),
        }, liveLocationCallbacks());
    }

    function stopSharing() {
        if (window.OneDashLiveLocation) {
            window.OneDashLiveLocation.cancel();
        }

        setSharingUi(false);
    }

    function setupSharingButton() {
        const btn = document.getElementById('shareLocationBtn');
        const cancelBtn = document.getElementById('cancelSharingBtn');

        if (btn) {
            btn.addEventListener('click', startSharing);
        }

        if (cancelBtn) {
            cancelBtn.addEventListener('click', stopSharing);
        }

        if (window.OneDashLiveLocation?.isSharing(deliveryId)) {
            setSharingUi(true);
            window.OneDashLiveLocation.resume(liveLocationCallbacks());
        }
    }
    
    // Expose init function globally for Google Maps callback
    window.initRiderMap = initRiderMap;
    
    // Fallback: Try to initialize after a delay if callback doesn't fire
    setTimeout(() => {
        if (!riderMap && typeof google !== 'undefined' && google.maps) {
            console.log('Callback did not fire, initializing manually...');
            initRiderMap();
        } else if (!riderMap) {
            console.error('Google Maps failed to load after 3 seconds');
            console.log('typeof google:', typeof google);
            const loadingEl = document.getElementById('mapLoading');
            if (loadingEl) {
                loadingEl.innerHTML = '<div class="text-center"><p class="text-red-500 font-bold">Google Maps failed to load</p><p class="text-xs text-gray-500 mt-2">Check browser console for errors</p></div>';
            }
        }
    }, 3000);
    
    // Setup sharing button when DOM is ready
    document.addEventListener('DOMContentLoaded', () => {
        setupSharingButton();
        console.log('DOM ready, waiting for Google Maps...');
    });
</script>

<script async defer src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.api_key') }}&callback=initRiderMap&libraries=places" 
    onerror="console.error('Failed to load Google Maps script'); document.getElementById('mapLoading').innerHTML='<p class=\'text-red-500\'>Failed to load Google Maps. Check API key.</p>';"></script>
