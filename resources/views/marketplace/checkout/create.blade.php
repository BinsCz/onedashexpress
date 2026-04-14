<x-market-layout>
    <div class="flex items-center justify-between">
        <h1 class="text-lg font-black">Checkout</h1>
        <a href="{{ route('cart.index') }}" class="text-sm font-semibold text-market-orange hover:underline">← Back to cart</a>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-12">
        <section class="lg:col-span-7">
            <div class="rounded-3xl bg-white p-6 shadow-sm dark:border dark:border-gray-800 dark:bg-gray-900">
                <div class="text-sm font-black">Delivery Address</div>

                <form id="checkoutForm" action="{{ route('checkout.store') }}" method="POST" class="mt-4 space-y-4">
                    @csrf

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="text-xs font-semibold text-gray-600 dark:text-gray-400">Full name</label>
                            <input name="address[name]" value="{{ old('address.name', auth()->user()->name) }}" class="mt-1 w-full rounded-2xl border-gray-200 bg-white text-sm text-gray-900 focus:border-market-orange focus:ring-market-orange/20 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-100" />
                            <x-input-error :messages="$errors->get('address.name')" class="mt-2" />
                        </div>
                        <div>
                            <label class="text-xs font-semibold text-gray-600 dark:text-gray-400">Phone</label>
                            <input name="address[phone]" value="{{ old('address.phone', auth()->user()->phone) }}" class="mt-1 w-full rounded-2xl border-gray-200 bg-white text-sm text-gray-900 focus:border-market-orange focus:ring-market-orange/20 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-100" />
                            <x-input-error :messages="$errors->get('address.phone')" class="mt-2" />
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="text-xs font-semibold text-gray-600 dark:text-gray-400">Voucher code (optional)</label>
                            <input name="voucher_code" value="{{ old('voucher_code') }}" class="mt-1 w-full rounded-2xl border-gray-200 bg-white text-sm uppercase tracking-wider text-gray-900 focus:border-market-orange focus:ring-market-orange/20 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-100" placeholder="WELCOME10" />
                            <x-input-error :messages="$errors->get('voucher_code')" class="mt-2" />
                        </div>
                        <div>
                            <label class="text-xs font-semibold text-gray-600 dark:text-gray-400">Notes (optional)</label>
                            <input name="address[notes]" value="{{ old('address.notes', auth()->user()->address['notes'] ?? '') }}" class="mt-1 w-full rounded-2xl border-gray-200 bg-white text-sm text-gray-900 focus:border-market-orange focus:ring-market-orange/20 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-100" placeholder="Landmark, building, etc." />
                            <x-input-error :messages="$errors->get('address.notes')" class="mt-2" />
                        </div>
                    </div>

                    <div class="rounded-3xl border border-gray-100 bg-gray-50 p-4 dark:border-gray-800 dark:bg-gray-950">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <div class="text-sm font-black text-gray-900 dark:text-gray-100">Drop-off location</div>
                                <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Required. Riders will use this to deliver your order.</div>
                            </div>
                            <button type="button" id="useLocationBtn" class="inline-flex rounded-xl bg-gray-900 px-4 py-2 text-xs font-bold text-white hover:bg-gray-800">
                                Use my location
                            </button>
                        </div>

                        <input type="hidden" name="address[lat]" id="addressLat" value="{{ old('address.lat') }}" />
                        <input type="hidden" name="address[lng]" id="addressLng" value="{{ old('address.lng') }}" />
                        <div class="mt-3 grid gap-3 sm:grid-cols-2">
                            <div class="rounded-2xl border border-gray-100 bg-white px-4 py-3 text-sm dark:border-gray-800 dark:bg-gray-900">
                                <div class="text-[11px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">Latitude</div>
                                <div id="latPreview" class="mt-1 font-mono text-xs text-gray-800 dark:text-gray-100">—</div>
                            </div>
                            <div class="rounded-2xl border border-gray-100 bg-white px-4 py-3 text-sm dark:border-gray-800 dark:bg-gray-900">
                                <div class="text-[11px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">Longitude</div>
                                <div id="lngPreview" class="mt-1 font-mono text-xs text-gray-800 dark:text-gray-100">—</div>
                            </div>
                        </div>

                        <!-- Map Preview -->
                        <div id="dropoffMap" class="mt-3 h-48 rounded-2xl border border-gray-100 hidden dark:border-gray-800" style="min-height: 192px;"></div>
                        <div id="mapAddress" class="mt-2 text-xs text-gray-600 dark:text-gray-300 hidden"></div>

                        <div id="locationStatus" class="mt-3 text-sm font-semibold text-gray-800 dark:text-gray-100" role="alert"></div>
                        <div id="locationDiag" class="mt-1 text-[11px] text-gray-500 dark:text-gray-400"></div>
                        <x-input-error :messages="$errors->get('address.lat')" class="mt-2" />
                        <x-input-error :messages="$errors->get('address.lng')" class="mt-2" />
                    </div>

                    <div class="pt-2">
                        <button id="placeOrderBtn" class="w-full rounded-2xl bg-market-orange px-4 py-3 text-sm font-black text-white hover:bg-market-orange/90">
                            Place Order
                        </button>
                        <div class="mt-2 text-xs text-gray-500 dark:text-gray-400">Your location will help riders find you faster. Allow location access when prompted.</div>
                    </div>
                </form>
            </div>
        </section>

        <aside class="lg:col-span-5">
            @php
                $subtotal = $items->sum(function ($i) {
                    $p = $i->product;
                    $fs = $p->activeFlashSale ?? null;
                    $unit = $fs ? (float) $fs->flash_price : (float) $p->price;
                    return $unit * (int) $i->quantity;
                });
            @endphp
            <div class="sticky top-24 rounded-3xl bg-white p-6 shadow-sm dark:border dark:border-gray-800 dark:bg-gray-900">
                <div class="text-sm font-black">Items ({{ $items->count() }})</div>
                <div class="mt-4 space-y-3">
                    @foreach ($items as $item)
                        <div class="flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <div class="truncate text-sm font-semibold">{{ $item->product->name }}</div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">Qty {{ (int) $item->quantity }}</div>
                            </div>
                            <div class="text-sm font-bold text-market-orange">
                                ₱{{ number_format(((float) ($item->product->activeFlashSale?->flash_price ?? $item->product->price)) * (int) $item->quantity, 2) }}
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-5 space-y-2 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600 dark:text-gray-400">Subtotal</span>
                        <span class="font-bold">₱{{ number_format((float) $subtotal, 2) }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600 dark:text-gray-400">Shipping</span>
                        <span class="font-bold">₱0.00</span>
                    </div>
                    <div class="h-px bg-gray-100 dark:bg-gray-800"></div>
                    <div class="flex items-center justify-between text-base">
                        <span class="font-black">Total</span>
                        <span class="font-black text-market-orange">₱{{ number_format((float) $subtotal, 2) }}</span>
                    </div>
                </div>

                <div class="mt-3 text-xs text-gray-500 dark:text-gray-400">
                    Voucher discounts applied if valid.
                </div>
            </div>
        </aside>
    </div>
</x-market-layout>

@push('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        (() => {
            const form = document.getElementById('checkoutForm');
            const btn = document.getElementById('useLocationBtn');
            const latEl = document.getElementById('addressLat');
            const lngEl = document.getElementById('addressLng');
            const statusEl = document.getElementById('locationStatus');
            const placeOrderBtn = document.getElementById('placeOrderBtn');
            const latPreview = document.getElementById('latPreview');
            const lngPreview = document.getElementById('lngPreview');
            const diagEl = document.getElementById('locationDiag');
            const mapEl = document.getElementById('dropoffMap');
            const addrEl = document.getElementById('mapAddress');
            if (!form || !btn || !latEl || !lngEl || !statusEl || !mapEl) return;

            let map = null;
            let marker = null;

            const STORAGE_KEY = 'checkout_dropoff_coords';
            const setStatus = (t) => { statusEl.textContent = t || ''; statusEl.classList.add('block'); };
            const clearStatus = () => { statusEl.textContent = ''; statusEl.classList.remove('block'); };
            const setDiag = (t) => { diagEl.textContent = t || ''; };
            const hasCoords = () => !!(latEl.value && lngEl.value);
            const syncPreview = () => {
                latPreview.textContent = latEl.value || '—';
                lngPreview.textContent = lngEl.value || '—';
            };
            const saveStorage = () => {
                if (hasCoords()) {
                    localStorage.setItem(STORAGE_KEY, JSON.stringify({ lat: latEl.value, lng: lngEl.value }));
                }
            };
            const loadStorage = () => {
                try {
                    const saved = localStorage.getItem(STORAGE_KEY);
                    if (saved) {
                        const { lat, lng } = JSON.parse(saved);
                        if (typeof lat === 'string' && typeof lng === 'string') {
                            latEl.value = lat;
                            lngEl.value = lng;
                            syncPreview();
                            updateMap();
                            setStatus(`Restored location from this device.`);
                            return true;
                        }
                    }
                } catch (e) {}
                return false;
            };

            const reverseGeocode = async (lat, lng) => {
                try {
                    const res = await fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json&addressdetails=1`, {
                        headers: { 'User-Agent': 'OneDashExpress/1.0' }
                    });
                    if (!res.ok) return '';
                    const data = await res.json();
                    return data.display_name || `${data.address?.road || 'Unknown'}, ${data.address?.city || ''}`;
                } catch (e) {
                    return '';
                }
            };

            const updateMap = async () => {
                if (!hasCoords() || typeof window.L === 'undefined') return;

                const lat = parseFloat(latEl.value);
                const lng = parseFloat(lngEl.value);
                if (isNaN(lat) || isNaN(lng)) return;

                mapEl.classList.remove('hidden');

                if (!map) {
                    map = window.L.map('dropoffMap').setView([lat, lng], 16);
                    window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '© OpenStreetMap'
                    }).addTo(map);
                } else {
                    map.setView([lat, lng], 16);
                }

                if (marker) marker.remove();
                marker = window.L.marker([lat, lng]).addTo(map)
                    .bindPopup('Your drop-off location')
                    .openPopup();

                // Reverse geocode
                const address = await reverseGeocode(lat, lng);
                if (address) {
                    addrEl.textContent = `Approx: ${address}`;
                    addrEl.classList.remove('hidden');
                }
            };

            const savePosition = async (pos) => {
                const lat = pos?.coords?.latitude;
                const lng = pos?.coords?.longitude;
                if (typeof lat === 'number' && typeof lng === 'number') {
                    latEl.value = lat.toFixed(7);
                    lngEl.value = lng.toFixed(7);
                    syncPreview();
                    saveStorage();
                    await updateMap();
                    setStatus(`Location set! Accuracy ~${Math.round(pos.coords.accuracy)}m`);
                    setTimeout(clearStatus, 3000);
                    return true;
                }
                setStatus('Invalid location data.');
                return false;
            };

            const requestLocation = async () => {
                if (!navigator.geolocation) {
                    setStatus('Geolocation not supported.');
                    setDiag('navigator.geolocation missing');
                    return;
                }

                setDiag(`Origin: ${window.location.origin} | Secure: ${window.isSecureContext}`);
                setStatus('Getting your location...');
                btn.textContent = 'Locating...';
                btn.disabled = true;

                const options = { enableHighAccuracy: true, maximumAge: 5 * 60 * 1000, timeout: 15000 };
                navigator.geolocation.getCurrentPosition(savePosition, (err) => {
                    const code = err.code;
                    let msg = err.message || 'Location unavailable.';
                    if (code === 1) msg = 'Location blocked. Enable in browser/site settings.';
                    else if (code === 2) msg = 'No GPS signal. Try outdoors.';
                    else if (code === 3) msg = 'Request timeout. Retry.';
                    setStatus(msg);
                    setDiag(`Error ${code}`);
                    btn.textContent = 'Retry location';
                    btn.disabled = false;
                }, options);
            };

            btn.addEventListener('click', requestLocation);

            // Init
            syncPreview();
            if (!loadStorage()) {
                setStatus('Click "Use my location" or allow access.');
            }

            // Auto if permitted
            if (navigator.permissions) {
                navigator.permissions.query({ name: 'geolocation' }).then((p) => {
                    if (p.state === 'granted' && !hasCoords()) requestLocation();
                });
            }

            form.addEventListener('submit', (e) => {
                if (!hasCoords()) {
                    e.preventDefault();
                    setStatus('Location required! Click "Use my location".');
                    btn.scrollIntoView({ block: 'center' });
                    return;
                }
                placeOrderBtn.disabled = true;
                placeOrderBtn.textContent = 'Placing...';
            });

        })();
    </script>
