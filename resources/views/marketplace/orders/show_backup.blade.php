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
                                <div class="mt-3" id="deliveryLocationSection">
                                    @if ($delivery->last_lat && $delivery->last_lng)
                                        <div class="flex items-center justify-between gap-2" id="deliveryLocationRow">
                                            <span class="text-gray-600 dark:text-gray-400">Live location</span>
                                            <div class="flex items-center gap-2">
                                                <div class="flex items-center gap-1">
                                                    <div class="h-2 w-2 bg-green-500 rounded-full animate-pulse"></div>
                                                    <span class="text-xs text-green-600 font-medium">Live</span>
                                                </div>
                                                <button id="livemapToggle" class="flex items-center gap-1 rounded-full bg-market-orange px-3 py-1.5 text-xs font-bold text-white shadow-lg hover:bg-orange-600 transition-colors">
                                                    <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    </svg>
                                                    <span id="mapToggleText">Show Map</span>
                                                </button>
                                            </div>
                                        </div>
                                        <div id="deliveryLocationUpdated" class="mt-1 text-xs text-gray-500 dark:text-gray-400">Updated {{ $delivery->last_location_at?->format('M d, H:i') }}</div>
                                    @else
                                        <div class="flex items-center justify-between gap-2" id="deliveryLocationWaiting">
                                            <span class="text-gray-600 dark:text-gray-400">Live location</span>
                                            <div class="flex items-center gap-1">
                                                <div class="h-2 w-2 bg-gray-400 rounded-full"></div>
                                                <span class="text-xs text-gray-500">Waiting...</span>
                                            </div>
                                        </div>
                                        <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Rider will share location when ready</div>
                                    @endif
                                    
                                    <div id="livemapContainer" class="mt-3 rounded-2xl bg-gray-200 dark:bg-gray-800 hidden overflow-hidden shadow-sm" style="height: 350px;">
                                        <div id="mapLoading" class="flex items-center justify-center h-full">
                                            <div class="text-center">
                                                <div class="inline-block h-8 w-8 animate-spin rounded-full border-4 border-solid border-orange-500 border-r-transparent"></div>
                                                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Loading map...</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                                <div class="mt-3 h-px bg-gray-100 dark:bg-gray-800"></div>
                                <div class="mt-3 flex items-center justify-between gap-2" id="deliveryLocationRow">
                                    <span class="text-gray-600 dark:text-gray-400">Live location</span>
                                    <button id="livemapToggle" class="flex items-center gap-1 rounded-full bg-market-orange px-3 py-1.5 text-xs font-bold text-white shadow-lg hover:bg-orange-600 transition-colors">
                                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 6.5m10-3v13a1 1 0 01-1 1h-4l-5.447-2.724A1 1 0 017 16.382V5.618a1 1 0 011.447-.894L13 6.5m0 13l5.447 2.724A1 1 0 0121 20.5V7.618a1 1 0 00-1.447-.894L15 7.5" />
                                        </svg>
                                        Open Map
                                    </button>
                                </div>
                                <div id="deliveryLocationUpdated" class="mt-1 text-xs text-gray-500 dark:text-gray-400 hidden">Updated {{ $delivery->last_location_at?->format('M d, H:i') }}</div>
                                <div id="livemapContainer" class="mt-3 h-64 rounded-2xl bg-gray-200 dark:bg-gray-800 hidden overflow-hidden shadow-sm" style="height: 300px;">
                                    <!-- Leaflet map will be injected here -->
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

                        {{-- Issues and Proofs sections unchanged --}}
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
</x-market-layout>

