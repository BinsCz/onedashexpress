<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header :title="($delivery->tracking_number ?? ('DEL-'.$delivery->id))" subtitle="Delivery details">
            <x-slot name="actions">
                <a href="{{ route('rider.deliveries.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm font-bold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">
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
        $hasCoords = isset($address['lat'], $address['lng']) && is_numeric($address['lat']) && is_numeric($address['lng']);
        $mapUrl = $hasCoords
            ? ('https://www.google.com/maps/search/?api=1&query='.urlencode($address['lat'].','.$address['lng']))
            : ($addressLine !== '' ? ('https://www.google.com/maps/search/?api=1&query='.urlencode($addressLine)) : null);

        $locationUrl = $delivery->last_lat && $delivery->last_lng
            ? ('https://www.google.com/maps/search/?api=1&query='.urlencode($delivery->last_lat.','.$delivery->last_lng))
            : null;

        $current = $delivery->status->value;
        $next = match ($current) {
            'preparing' => 'picked_up',
            'picked_up' => 'out_for_delivery',
            'out_for_delivery' => 'delivered',
            default => null,
        };

        $nextLabel = match ($next) {
            'picked_up' => 'Mark as picked up',
            'out_for_delivery' => 'Start delivery',
            'delivered' => 'Mark as delivered',
            default => null,
        };

        $nextBtnClass = match ($next) {
            'picked_up' => 'bg-blue-600 hover:bg-blue-700',
            'out_for_delivery' => 'bg-purple-600 hover:bg-purple-700',
            'delivered' => 'bg-emerald-600 hover:bg-emerald-700',
            default => 'bg-gray-900 hover:bg-gray-800',
        };
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <x-flash-messages />

        <div class="flex flex-wrap items-center gap-2">
            <x-delivery-status-badge :status="$delivery->status" />
            <div class="text-sm text-gray-600 dark:text-gray-300">
                {{ $delivery->order->shop->name ?? '—' }} &middot; {{ $delivery->order->order_number ?? '' }}
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-12">
            <div class="lg:col-span-8 space-y-6">
                <x-ui.card padding="p-0" class="overflow-hidden">
                    <div class="border-b border-gray-100 px-6 py-4 dark:border-gray-800">
                        <div class="text-sm font-semibold">Stops</div>
                    </div>
                    <div class="grid gap-4 p-6 sm:grid-cols-2">
                        <div class="rounded-2xl border border-gray-100 bg-gray-50 p-5 dark:border-gray-800 dark:bg-gray-950">
                            <div class="text-xs font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">Pickup</div>
                            <div class="mt-2 text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $delivery->order->shop->name ?? '—' }}</div>
                            <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Order {{ $delivery->order->order_number ?? '' }}</div>
                        </div>
                        <div class="rounded-2xl border border-gray-100 bg-gray-50 p-5 dark:border-gray-800 dark:bg-gray-950">
                            <div class="text-xs font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">Drop-off</div>
                            <div class="mt-2 text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $address['name'] ?? '—' }}</div>
                            <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $address['phone'] ?? '' }}</div>
                            <div class="mt-2 text-sm text-gray-800 dark:text-gray-200">{{ $address['line1'] ?? '' }}</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">{{ $address['city'] ?? '' }}</div>
                            <div class="mt-3 flex flex-wrap gap-2">
                                @if (! empty($address['phone']))
                                    <a href="tel:{{ $address['phone'] }}" class="inline-flex rounded-xl bg-gray-900 px-3 py-2 text-xs font-bold text-white hover:bg-gray-800">Call</a>
                                @endif
                                @if ($mapUrl)
                                    <a href="{{ $mapUrl }}" target="_blank" rel="noopener" class="inline-flex rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs font-bold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">
                                        Open in Maps
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </x-ui.card>

                <x-ui.card padding="p-0" class="overflow-hidden">
                    <div class="border-b border-gray-100 px-6 py-4 dark:border-gray-800">
                        <div class="text-sm font-semibold">Order items</div>
                    </div>
                    <div class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach ($delivery->order->items as $item)
                            <div class="flex items-center justify-between gap-3 px-6 py-4">
                                <div class="flex min-w-0 items-center gap-3">
                                    <div class="h-12 w-12 overflow-hidden rounded-xl bg-gray-100 ring-1 ring-gray-200 dark:bg-gray-800 dark:ring-gray-700">
                                        @if ($item->product?->thumbnail_path)
                                            <img src="{{ asset('storage/'.$item->product->thumbnail_path) }}" alt="{{ $item->product_name }}" class="h-full w-full object-cover" loading="lazy" />
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <div class="truncate text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $item->product_name }}</div>
                                    </div>
                                </div>
                                <div class="shrink-0 text-xs text-gray-500 dark:text-gray-400">Qty {{ (int) $item->quantity }}</div>
                            </div>
                        @endforeach
                    </div>
                </x-ui.card>

                @php
                    $seller = $delivery->order->shop?->owner;
                @endphp
                <x-ui.card>
                    @include('partials.delivery-chat', [
                        'delivery' => $delivery,
                        'title' => 'Chat with seller',
                        'subtitle' => $seller ? ('Seller: '.$seller->name) : null,
                        'counterpartPhone' => $seller?->phone,
                        'postUrl' => route('rider.deliveries.messages.store', $delivery),
                        'quickMessages' => [
                            "I'm heading to the pickup now.",
                            "I'm at the pickup location.",
                            "I can't find the address. Please confirm the location.",
                        ],
                    ])
                </x-ui.card>

                <x-ui.card>
                    <div class="text-sm font-semibold">ETA sharing</div>
                    <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Set an estimated time to arrive / deliver.</div>

                    <div class="mt-3 rounded-2xl border border-gray-100 bg-gray-50 px-4 py-3 text-sm text-gray-700 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-200">
                        <div class="flex items-center justify-between gap-3">
                            <div class="font-semibold">Current ETA</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">{{ $delivery->estimated_delivery_at?->format('M d, H:i') ?? '—' }}</div>
                        </div>
                        @if ($delivery->eta_note)
                            <div class="mt-2 text-xs text-gray-500 dark:text-gray-400">Note: {{ $delivery->eta_note }}</div>
                        @endif
                    </div>

                    <form method="POST" action="{{ route('rider.deliveries.eta.update', $delivery) }}" class="mt-4 space-y-3">
                        @csrf
                        @method('PUT')
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">Minutes from now</label>
                        <input type="number" name="eta_minutes" min="1" max="360" value="{{ old('eta_minutes', 15) }}" class="w-full rounded-xl border-gray-200 bg-white text-sm focus:border-market-orange focus:ring-market-orange/20 dark:border-gray-700 dark:bg-gray-900" />
                        <x-input-error :messages="$errors->get('eta_minutes')" class="mt-1" />

                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">Note (optional)</label>
                        <input type="text" name="eta_note" value="{{ old('eta_note') }}" class="w-full rounded-xl border-gray-200 bg-white text-sm focus:border-market-orange focus:ring-market-orange/20 dark:border-gray-700 dark:bg-gray-900" placeholder="Traffic / waiting at shop / etc." />
                        <x-input-error :messages="$errors->get('eta_note')" class="mt-1" />

                        <button class="w-full rounded-xl bg-gray-900 px-4 py-3 text-sm font-bold text-white hover:bg-gray-800">Update ETA</button>
                    </form>
                </x-ui.card>

                <x-ui.card>
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <div class="text-sm font-semibold">Live location</div>
                            <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Share your last known location (updates every ~15s while enabled).</div>
                        </div>
                        @if ($locationUrl)
                            <a href="{{ $locationUrl }}" target="_blank" rel="noopener" class="shrink-0 inline-flex rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs font-bold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">
                                View map
                            </a>
                        @endif
                    </div>

                    <div class="mt-3 rounded-2xl border border-gray-100 bg-gray-50 px-4 py-3 text-sm text-gray-700 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-200">
                        <div class="flex items-center justify-between gap-3">
                            <div class="font-semibold">Last update</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">{{ $delivery->last_location_at?->format('M d, H:i') ?? '—' }}</div>
                        </div>
                        <div class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                            {{ $delivery->last_lat && $delivery->last_lng ? ($delivery->last_lat.', '.$delivery->last_lng) : 'No location shared yet.' }}
                        </div>
                    </div>

                    <div class="mt-4 flex flex-wrap gap-2">
                        <button type="button" id="startLocationBtn" class="inline-flex rounded-xl bg-emerald-600 px-4 py-2 text-xs font-bold text-white hover:bg-emerald-700">Start sharing</button>
                        <button type="button" id="stopLocationBtn" class="inline-flex rounded-xl border border-gray-200 bg-white px-4 py-2 text-xs font-bold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">Stop</button>
                        <div id="locationStatus" class="text-xs text-gray-500 dark:text-gray-400 self-center"></div>
                    </div>
                </x-ui.card>

                <x-ui.card>
                    <div class="text-sm font-semibold">Proof of delivery (photo)</div>
                    <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Upload at least one photo before marking the delivery as delivered.</div>

                    <div class="mt-4 grid gap-3 sm:grid-cols-2">
                        @forelse (($delivery->proofs ?? collect())->sortByDesc('id')->take(4) as $proof)
                            <a href="{{ asset('storage/'.$proof->file_path) }}" target="_blank" rel="noopener" class="block overflow-hidden rounded-2xl border border-gray-100 bg-white dark:border-gray-800 dark:bg-gray-900">
                                <img src="{{ asset('storage/'.$proof->file_path) }}" alt="Proof photo" class="h-40 w-full object-cover" loading="lazy" />
                                <div class="px-4 py-2 text-xs text-gray-500 dark:text-gray-400">Uploaded {{ $proof->created_at?->format('M d, H:i') }}</div>
                            </a>
                        @empty
                            <div class="rounded-2xl border border-gray-100 bg-gray-50 px-4 py-3 text-sm text-gray-700 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-200 sm:col-span-2">
                                No proof photos uploaded yet.
                            </div>
                        @endforelse
                    </div>

                    <form method="POST" action="{{ route('rider.deliveries.proofs.store', $delivery) }}" enctype="multipart/form-data" class="mt-4 space-y-3">
                        @csrf
                        <input type="file" name="photo" accept="image/*" class="block w-full text-sm text-gray-700 file:mr-4 file:rounded-xl file:border-0 file:bg-gray-900 file:px-4 file:py-2 file:text-xs file:font-bold file:text-white hover:file:bg-gray-800 dark:text-gray-200" />
                        <x-input-error :messages="$errors->get('photo')" class="mt-1" />
                        <button class="w-full rounded-xl bg-gray-900 px-4 py-3 text-sm font-bold text-white hover:bg-gray-800">Upload photo</button>
                    </form>
                </x-ui.card>

                <x-ui.card>
                    <div class="text-sm font-semibold">Report an issue</div>
                    <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">This will be visible to the seller for quicker resolution.</div>

                    <div class="mt-4 space-y-2">
                        @forelse (($delivery->issues ?? collect())->sortByDesc('id')->take(3) as $issue)
                            <div class="rounded-2xl border border-gray-100 bg-gray-50 px-4 py-3 dark:border-gray-800 dark:bg-gray-950">
                                <div class="flex items-center justify-between gap-3">
                                    <div class="text-xs font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ str_replace('_', ' ', $issue->type) }}</div>
                                    <div class="text-[11px] text-gray-500 dark:text-gray-400">{{ $issue->created_at?->format('M d, H:i') }}</div>
                                </div>
                                <div class="mt-2 text-sm text-gray-800 dark:text-gray-200 whitespace-pre-line">{{ $issue->description }}</div>
                            </div>
                        @empty
                            <div class="rounded-2xl border border-gray-100 bg-gray-50 px-4 py-3 text-sm text-gray-700 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-200">
                                No issues reported.
                            </div>
                        @endforelse
                    </div>

                    <form method="POST" action="{{ route('rider.deliveries.issues.store', $delivery) }}" class="mt-4 space-y-3">
                        @csrf
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">Issue type</label>
                        <select name="type" class="w-full rounded-xl border-gray-200 bg-white text-sm focus:border-market-orange focus:ring-market-orange/20 dark:border-gray-700 dark:bg-gray-900">
                            @foreach (['pickup_delay' => 'Pickup delay','shop_unreachable' => 'Shop unreachable','item_missing' => 'Item missing','address_issue' => 'Address issue','customer_unreachable' => 'Customer unreachable','other' => 'Other'] as $key => $label)
                                <option value="{{ $key }}" @selected(old('type') === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('type')" class="mt-1" />

                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">Description</label>
                        <textarea name="description" rows="3" class="w-full resize-none rounded-2xl border-gray-200 bg-white text-sm focus:border-market-orange focus:ring-market-orange/20 dark:border-gray-700 dark:bg-gray-900" placeholder="What happened?">{{ old('description') }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-1" />

                        <button class="w-full rounded-xl bg-market-orange px-4 py-3 text-sm font-bold text-white hover:bg-market-orange/90">Submit issue</button>
                    </form>
                </x-ui.card>
            </div>

            <div class="lg:col-span-4 space-y-4">
                <x-ui.card>
                    <div class="text-sm font-semibold">Timeline</div>
                    <div class="mt-4 space-y-3 text-sm">
                        <div class="flex items-center justify-between gap-3">
                            <div class="font-semibold text-gray-700 dark:text-gray-200">Preparing</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">{{ $delivery->preparing_at?->format('M d, H:i') ?? '—' }}</div>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <div class="font-semibold text-gray-700 dark:text-gray-200">Picked up</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">{{ $delivery->picked_up_at?->format('M d, H:i') ?? '—' }}</div>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <div class="font-semibold text-gray-700 dark:text-gray-200">Out for delivery</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">{{ $delivery->out_for_delivery_at?->format('M d, H:i') ?? '—' }}</div>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <div class="font-semibold text-gray-700 dark:text-gray-200">Delivered</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">{{ $delivery->delivered_at?->format('M d, H:i') ?? '—' }}</div>
                        </div>
                    </div>
                </x-ui.card>

                <x-ui.card>
                    <div class="text-sm font-semibold">Actions</div>

                    @if ($next)
                        <form method="POST" action="{{ route('rider.deliveries.update', $delivery) }}" class="mt-4">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="{{ $next }}" />
                            <button class="w-full rounded-xl px-4 py-3 text-sm font-bold text-white {{ $nextBtnClass }}">
                                {{ $nextLabel }}
                            </button>
                        </form>
                    @else
                        <div class="mt-4 rounded-2xl border border-gray-100 bg-gray-50 px-4 py-3 text-sm text-gray-700 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-200">
                            No actions available.
                        </div>
                    @endif

                    <form method="POST" action="{{ route('rider.deliveries.update', $delivery) }}" class="mt-4 space-y-3">
                        @csrf
                        @method('PUT')
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">Change status</label>
                        <select name="status" class="w-full rounded-xl border-gray-200 bg-white text-sm focus:border-market-orange focus:ring-market-orange/20 dark:border-gray-700 dark:bg-gray-900">
                            @foreach (['preparing','picked_up','out_for_delivery','delivered'] as $s)
                                @php
                                    $enum = \App\Enums\DeliveryStatus::from($s);
                                    $disabled = ! $delivery->canTransitionTo($enum) && $delivery->status->value !== $s;
                                @endphp
                                <option value="{{ $s }}" @selected($delivery->status->value === $s) @disabled($disabled)>{{ str_replace('_', ' ', $s) }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('status')" class="mt-1" />
                        <button class="w-full rounded-xl bg-gray-900 px-4 py-2 text-sm font-bold text-white hover:bg-gray-800">Save</button>
                    </form>
                </x-ui.card>
            </div>
        </div>
    </div>
</x-app-layout>

@push('scripts')
    <script>
        (() => {
            const startBtn = document.getElementById('startLocationBtn');
            const stopBtn = document.getElementById('stopLocationBtn');
            const statusEl = document.getElementById('locationStatus');

            if (!startBtn || !stopBtn || !statusEl) return;

            const postUrl = @json(route('rider.deliveries.location.update', $delivery));
            const csrf = @json(csrf_token());
            const key = `delivery_location_sharing_{{ $delivery->id }}`;

            let timer = null;

            const setStatus = (text) => { statusEl.textContent = text || ''; };

            const postLocation = async (pos) => {
                const lat = pos?.coords?.latitude;
                const lng = pos?.coords?.longitude;
                if (typeof lat !== 'number' || typeof lng !== 'number') return;

                try {
                    await fetch(postUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({ lat, lng }),
                        credentials: 'same-origin',
                    });
                    setStatus(`Last sent: ${new Date().toLocaleTimeString()}`);
                } catch (e) {
                    setStatus('Failed to send location.');
                }
            };

            const tick = () => {
                if (!navigator.geolocation) {
                    setStatus('Geolocation not supported.');
                    return;
                }

                navigator.geolocation.getCurrentPosition(postLocation, () => {
                    setStatus('Location permission denied.');
                }, { enableHighAccuracy: true, maximumAge: 10000, timeout: 10000 });
            };

            const start = () => {
                localStorage.setItem(key, '1');
                setStatus('Sharing enabled.');
                tick();
                timer = setInterval(tick, 15000);
            };

            const stop = () => {
                localStorage.removeItem(key);
                if (timer) clearInterval(timer);
                timer = null;
                setStatus('Sharing stopped.');
            };

            startBtn.addEventListener('click', start);
            stopBtn.addEventListener('click', stop);

            if (localStorage.getItem(key) === '1') start();
        })();
    </script>
@endpush
