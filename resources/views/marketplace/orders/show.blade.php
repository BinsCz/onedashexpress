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
                            @if (in_array((string) $delivery->status->value, ['picked_up', 'out_for_delivery']) && $delivery->last_lat && $delivery->last_lng)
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
            const toggleClass = (id, cls) => el(id)?.classList.toggle(cls);

            const humanize = (value) => (value || '').toString().replaceAll('_', ' ');
            const fmt = (iso) => {
                if (!iso) return '—';
                const d = new Date(iso);
                return Number.isNaN(d.getTime()) ? '—' : d.toLocaleString(undefined, { month: 'short', day: '2-digit', hour: '2-digit', minute: '2-digit' });
            };

            const initMap = () => {
                const container = el('livemapContainer');
                if (!container || !initialLat || !initialLng) return;

                map = L.map('livemapContainer').setView([initialLat, initialLng], 13);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors'
                }).addTo(map);

                // Rider marker (orange)
                riderMarker = L.marker([initialLat, initialLng], {
                    icon: L.divIcon({
                        className: 'rider-marker',
                        html: '<div class="w-8 h-8 bg-orange-500 rounded-full shadow-lg border-4 border-white"></div>',
                        iconSize: [32, 32],
                        iconAnchor: [16, 16]
                    })
                }).addTo(map).bindPopup('Rider location');

                // Drop-off marker (green)
                if (shipLat && shipLng) {
                    shipMarker = L.marker([shipLat, shipLng], {
                        icon: L.divIcon({
                            className: 'ship-marker',
                            html: '<div class="w-8 h-8 bg-green-500 rounded-full shadow-lg border-4 border-white"></div>',
                            iconSize: [32, 32],
                            iconAnchor: [16, 16]
                        })
                    }).addTo(map).bindPopup('Your delivery address');
                }

                // Fit bounds
                if (shipMarker) {
                    map.fitBounds(riderMarker.getBounds().extend(shipMarker.getLatLng()), { padding: [20, 20] });
                }
            };

            const updateRiderLocation = (lat, lng, at) => {
                if (!map || !riderMarker) return;
                riderMarker.setLatLng([lat, lng]);
                map.panTo([lat, lng], { animate: true });
                setText('deliveryLocationUpdated', `Updated ${fmt(at)}`);
                show('deliveryLocationUpdated');
            };

            const setupEcho = () => {
                if (typeof Echo === 'undefined') return false;

                echoListener = Echo.private(`order.${orderId}`)
                    .listen('.delivery.location-updated', (e) => {
                        console.log('Live location update:', e);
                        if (e.last_lat && e.last_lng) {
                            updateRiderLocation(e.last_lat, e.last_lng, e.last_location_at);
                        }
                    });

                return true;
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

                toggleClass('deliveryEtaRow', delivery.estimated_delivery_at ? '' : 'hidden');
                if (delivery.estimated_delivery_at) setText('deliveryEta', fmt(delivery.estimated_delivery_at));

                toggleClass('deliveryEtaNote', !!delivery.eta_note);
                if (delivery.eta_note) setText('deliveryEtaNote', `Note: ${delivery.eta_note}`);

                toggleClass('deliveryRiderRow', !!delivery.rider?.name);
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

                toggleClass('deliveryLocationRow', !!delivery.location);
                if (delivery.location) {
                    el('deliveryLocationLink')?.setAttribute('href', delivery.location.map_url);
                    setText('deliveryLocationUpdated', `Updated ${fmt(delivery.location.at)}`);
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
                    if (data.delivery_id && initialLat !== data.delivery?.location?.lat) {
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
            el('livemapToggle')?.addEventListener('click', (e) => {
                e.preventDefault();
                toggleClass('livemapContainer', 'hidden');
                if (!map) initMap();
            });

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
@endpush
