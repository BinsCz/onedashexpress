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
                                    <div class="text-xs text-gray-500 dark:text-gray-400">Qty {{ (int) $item->quantity }} &middot; &#8369;{{ number_format((float) $item->unit_price, 2) }}</div>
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
                            $locationUrl = $delivery->last_lat && $delivery->last_lng
                                ? ('https://www.google.com/maps/search/?api=1&query='.urlencode($delivery->last_lat.','.$delivery->last_lng))
                                : null;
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
                                    <span class="font-semibold" id="deliveryRiderName">{{ $rider->name }}</span>
                                </div>
                                @if ($rider->phone && in_array((string) $delivery->status->value, ['out_for_delivery', 'delivered'], true))
                                    <div class="mt-2 flex items-center justify-between" id="deliveryRiderCallRow">
                                        <span class="text-gray-600 dark:text-gray-400">Contact</span>
                                        <a href="tel:{{ $rider->phone }}" id="deliveryRiderCall" class="font-bold text-market-orange hover:underline">Call rider</a>
                                    </div>
                                @endif
                            @endif
                            @if ($locationUrl && $delivery->last_location_at && (string) $delivery->status->value === 'out_for_delivery')
                                <div class="mt-3 h-px bg-gray-100 dark:bg-gray-800"></div>
                                <div class="mt-3 flex items-center justify-between" id="deliveryLocationRow">
                                    <span class="text-gray-600 dark:text-gray-400">Live location</span>
                                    <a href="{{ $locationUrl }}" target="_blank" rel="noopener" id="deliveryLocationLink" class="font-bold text-market-orange hover:underline">View on map</a>
                                </div>
                                <div class="mt-1 text-xs text-gray-500 dark:text-gray-400" id="deliveryLocationUpdated">Updated {{ $delivery->last_location_at->format('M d, H:i') }}</div>
                            @endif
                        </div>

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

                        @php
                            $recentIssues = ($delivery->issues ?? collect())->sortByDesc('id')->take(2);
                        @endphp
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

                        @php
                            $proofs = ($delivery->proofs ?? collect())->sortByDesc('id')->take(4);
                        @endphp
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
                            $shipMapUrl = $shipHasCoords ? ('https://www.google.com/maps/search/?api=1&query='.urlencode($shipLat.','.$shipLng)) : null;
                        @endphp
                        @if (! empty($order->shipping_address['line1']) || ! empty($order->shipping_address['city']))
                            <div class="mt-2">{{ $order->shipping_address['line1'] ?? '' }}</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">{{ $order->shipping_address['city'] ?? '' }}</div>
                        @else
                            <div class="mt-2 text-xs text-gray-500 dark:text-gray-400">Using device location.</div>
                        @endif
                        @if ($shipMapUrl)
                            <a href="{{ $shipMapUrl }}" target="_blank" rel="noopener" class="mt-3 inline-flex rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs font-bold text-gray-700 hover:bg-gray-50 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">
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
    <script>
        (() => {
            const root = document.getElementById('deliveryTrackingRoot');
            if (!root) return;

            const url = @json(route('orders.tracking', $order));

            const el = (id) => document.getElementById(id);
            const setText = (id, text) => {
                const node = el(id);
                if (node) node.textContent = text ?? '';
            };
            const show = (id) => {
                const node = el(id);
                if (node) node.classList.remove('hidden');
            };
            const hide = (id) => {
                const node = el(id);
                if (node) node.classList.add('hidden');
            };

            const humanize = (value) => (value || '').toString().replaceAll('_', ' ');
            const fmt = (iso) => {
                if (!iso) return '—';
                const d = new Date(iso);
                if (Number.isNaN(d.getTime())) return '—';
                return d.toLocaleString(undefined, { month: 'short', day: '2-digit', hour: '2-digit', minute: '2-digit' });
            };

            const renderIssues = (issues) => {
                const card = el('deliveryIssuesCard');
                const wrap = el('deliveryIssues');
                if (!wrap || !card) return;

                if (!Array.isArray(issues) || issues.length === 0) {
                    card.classList.add('hidden');
                    wrap.innerHTML = '';
                    return;
                }

                card.classList.remove('hidden');
                wrap.innerHTML = issues.map((i) => `
                    <div class="rounded-2xl bg-gray-50 p-3">
                        <div class="flex items-center justify-between gap-3">
                            <div class="text-xs font-bold text-gray-700">${humanize(i.type)}</div>
                            <div class="text-[11px] text-gray-500">${fmt(i.created_at)}</div>
                        </div>
                        <div class="mt-1 text-xs text-gray-600 whitespace-pre-line"></div>
                    </div>
                `).join('');

                // Fill descriptions safely (no HTML injection)
                [...wrap.querySelectorAll('.whitespace-pre-line')].forEach((node, idx) => {
                    node.textContent = (issues[idx]?.description ?? '').toString();
                });
            };

            const renderProofs = (status, proofs) => {
                const card = el('deliveryProofsCard');
                const wrap = el('deliveryProofs');
                if (!wrap || !card) return;

                if (status !== 'delivered' || !Array.isArray(proofs) || proofs.length === 0) {
                    card.classList.add('hidden');
                    wrap.innerHTML = '';
                    return;
                }

                card.classList.remove('hidden');
                wrap.innerHTML = proofs.map((p) => `
                    <a href="${p.url}" target="_blank" rel="noopener" class="block overflow-hidden rounded-2xl bg-gray-50">
                        <img src="${p.url}" alt="Proof photo" class="h-24 w-full object-cover" loading="lazy" />
                    </a>
                `).join('');
            };

            const applyDelivery = (delivery) => {
                const notAssigned = el('deliveryNotAssigned');

                if (!delivery) {
                    if (notAssigned) notAssigned.classList.remove('hidden');
                    return;
                }

                if (notAssigned) notAssigned.classList.add('hidden');

                setText('deliveryStatus', humanize(delivery.status));
                setText('deliveryTrackingNumber', delivery.tracking_number ?? '');

                if (delivery.estimated_delivery_at) {
                    show('deliveryEtaRow');
                    setText('deliveryEta', fmt(delivery.estimated_delivery_at));
                } else {
                    hide('deliveryEtaRow');
                }

                if (delivery.eta_note) {
                    show('deliveryEtaNote');
                    setText('deliveryEtaNote', `Note: ${delivery.eta_note}`);
                } else {
                    hide('deliveryEtaNote');
                }

                if (delivery.rider?.name) {
                    show('deliveryRiderRow');
                    setText('deliveryRiderName', delivery.rider.name);
                } else {
                    hide('deliveryRiderRow');
                }

                if (delivery.rider?.phone && ['out_for_delivery', 'delivered'].includes(delivery.status)) {
                    show('deliveryRiderCallRow');
                    const call = el('deliveryRiderCall');
                    if (call) call.setAttribute('href', `tel:${delivery.rider.phone}`);
                } else {
                    hide('deliveryRiderCallRow');
                }

                if (delivery.location?.map_url && delivery.location?.at) {
                    show('deliveryLocationRow');
                    const link = el('deliveryLocationLink');
                    if (link) link.setAttribute('href', delivery.location.map_url);
                    setText('deliveryLocationUpdated', `Updated ${fmt(delivery.location.at)}`);
                } else {
                    hide('deliveryLocationRow');
                    hide('deliveryLocationUpdated');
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
                    const res = await fetch(url, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' });
                    if (!res.ok) return;
                    const data = await res.json();
                    if (!data || data.ok !== true) return;
                    applyDelivery(data.delivery);
                } catch (_) {
                    // ignore transient errors
                }
            };

            const start = () => {
                poll();
                timer = setInterval(poll, 15000);
            };

            const stop = () => {
                if (timer) clearInterval(timer);
                timer = null;
            };

            document.addEventListener('visibilitychange', () => {
                if (document.hidden) stop();
                else start();
            });

            start();
        })();
    </script>
@endpush