@push('scripts')
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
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
            let echoListener = null;

            const el = (id) => document.getElementById(id);
            const setText = (id, text) => el(id)?.textContent = text ?? '';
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
                if (!container) return;

                // Hide loading indicator
                const loadingEl = el('mapLoading');
                if (loadingEl) loadingEl.style.display = 'none';

                // Use current location or fallback to shipping address
                let centerLat = initialLat || shipLat || 14.5995;
                let centerLng = initialLng || shipLng || 120.9842;

                map = L.map('livemapContainer').setView([centerLat, centerLng], 13);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors'
                }).addTo(map);

                // Rider marker (orange) - only if location exists
                if (initialLat && initialLng) {
                    riderMarker = L.marker([initialLat, initialLng], {
                        icon: L.divIcon({
                            className: 'rider-marker',
                            html: '<div class="w-8 h-8 bg-orange-500 rounded-full shadow-lg border-4 border-white flex items-center justify-center"><svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"/><path d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1V5a1 1 0 00-1-1H3zM14 7a1 1 0 00-1 1v6.05A2.5 2.5 0 0115.95 16H17a1 1 0 001-1V8a1 1 0 00-.293-.707L15 4.586A1 1 0 0014.414 4H14v3z"/></svg></div>',
                            iconSize: [32, 32],
                            iconAnchor: [16, 16]
                        })
                    }).addTo(map).bindPopup('🚚 Rider Location');
                }

                // Drop-off marker (green)
                if (shipLat && shipLng) {
                    shipMarker = L.marker([shipLat, shipLng], {
                        icon: L.divIcon({
                            className: 'ship-marker',
                            html: '<div class="w-8 h-8 bg-green-500 rounded-full shadow-lg border-4 border-white flex items-center justify-center"><svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/></svg></div>',
                            iconSize: [32, 32],
                            iconAnchor: [16, 16]
                        })
                    }).addTo(map).bindPopup('📍 Your Delivery Address');
                }

                // Fit bounds if both markers exist
                if (riderMarker && shipMarker) {
                    const bounds = L.latLngBounds([riderMarker.getLatLng(), shipMarker.getLatLng()]);
                    map.fitBounds(bounds, { padding: [20, 20] });
                } else if (riderMarker) {
                    map.setView(riderMarker.getLatLng(), 15);
                } else if (shipMarker) {
                    map.setView(shipMarker.getLatLng(), 15);
                }
            };

            const updateRiderLocation = (lat, lng, at) => {
                console.log('Updating rider location:', lat, lng);
                
                if (!riderMarker && map) {
                    // Create rider marker if it doesn't exist
                    riderMarker = L.marker([lat, lng], {
                        icon: L.divIcon({
                            className: 'rider-marker',
                            html: '<div class="w-8 h-8 bg-orange-500 rounded-full shadow-lg border-4 border-white flex items-center justify-center"><svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"/><path d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1V5a1 1 0 00-1-1H3zM14 7a1 1 0 00-1 1v6.05A2.5 2.5 0 0115.95 16H17a1 1 0 001-1V8a1 1 0 00-.293-.707L15 4.586A1 1 0 0014.414 4H14v3z"/></svg></div>',
                            iconSize: [32, 32],
                            iconAnchor: [16, 16]
                        })
                    }).addTo(map).bindPopup('🚚 Rider Location');
                    
                    // Update UI to show live status
                    const waitingEl = el('deliveryLocationWaiting');
                    if (waitingEl) {
                        waitingEl.innerHTML = `
                            <span class="text-gray-600 dark:text-gray-400">Live location</span>
                            <div class="flex items-center gap-2">
                                <div class="flex items-center gap-1">
                                    <div class="h-2 w-2 bg-green-500 rounded-full animate-pulse"></div>
                                    <span class="text-xs text-green-600 font-medium">Live</span>
                                </div>
                                <button id="livemapToggle" class="flex items-center gap-1 rounded-full bg-market-orange px-3 py-1.5 text-xs font-bold text-white shadow-lg hover:bg-orange-600 transition-colors">
                                    <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span id="mapToggleText">Show Map</span>
                                </button>
                            </div>
                        `;
                        
                        // Re-attach event listener
                        const newToggle = el('livemapToggle');
                        if (newToggle) {
                            newToggle.addEventListener('click', (e) => {
                                e.preventDefault();
                                toggleClass('livemapContainer', 'hidden');
                                const toggleText = el('mapToggleText');
                                if (toggleText) {
                                    const isHidden = el('livemapContainer')?.classList.contains('hidden');
                                    toggleText.textContent = isHidden ? 'Show Map' : 'Hide Map';
                                }
                                if (!map) initMap();
                            });
                        }
                    }
                }
                
                if (riderMarker) {
                    riderMarker.setLatLng([lat, lng]);
                    if (map) {
                        map.panTo([lat, lng], { animate: true });
                    }
                }
                
                setText('deliveryLocationUpdated', `Updated ${fmt(at)}`);
                show('deliveryLocationUpdated');
            };

            const setupEcho = () => {
                if (typeof Echo === 'undefined') {
                    console.log('Echo not available, using polling only');
                    return false;
                }

                echoListener = Echo.private(`order.${orderId}`)
                    .listen('.delivery.location-updated', (e) => {
                        console.log('Live location update received:', e);
                        if (e.last_lat && e.last_lng) {
                            updateRiderLocation(e.last_lat, e.last_lng, e.last_location_at);
                            
                            // Show notification for first location update
                            if (!riderMarker) {
                                showLocationNotification();
                            }
                        }
                    })
                    .error((error) => {
                        console.error('Echo connection error:', error);
                    });

                return true;
            };
            
            const showLocationNotification = () => {
                // Create a temporary notification
                const notification = document.createElement('div');
                notification.className = 'fixed top-4 right-4 bg-green-500 text-white px-4 py-2 rounded-lg shadow-lg z-50 animate-pulse';
                notification.innerHTML = '📍 Rider is now sharing live location!';
                document.body.appendChild(notification);
                
                // Remove after 3 seconds
                setTimeout(() => {
                    notification.remove();
                }, 3000);
            };

            // Existing functions: renderIssues, renderProofs, applyDelivery (unchanged)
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
                            <div class="text-xs font-bold text-gray-700">${humanize(i.type)}</div>
                            <div class="text-[11px] text-gray-500">${fmt(i.created_at)}</div>
                        </div>
                        <div class="mt-1 text-xs text-gray-600 whitespace-pre-line" data-issue-desc></div>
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
            // ... (keep all existing applyDelivery, poll logic)

            const applyDelivery = (delivery) => {
                // existing applyDelivery code...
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

                setVisible('deliveryLocationRow', !!delivery.location);
                setVisible('deliveryLocationWaiting', !delivery.location && ['picked_up', 'out_for_delivery'].includes(delivery.status));
                
                if (delivery.location) {
                    setText('deliveryLocationUpdated', `Updated ${fmt(delivery.location.at)}`);
                    show('deliveryLocationUpdated');
                    
                    // Update rider location on map if available
                    if (delivery.location.lat && delivery.location.lng) {
                        updateRiderLocation(delivery.location.lat, delivery.location.lng, delivery.location.at);
                    }
                }

                setText('timelinePreparing', fmt(delivery.timeline?.preparing_at));
                setText('timelinePickedUp', fmt(delivery.timeline?.picked_up_at));
                setText('timelineOutForDelivery', fmt(delivery.timeline?.out_for_delivery_at));
                setText('timelineDelivered', fmt(delivery.timeline?.delivered_at));

                renderIssues(delivery.issues);
                renderProofs(delivery.status, delivery.proofs);
            };

            let timer = null;
            const poll = async () => {
                try {
                    const res = await fetch(trackingUrl, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' });
                    if (!res.ok) return;
                    const data = await res.json();
                    if (!data.ok) return;
                    applyDelivery(data.delivery);
                    if (data.delivery?.location?.lat && data.delivery?.location?.lng) {
                        updateRiderLocation(data.delivery.location.lat, data.delivery.location.lng, data.delivery.location.at);
                    }
                } catch (_) {}
            };

            const start = () => {
                poll();
                timer = setInterval(poll, 15000);
            };

            const stop = () => {
                if (timer) {
                    clearInterval(timer);
                    timer = null;
                }
            };

            // Map toggle
            const toggleClass = (id, className) => {
                const el = document.getElementById(id);
                if (el) el.classList.toggle(className);
            };
            
            const setupMapToggle = () => {
                const toggle = el('livemapToggle');
                if (toggle) {
                    toggle.addEventListener('click', (e) => {
                        e.preventDefault();
                        toggleClass('livemapContainer', 'hidden');
                        const toggleText = el('mapToggleText');
                        if (toggleText) {
                            const isHidden = el('livemapContainer')?.classList.contains('hidden');
                            toggleText.textContent = isHidden ? 'Show Map' : 'Hide Map';
                        }
                        if (!map) initMap();
                    });
                }
            };
            
            setupMapToggle();

            // Echo setup
            setupEcho();

            document.addEventListener('visibilitychange', () => {
                if (document.hidden) stop();
                else start();
            });

            start();
        })();
    </script>
    <style>
        .rider-marker { background: none !important; }
        .ship-marker { background: none !important; }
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
@endpush
