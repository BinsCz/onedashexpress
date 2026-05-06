<x-market-layout>
    <div class="flex items-center justify-between gap-3">
        <div>
            <div class="text-xs font-semibold text-gray-500">Order</div>
            <h1 class="text-lg font-black">{{ $order->order_number }}</h1>
        </div>
        <a href="{{ route('orders.index') }}" class="text-sm font-semibold text-market-orange hover:underline">Back</a>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-12">
        <section class="lg:col-span-8">
            <div class="overflow-hidden rounded-3xl bg-white shadow-sm dark:border dark:border-gray-800 dark:bg-gray-900">
                <div class="border-b border-gray-100 p-5 dark:border-gray-800">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="text-sm font-bold">{{ $order->shop->name }}</div>
                        <div class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-700 dark:bg-gray-800 dark:text-gray-200">
                            {{ str_replace('_', ' ', (string) $order->status->value) }}
                        </div>
                    </div>
                </div>
                <div class="divide-y divide-gray-100 dark:divide-gray-800">
                    @foreach ($order->items as $item)
                        <div class="flex items-center justify-between gap-3 p-5">
                            <div class="flex min-w-0 items-center gap-3">
                                <div class="h-12 w-12 overflow-hidden rounded-2xl bg-gray-100 dark:bg-gray-800">
                                    @if ($item->product?->thumbnail_path)
                                        <img src="{{ asset('storage/'.$item->product->thumbnail_path) }}" alt="{{ $item->product_name }}" class="h-full w-full object-cover" loading="lazy" />
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <div class="truncate text-sm font-semibold">{{ $item->product_name }}</div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">Qty {{ (int) $item->quantity }} · &#8369;{{ number_format((float) $item->unit_price, 2) }}</div>
                                </div>
                            </div>
                            <div class="text-sm font-black text-market-orange">&#8369;{{ number_format((float) $item->line_total, 2) }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Live Tracking Map Section --}}
            @if ($order->delivery && in_array((string) $order->delivery->status->value, ['picked_up', 'out_for_delivery']))
                @php
                    $isLiveLocationSharing = (bool) $order->delivery->live_location_sharing
                        && $order->delivery->last_lat !== null
                        && $order->delivery->last_lng !== null;
                    $mapLat = (float) ($order->delivery->last_lat ?? ($order->shipping_address['lat'] ?? 14.5995));
                    $mapLng = (float) ($order->delivery->last_lng ?? ($order->shipping_address['lng'] ?? 120.9842));
                    $mapDelta = 0.02;
                    $fallbackMapUrl = 'https://www.openstreetmap.org/export/embed.html?bbox='
                        . urlencode(($mapLng - $mapDelta).','.($mapLat - $mapDelta).','.($mapLng + $mapDelta).','.($mapLat + $mapDelta))
                        . '&layer=mapnik&marker=' . urlencode($mapLat.','.$mapLng);
                @endphp
                <div id="liveTrackingMapCard" class="{{ $isLiveLocationSharing ? '' : 'hidden' }} mt-6 overflow-hidden rounded-3xl bg-white shadow-sm dark:border dark:border-gray-800 dark:bg-gray-900">
                    <div class="border-b border-gray-100 p-5 dark:border-gray-800">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div class="flex items-center gap-2">
                                <div class="text-sm font-bold">🚚 Live Tracking</div>
                                <div class="flex items-center gap-1">
                                    <div class="h-2 w-2 bg-green-500 rounded-full animate-pulse"></div>
                                    <span class="text-xs text-green-600 font-medium">Active</span>
                                </div>
                            </div>
                            <div class="text-xs text-gray-500" id="deliveryLocationUpdated">
                                @if ($isLiveLocationSharing && $order->delivery->last_location_at)
                                    Updated {{ $order->delivery->last_location_at->format('M d, H:i') }}
                                @else
                                    Waiting for rider to share location...
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="p-5">
                        <div id="livemapContainer" class="relative rounded-2xl bg-gray-200 dark:bg-gray-800 overflow-hidden shadow-sm" style="height: 400px;">
                            <iframe id="liveMapFallback"
                                src="{{ $fallbackMapUrl }}"
                                class="h-full w-full border-0"
                                loading="lazy"
                                onload="document.getElementById('mapLoading')?.classList.add('hidden')"
                                referrerpolicy="no-referrer-when-downgrade"
                                title="Live delivery map"></iframe>
                            <div id="mapLoading" class="absolute inset-0 flex items-center justify-center bg-gray-200/95 dark:bg-gray-800/95">
                                <div class="text-center">
                                    <div class="inline-block h-8 w-8 animate-spin rounded-full border-4 border-solid border-orange-500 border-r-transparent"></div>
                                    <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Loading live map...</p>
                                </div>
                            </div>
                        </div>
                        <script>
                            setTimeout(() => document.getElementById('mapLoading')?.classList.add('hidden'), 4000);
                        </script>
                        <div class="mt-3 flex items-center justify-between text-sm">
                            <div class="flex items-center gap-2 text-gray-600 dark:text-gray-400">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Shows only while the rider is sharing live location</span>
                            </div>
                            <button onclick="refreshMap()" class="px-3 py-1 bg-market-orange text-white text-xs rounded-lg hover:bg-orange-600 transition-colors">
                                Refresh Map
                            </button>
                        </div>
                    </div>
                </div>
            @endif
        </section>

        <aside class="lg:col-span-4">
            <div class="rounded-3xl bg-white p-6 shadow-sm dark:border dark:border-gray-800 dark:bg-gray-900">
                <div class="text-sm font-black">Summary</div>
                <div class="mt-4 space-y-2 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600 dark:text-gray-400">Subtotal</span>
                        <span class="font-bold">&#8369;{{ number_format((float) $order->subtotal, 2) }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600 dark:text-gray-400">Discount</span>
                        <span class="font-bold">- &#8369;{{ number_format((float) $order->discount_total, 2) }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600 dark:text-gray-400">Shipping</span>
                        <span class="font-bold">&#8369;{{ number_format((float) $order->shipping_fee, 2) }}</span>
                    </div>
                    <div class="h-px bg-gray-100 dark:bg-gray-800"></div>
                    <div class="flex items-center justify-between text-base">
                        <span class="font-black">Total</span>
                        <span class="font-black text-market-orange">&#8369;{{ number_format((float) $order->total, 2) }}</span>
                    </div>
                </div>

                <div class="mt-5">
                    <div class="text-sm font-black">Delivery</div>
                    <div id="deliveryTrackingRoot">
                    @if ($order->delivery)
                        @php
                            $delivery = $order->delivery;
                            $rider = $delivery->rider;
                        @endphp
                        <div class="mt-2 rounded-2xl bg-gray-50 p-4 text-sm dark:bg-gray-950">
                            <div class="flex items-center justify-between">
                                <span class="text-gray-600 dark:text-gray-400">Status</span>
                                <span class="font-bold" id="deliveryStatus">{{ str_replace('_', ' ', (string) $delivery->status->value) }}</span>
                            </div>
                            <div class="mt-2 flex items-center justify-between">
                                <span class="text-gray-600 dark:text-gray-400">Tracking</span>
                                <span class="font-mono text-xs" id="deliveryTrackingNumber">{{ $delivery->tracking_number }}</span>
                            </div>
                            @if ($delivery->estimated_delivery_at)
                                <div class="mt-2 flex items-center justify-between" id="deliveryEtaRow">
                                    <span class="text-gray-600 dark:text-gray-400">ETA</span>
                                    <span class="font-bold" id="deliveryEta">{{ $delivery->estimated_delivery_at->format('M d, H:i') }}</span>
                                </div>
                            @endif
                            @if ($delivery->eta_note)
                                <div class="mt-2 text-xs text-gray-500 dark:text-gray-400" id="deliveryEtaNote">Note: {{ $delivery->eta_note }}</div>
                            @endif
                            @if ($rider)
                                <div class="mt-3 h-px bg-gray-100 dark:bg-gray-800"></div>
                                <div class="mt-3 flex items-center justify-between" id="deliveryRiderRow">
                                    <span class="text-gray-600 dark:text-gray-400">Rider</span>
                                    <div class="flex items-center gap-2">
                                        <span class="font-semibold" id="deliveryRiderName">{{ $rider->name }}</span>
                                        @php $stats = $rider->deliveryStats(); @endphp
                                        @if ($stats)
                                            <span id="deliveryRiderBadge" class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2 py-0.5 text-[11px] font-bold text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300" data-percentage="{{ $stats['percentage'] }}">
                                                {{ $stats['percentage'] }}% active
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                @if ($rider->phone && in_array((string) $delivery->status->value, ['out_for_delivery', 'delivered'], true))
                                    <div class="mt-2 flex items-center justify-between" id="deliveryRiderCallRow">
                                        <span class="text-gray-600 dark:text-gray-400">Contact</span>
                                        <a href="tel:{{ $rider->phone }}" id="deliveryRiderCall" class="font-bold text-market-orange hover:underline">Call rider</a>
                                    </div>
                                @endif
                            @endif
                            @if (in_array((string) $delivery->status->value, ['picked_up', 'out_for_delivery']))
                                <div class="mt-3 h-px bg-gray-100 dark:bg-gray-800"></div>
                                <div class="{{ $delivery->live_location_sharing ? '' : 'hidden' }} mt-3" id="deliveryLocationSection">
                                    <div class="flex items-center justify-between gap-2 mb-3">
                                        <span class="text-sm font-bold text-gray-700 dark:text-gray-200">📍 Rider Location</span>
                                        <div class="flex items-center gap-1">
                                            <div class="h-2 w-2 bg-green-500 rounded-full animate-pulse"></div>
                                            <span class="text-xs text-green-600 font-medium">Live</span>
                                        </div>
                                    </div>
                                    
                                    <div class="text-xs text-gray-500 dark:text-gray-400" id="deliveryLocationUpdatedSidebar">
                                        @if ($delivery->live_location_sharing && $delivery->last_location_at)
                                            Updated {{ $delivery->last_location_at->format('M d, H:i') }}
                                        @else
                                            Rider is not sharing live location.
                                        @endif
                                    </div>
                                    
                                    <div class="mt-2 p-2 bg-blue-50 dark:bg-blue-900/20 rounded-lg">
                                        <div class="text-xs text-blue-700 dark:text-blue-300">
                                            🗺️ View live map in the main area above
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>

                        {{-- Chat with rider/seller --}}
                        @if ($order->delivery)
                            <div class="mt-3 rounded-2xl bg-white p-4 text-sm shadow-sm dark:border dark:border-gray-800 dark:bg-gray-950">
                                @php
                                    $delivery = $order->delivery;
                                    $rider = $delivery->rider;
                                @endphp
                                @include('partials.delivery-chat', [
                                    'delivery' => $delivery,
                                    'title' => 'Chat',
                                    'subtitle' => $rider ? ('Rider: ' . $rider->name) : ($order->shop->name ?? 'Store'),
                                    'counterpartPhone' => $rider?->phone,
                                    'postUrl' => route('orders.delivery-messages.store', [$order, $delivery]),
                                    'quickMessages' => [
                                        "I'm available for delivery.",
                                        "Please leave it at the door.",
                                        "I'll be there shortly.",
                                    ],
                                ])
                            </div>
                        @endif

                        <div class="mt-3 rounded-2xl bg-white p-4 text-sm shadow-sm dark:border dark:border-gray-800 dark:bg-gray-950">
                            <div class="text-xs font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">Timeline</div>
                            <div class="mt-3 space-y-2">
                                <div class="flex items-center justify-between gap-3">
                                    <div class="font-semibold text-gray-700">Preparing</div>
                                    <div class="text-xs text-gray-500" id="timelinePreparing">{{ $delivery->preparing_at?->format('M d, H:i') ?? '—' }}</div>
                                </div>
                                <div class="flex items-center justify-between gap-3">
                                    <div class="font-semibold text-gray-700">Picked up</div>
                                    <div class="text-xs text-gray-500" id="timelinePickedUp">{{ $delivery->picked_up_at?->format('M d, H:i') ?? '—' }}</div>
                                </div>
                                <div class="flex items-center justify-between gap-3">
                                    <div class="font-semibold text-gray-700">Out for delivery</div>
                                    <div class="text-xs text-gray-500" id="timelineOutForDelivery">{{ $delivery->out_for_delivery_at?->format('M d, H:i') ?? '—' }}</div>
                                </div>
                                <div class="flex items-center justify-between gap-3">
                                    <div class="font-semibold text-gray-700">Delivered</div>
                                    <div class="text-xs text-gray-500" id="timelineDelivered">{{ $delivery->delivered_at?->format('M d, H:i') ?? '—' }}</div>
                                </div>
                            </div>
                        </div>

                        {{-- Issues and Proofs sections --}}
                        @php $recentIssues = ($delivery->issues ?? collect())->sortByDesc('id')->take(2); @endphp
                        @if ($recentIssues->count() > 0)
                            <div class="mt-3 rounded-2xl bg-white p-4 text-sm shadow-sm dark:border dark:border-gray-800 dark:bg-gray-950" id="deliveryIssuesCard">
                                <div class="text-xs font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">Delivery issues</div>
                                <div class="mt-3 space-y-2" id="deliveryIssues">
                                    @foreach ($recentIssues as $issue)
                                        <div class="rounded-2xl bg-gray-50 p-3 dark:bg-gray-900">
                                            <div class="flex items-center justify-between gap-3">
                                                <div class="text-xs font-bold text-gray-700 dark:text-gray-200">{{ str_replace('_', ' ', $issue->type) }}</div>
                                                <div class="text-[11px] text-gray-500 dark:text-gray-400">{{ $issue->created_at?->format('M d, H:i') }}</div>
                                            </div>
                                            <div class="mt-1 text-xs text-gray-600 whitespace-pre-line dark:text-gray-300">{{ $issue->description }}</div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @php $proofs = ($delivery->proofs ?? collect())->sortByDesc('id')->take(4); @endphp
                        @if ((string) $delivery->status->value === 'delivered' && $proofs->count() > 0)
                            <div class="mt-3 rounded-2xl bg-white p-4 text-sm shadow-sm dark:border dark:border-gray-800 dark:bg-gray-950" id="deliveryProofsCard">
                                <div class="text-xs font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">Proof of delivery</div>
                                <div class="mt-3 grid gap-3 grid-cols-2" id="deliveryProofs">
                                    @foreach ($proofs as $proof)
                                        <a href="{{ asset('storage/'.$proof->file_path) }}" target="_blank" rel="noopener" class="block overflow-hidden rounded-2xl bg-gray-50 dark:bg-gray-900">
                                            <img src="{{ asset('storage/'.$proof->file_path) }}" alt="Proof photo" class="h-24 w-full object-cover" loading="lazy" />
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @else
                        <div class="mt-2 text-sm text-gray-600 dark:text-gray-400" id="deliveryNotAssigned">Not assigned yet.</div>
                    @endif
                    </div>
                </div>

                {{-- Order Actions --}}
                @if($order->status->value === 'delivered')
                    @php
                        $hasReview = \App\Models\Review::where('user_id', auth()->id())
                            ->where('shop_id', $order->shop_id)
                            ->exists();
                    @endphp
                    @if(!$hasReview)
                        <div class="mt-5">
                            <a href="{{ route('orders.review.create', $order) }}" class="block w-full rounded-full bg-market-orange py-3 text-center font-bold text-white hover:bg-orange-600">
                                Write a Review
                            </a>
                        </div>
                    @endif
                @elseif(in_array($order->status->value, ['pending', 'confirmed']))
                    <div class="mt-5">
                        <button onclick="showCancelModal()" class="block w-full rounded-full border-2 border-red-500 py-3 text-center font-bold text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20">
                            Cancel Order
                        </button>
                    </div>
                @endif

                <div class="mt-5">
                    <div class="text-sm font-black">Ship to</div>
                    <div class="mt-2 rounded-2xl bg-gray-50 p-4 text-sm text-gray-700 dark:bg-gray-950 dark:text-gray-300">
                        <div class="font-semibold">{{ $order->shipping_address['name'] ?? '' }}</div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">{{ $order->shipping_address['phone'] ?? '' }}</div>
                        @php
                            $shipLat = $order->shipping_address['lat'] ?? null;
                            $shipLng = $order->shipping_address['lng'] ?? null;
                            $shipHasCoords = is_numeric($shipLat) && is_numeric($shipLng);
                        @endphp
                        @if (! empty($order->shipping_address['line1']) || ! empty($order->shipping_address['city']))
                            <div class="mt-2">{{ $order->shipping_address['line1'] ?? '' }}</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">{{ $order->shipping_address['city'] ?? '' }}</div>
                        @else
                            <div class="mt-2 text-xs text-gray-500 dark:text-gray-400">Using device location.</div>
                        @endif
                        @if ($shipHasCoords)
                            <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($shipLat.','.$shipLng) }}" target="_blank" rel="noopener" class="mt-3 inline-flex rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs font-bold text-gray-700 hover:bg-gray-50 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">
                                View drop-off on map
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </aside>
    </div>
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        onerror="document.getElementById('mapLoading')?.classList.add('hidden')"></script>
    <script>
        (() => {
            const root = document.getElementById('deliveryTrackingRoot');
            if (!root) return;

            const trackingUrl = @json(route('orders.tracking', $order));
            const orderId = {{ $order->id }};
            const deliveryId = @json($order->delivery?->id);
            const initialLat = {{ $order->delivery?->last_lat ?? 'null' }};
            const initialLng = {{ $order->delivery?->last_lng ?? 'null' }};
            const shipLat = {{ json_encode($order->shipping_address['lat'] ?? null) }};
            const shipLng = {{ json_encode($order->shipping_address['lng'] ?? null) }};

            let map = null;
            let riderMarker = null;
            let shipMarker = null;
            let routeLine = null;
            let echoListener = null;
            let pollTimer = null;

            const el = (id) => document.getElementById(id);
            const setText = (id, text) => { const e = el(id); if (e) e.textContent = text ?? ''; };
            const show = (id) => el(id)?.classList.remove('hidden');
            const hide = (id) => el(id)?.classList.add('hidden');
            const setVisible = (id, visible) => { const e = el(id); if (!e) return; e.classList.toggle('hidden', !visible); };

            const humanize = (value) => (value || '').toString().replaceAll('_', ' ');
            const fmt = (iso) => {
                if (!iso) return '—';
                const d = new Date(iso);
                return Number.isNaN(d.getTime()) ? '—' : d.toLocaleString(undefined, { month: 'short', day: '2-digit', hour: '2-digit', minute: '2-digit' });
            };

            const initMap = () => {
                const container = el('livemapContainer');
                if (!container || map) return;

                console.log('🗺️ Initializing map...');

                // Hide loading indicator
                const loadingEl = el('mapLoading');
                if (typeof L === 'undefined') {
                    console.warn('Leaflet did not load; showing fallback map.');
                    if (loadingEl) loadingEl.style.display = 'none';
                    return;
                }

                // Use current location or fallback to shipping address
                let centerLat = initialLat || shipLat || 14.5995;
                let centerLng = initialLng || shipLng || 120.9842;

                console.log('🎯 Map center:', centerLat, centerLng);

                try {
                    container.innerHTML = '';
                    map = L.map('livemapContainer').setView([centerLat, centerLng], 13);
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '© OpenStreetMap contributors'
                    }).addTo(map);

                    console.log('✅ Map initialized successfully');

                    // Drop-off marker (green) - always show if coordinates exist
                    if (shipLat && shipLng) {
                        shipMarker = L.marker([shipLat, shipLng], {
                            icon: L.divIcon({
                                className: 'ship-marker',
                                html: '<div class="w-8 h-8 bg-green-500 rounded-full shadow-lg border-4 border-white flex items-center justify-center"><svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/></svg></div>',
                                iconSize: [32, 32],
                                iconAnchor: [16, 16]
                            })
                        }).addTo(map).bindPopup('📍 Your Delivery Address');
                        console.log('🏠 Delivery address marker added');
                    }

                    // Rider marker (orange) - only if location exists
                    if (initialLat && initialLng) {
                        createRiderMarker(initialLat, initialLng);
                        console.log('🚚 Initial rider marker added');
                    }

                    // Fit bounds if both markers exist
                    fitMapBounds();
                } catch (error) {
                    console.error('❌ Map initialization failed:', error);
                    if (loadingEl) {
                        loadingEl.innerHTML = '<div class="text-center"><p class="text-red-500">Map failed to load</p><button onclick="initMap()" class="mt-2 px-3 py-1 bg-red-500 text-white rounded">Retry</button></div>';
                        loadingEl.style.display = 'flex';
                    }
                }
            };

            const createRiderMarker = (lat, lng) => {
                if (riderMarker) {
                    riderMarker.setLatLng([lat, lng]);
                } else {
                    riderMarker = L.marker([lat, lng], {
                        icon: L.divIcon({
                            className: 'rider-marker',
                            html: '<div class="w-8 h-8 bg-orange-500 rounded-full shadow-lg border-4 border-white flex items-center justify-center animate-pulse"><svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"/><path d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1V5a1 1 0 00-1-1H3zM14 7a1 1 0 00-1 1v6.05A2.5 2.5 0 0115.95 16H17a1 1 0 001-1V8a1 1 0 00-.293-.707L15 4.586A1 1 0 0014.414 4H14v3z"/></svg></div>',
                            iconSize: [32, 32],
                            iconAnchor: [16, 16]
                        })
                    }).addTo(map).bindPopup('🚚 Rider Location (Live)');
                }
                
                // Draw route line if both markers exist
                if (shipMarker && riderMarker) {
                    drawRouteLine();
                }
            };

            const drawRouteLine = () => {
                if (!riderMarker || !shipMarker) return;
                
                // Remove existing route line
                if (routeLine) {
                    map.removeLayer(routeLine);
                }
                
                // Draw dashed line between rider and destination
                routeLine = L.polyline([
                    riderMarker.getLatLng(),
                    shipMarker.getLatLng()
                ], {
                    color: '#f97316',
                    weight: 3,
                    opacity: 0.7,
                    dashArray: '10, 10'
                }).addTo(map);
            };

            const fitMapBounds = () => {
                if (!map) return;
                
                const markers = [riderMarker, shipMarker].filter(Boolean);
                if (markers.length === 0) return;
                
                if (markers.length === 1) {
                    map.setView(markers[0].getLatLng(), 15);
                } else {
                    const bounds = L.latLngBounds(markers.map(m => m.getLatLng()));
                    map.fitBounds(bounds, { padding: [30, 30] });
                }
            };

            const updateRiderLocation = (lat, lng, at) => {
                console.log('🚚 Updating rider location:', lat, lng, 'at', at);
                show('liveTrackingMapCard');
                show('deliveryLocationSection');
                
                // Update location display in sidebar
                setText('deliveryLocationUpdatedSidebar', `Updated ${fmt(at)}`);
                setText('deliveryLocationUpdated', `Updated ${fmt(at)}`);
                
                // Update map if it exists
                if (map) {
                    createRiderMarker(lat, lng);
                    
                    // Smooth pan to new location
                    map.panTo([lat, lng], { animate: true, duration: 1 });
                    
                    // Show notification for location updates
                    showLocationNotification('Rider location updated');
                } else {
                    console.log('⚠️ Map not initialized, trying to initialize...');
                    initMap();
                }
            };
            
            const showLocationNotification = (message) => {
                // Remove existing notifications
                document.querySelectorAll('.location-notification').forEach(n => n.remove());
                
                // Create new notification
                const notification = document.createElement('div');
                notification.className = 'location-notification fixed top-4 right-4 bg-green-500 text-white px-4 py-2 rounded-lg shadow-lg z-50 transform transition-all duration-300';
                notification.innerHTML = `📍 ${message}`;
                document.body.appendChild(notification);
                
                // Animate in
                setTimeout(() => notification.classList.add('translate-x-0'), 10);
                
                // Remove after 3 seconds
                setTimeout(() => {
                    notification.classList.add('translate-x-full', 'opacity-0');
                    setTimeout(() => notification.remove(), 300);
                }, 3000);
            };

            const applyDelivery = (delivery) => {
                const notAssigned = el('deliveryNotAssigned');
                if (!delivery) {
                    if (notAssigned) show('deliveryNotAssigned');
                    return;
                }
                if (notAssigned) hide('deliveryNotAssigned');

                setText('deliveryStatus', humanize(delivery.status));
                setText('deliveryTrackingNumber', delivery.tracking_number ?? '');

                setVisible('deliveryEtaRow', !!delivery.estimated_delivery_at);
                if (delivery.estimated_delivery_at) setText('deliveryEta', fmt(delivery.estimated_delivery_at));

                setVisible('deliveryEtaNote', !!delivery.eta_note);
                if (delivery.eta_note) setText('deliveryEtaNote', `Note: ${delivery.eta_note}`);

                setVisible('deliveryRiderRow', !!delivery.rider?.name);
                if (delivery.rider?.name) setText('deliveryRiderName', delivery.rider.name);

                const riderBadge = el('deliveryRiderBadge');
                if (riderBadge && delivery.rider?.stats) {
                    riderBadge.textContent = delivery.rider.stats.percentage + '% active';
                    riderBadge.setAttribute('data-percentage', delivery.rider.stats.percentage);
                }

                if (delivery.rider?.phone && ['out_for_delivery', 'delivered'].includes(delivery.status)) {
                    show('deliveryRiderCallRow');
                    el('deliveryRiderCall')?.setAttribute('href', `tel:${delivery.rider.phone}`);
                } else {
                    hide('deliveryRiderCallRow');
                }

                // Handle location display
                const hasLocation = delivery.location && delivery.location.lat && delivery.location.lng;
                const isTrackingStatus = ['picked_up', 'out_for_delivery'].includes(delivery.status);
                const isSharingLocation = Boolean(delivery.live_location_sharing && hasLocation);
                
                setVisible('deliveryLocationRow', hasLocation);
                setVisible('deliveryLocationWaiting', !hasLocation && isTrackingStatus);
                setVisible('liveTrackingMapCard', isSharingLocation);
                setVisible('deliveryLocationSection', isSharingLocation);
                
                if (isSharingLocation) {
                    setText('deliveryLocationUpdated', `Updated ${fmt(delivery.location.at)}`);
                    setText('deliveryLocationUpdatedSidebar', `Updated ${fmt(delivery.location.at)}`);
                    show('deliveryLocationUpdated');
                    
                    // Update rider location on map
                    updateRiderLocation(delivery.location.lat, delivery.location.lng, delivery.location.at);
                } else if (isTrackingStatus) {
                    setText('deliveryLocationUpdated', 'Waiting for rider to share location...');
                    setText('deliveryLocationUpdatedSidebar', 'Rider is not sharing live location.');
                }

                setText('timelinePreparing', fmt(delivery.timeline?.preparing_at));
                setText('timelinePickedUp', fmt(delivery.timeline?.picked_up_at));
                setText('timelineOutForDelivery', fmt(delivery.timeline?.out_for_delivery_at));
                setText('timelineDelivered', fmt(delivery.timeline?.delivered_at));

                renderIssues(delivery.issues);
                renderProofs(delivery.status, delivery.proofs);
            };

            const renderIssues = (issues) => {
                const card = el('deliveryIssuesCard');
                const wrap = el('deliveryIssues');
                if (!wrap || !card) return;

                if (!Array.isArray(issues) || issues.length === 0) {
                    hide('deliveryIssuesCard');
                    return;
                }

                show('deliveryIssuesCard');
                wrap.innerHTML = issues.map((i) => `
                    <div class="rounded-2xl bg-gray-50 p-3 dark:bg-gray-900">
                        <div class="flex items-center justify-between gap-3">
                            <div class="text-xs font-bold text-gray-700 dark:text-gray-200">${humanize(i.type)}</div>
                            <div class="text-[11px] text-gray-500 dark:text-gray-400">${fmt(i.created_at)}</div>
                        </div>
                        <div class="mt-1 text-xs text-gray-600 whitespace-pre-line dark:text-gray-300" data-issue-desc></div>
                    </div>
                `).join('');

                [...wrap.querySelectorAll('[data-issue-desc]')].forEach((node, idx) => {
                    node.textContent = issues[idx]?.description ?? '';
                });
            };

            const renderProofs = (status, proofs) => {
                const card = el('deliveryProofsCard');
                const wrap = el('deliveryProofs');
                if (!wrap || !card) return;

                if (status !== 'delivered' || !Array.isArray(proofs) || proofs.length === 0) {
                    hide('deliveryProofsCard');
                    return;
                }

                show('deliveryProofsCard');
                wrap.innerHTML = proofs.map((p) => `
                    <a href="${p.url}" target="_blank" rel="noopener" class="block overflow-hidden rounded-2xl bg-gray-50 dark:bg-gray-900">
                        <img src="${p.url}" alt="Proof photo" class="h-24 w-full object-cover" loading="lazy" />
                    </a>
                `).join('');
            };

            const poll = async () => {
                try {
                    console.log('🔄 Polling tracking data from:', trackingUrl);
                    const res = await fetch(trackingUrl, { 
                        headers: { 'Accept': 'application/json' }, 
                        credentials: 'same-origin' 
                    });
                    
                    console.log('📡 Response status:', res.status);
                    
                    if (!res.ok) {
                        console.error('❌ Response not OK:', res.status, res.statusText);
                        return;
                    }
                    
                    const data = await res.json();
                    console.log('📦 Received data:', data);
                    
                    if (!data.ok) {
                        console.error('❌ Data not OK:', data);
                        return;
                    }
                    
                    if (data.delivery && data.delivery.location) {
                        console.log('📍 Location data found:', data.delivery.location);
                    } else {
                        console.log('⏳ No location data yet');
                    }
                    
                    applyDelivery(data.delivery);
                } catch (error) {
                    console.error('💥 Polling error:', error);
                }
            };

            const startPolling = () => {
                poll(); // Initial poll
                pollTimer = setInterval(poll, 10000); // Poll every 10 seconds
                console.log('🔄 Started live tracking polling');
            };

            const stopPolling = () => {
                if (pollTimer) {
                    clearInterval(pollTimer);
                    pollTimer = null;
                    console.log('⏹️ Stopped live tracking polling');
                }
            };

            // Map toggle functionality
            const toggleClass = (id, className) => {
                const el = document.getElementById(id);
                if (el) el.classList.toggle(className);
            };
            
            const setupMapToggle = () => {
                const toggle = el('livemapToggle');
                if (toggle) {
                    // Remove existing listeners
                    toggle.replaceWith(toggle.cloneNode(true));
                    const newToggle = el('livemapToggle');
                    
                    newToggle.addEventListener('click', (e) => {
                        e.preventDefault();
                        toggleClass('livemapContainer', 'hidden');
                        const toggleText = el('mapToggleText');
                        if (toggleText) {
                            const isHidden = el('livemapContainer')?.classList.contains('hidden');
                            toggleText.textContent = isHidden ? 'Show Map' : 'Hide Map';
                        }
                        if (!map) {
                            initMap();
                        } else {
                            // Refresh map size when shown
                            setTimeout(() => {
                                map.invalidateSize();
                                fitMapBounds();
                            }, 100);
                        }
                    });
                }
            };
            
            // Initialize
            console.log('🚀 Initializing live tracking...');
            console.log('Order ID:', orderId);
            console.log('Delivery ID:', deliveryId);
            console.log('Initial rider location:', initialLat, initialLng);
            console.log('Ship location:', shipLat, shipLng);
            console.log('Tracking URL:', trackingUrl);
            
            // Initialize map immediately if container exists
            const mapContainer = el('livemapContainer');
            if (mapContainer) {
                console.log('🗺️ Map container found, initializing map...');
                // Small delay to ensure DOM is ready
                setTimeout(() => {
                    initMap();
                }, 100);
            } else {
                console.log('⚠️ Map container not found');
            }
            
            // Start polling when page loads
            startPolling();
            
            // Global refresh function
            window.refreshMap = () => {
                console.log('🔄 Refreshing map...');
                if (map) {
                    map.invalidateSize();
                    fitMapBounds();
                    poll(); // Also refresh data
                } else {
                    initMap();
                }
            };
            
            // Handle page visibility changes
            document.addEventListener('visibilitychange', () => {
                if (document.hidden) {
                    stopPolling();
                } else {
                    startPolling();
                }
            });
            
            // Cleanup on page unload
            window.addEventListener('beforeunload', () => {
                stopPolling();
            });
            
            // Test function for manual location updates
            window.testLocationUpdate = () => {
                console.log('🧪 Testing location update...');
                // Simulate a small location change
                const newLat = initialLat ? initialLat + (Math.random() - 0.5) * 0.001 : 9.601;
                const newLng = initialLng ? initialLng + (Math.random() - 0.5) * 0.001 : 122.468;
                updateRiderLocation(newLat, newLng, new Date().toISOString());
            };
        })();
    </script>
    <style>
        .rider-marker { background: none !important; }
        .ship-marker { background: none !important; }
        .location-notification {
            transform: translateX(100%);
        }
    </style>

    {{-- Cancel Order Modal --}}
    <script>
        function showCancelModal() {
            const modal = document.createElement('div');
            modal.className = 'fixed inset-0 z-50 flex items-center justify-center bg-black/50';
            modal.innerHTML = `
                <div class="mx-4 w-full max-w-md rounded-3xl bg-white p-6 shadow-xl dark:bg-gray-900">
                    <h3 class="text-lg font-bold">Cancel Order</h3>
                    <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Please tell us why you're cancelling this order:</p>
                    <form method="POST" action="{{ route('orders.cancel', $order) }}" class="mt-4">
                        @csrf
                        <textarea name="reason" required rows="4" class="w-full rounded-2xl border-gray-300 dark:border-gray-700 dark:bg-gray-800" placeholder="Reason for cancellation..."></textarea>
                        <div class="mt-4 flex gap-3">
                            <button type="submit" class="flex-1 rounded-full bg-red-500 py-3 font-bold text-white hover:bg-red-600">Confirm Cancel</button>
                            <button type="button" onclick="this.closest('.fixed').remove()" class="flex-1 rounded-full border border-gray-300 py-3 font-bold hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-800">Keep Order</button>
                        </div>
                    </form>
                </div>
            `;
            document.body.appendChild(modal);
        }
    </script>
</x-market-layout>
