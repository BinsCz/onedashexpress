<x-market-layout>
    <div class="flex items-center justify-between">
        <h1 class="text-lg font-black">Checkout</h1>
        <a href="{{ route('cart.index') }}" class="text-sm font-semibold text-market-orange hover:underline">← Back to cart</a>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-12">
        <section class="lg:col-span-7">
            <div class="rounded-3xl bg-white p-6 shadow-sm dark:border dark:border-gray-800 dark:bg-gray-900">
                <div class="text-sm font-black mb-4">Delivery Address</div>

                <form id="checkoutForm" method="POST" action="{{ route('checkout.store') }}" class="space-y-4">
                    @csrf

                    <!-- Delivery Info -->
                    <div class="space-y-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Full Name *</label>
                            <input type="text" name="address[name]" required 
                                   class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm shadow-sm focus:border-market-orange focus:ring-1 focus:ring-market-orange dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                                   placeholder="John Doe" value="{{ old('address.name') }}">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Phone Number *</label>
                            <input type="tel" name="address[phone]" required 
                                   class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm shadow-sm focus:border-market-orange focus:ring-1 focus:ring-market-orange dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                                   placeholder="+63 912 345 6789" value="{{ old('address.phone') }}">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Street Address</label>
                            <input type="text" name="address[line1]" 
                                   class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm shadow-sm focus:border-market-orange focus:ring-1 focus:ring-market-orange dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                                   placeholder="123 Sample St" value="{{ old('address.line1') }}">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">City</label>
                            <input type="text" name="address[city]" 
                                   class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm shadow-sm focus:border-market-orange focus:ring-1 focus:ring-market-orange dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                                   placeholder="Cebu City" value="{{ old('address.city') }}">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Order Notes</label>
                            <textarea name="address[notes]" rows="2"
                                   class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm shadow-sm focus:border-market-orange focus:ring-1 focus:ring-market-orange dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                                   placeholder="e.g., Call before arrival, leave at gate...">{{ old('address.notes') }}</textarea>
                        </div>
                    </div>

                    <!-- LOCATION CARD -->
                    <div class="rounded-3xl border border-gray-100 bg-gray-50 p-4 dark:border-gray-800 dark:bg-gray-950">
                        <div class="flex justify-between items-center mb-3">
                            <div>
                                <div class="text-sm font-black">Drop-off Location *</div>
                                <div class="text-xs text-gray-500">Click to set exact delivery spot</div>
                            </div>
                            <button type="button" id="useLocationBtn"
                                class="bg-gray-900 text-white px-4 py-2 rounded-xl text-xs font-bold hover:bg-gray-800">
                                Use My Location
                            </button>
                        </div>

                        <!-- Hidden coords -->
                        <input type="hidden" name="address[lat]" id="addressLat" required>
                        <input type="hidden" name="address[lng]" id="addressLng" required>

                        <!-- Preview -->
                        <div class="grid grid-cols-2 gap-3 mb-4">
                            <div class="bg-white p-3 rounded-xl text-xs">
                                LAT: <span id="latPreview">—</span>
                            </div>
                            <div class="bg-white p-3 rounded-xl text-xs">
                                LNG: <span id="lngPreview">—</span>
                            </div>
                        </div>

                        <!-- MAP -->
                        <div id="dropoffMap"
                            class="w-full rounded-2xl border border-gray-200 shadow-sm dark:border-gray-800"
                            style="height: 300px;">
                        </div>

                        <div id="mapAddress" class="mt-2 text-xs text-gray-600 hidden"></div>
                        <div id="locationStatus" class="mt-2 text-sm font-semibold"></div>
                    </div>

                    <!-- VOUCHER -->
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Voucher Code (optional)</label>
                        <input type="text" name="voucher_code" maxlength="50"
                               class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm shadow-sm focus:border-market-orange focus:ring-1 focus:ring-market-orange dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                               placeholder="SAVE10" value="{{ old('voucher_code') }}">
                    </div>

                    <!-- RIDER SELECTION -->
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-2 font-black">Choose a Rider *</label>
                        @if ($riders->isEmpty())
                            <div class="rounded-2xl border border-dashed border-gray-200 bg-gray-50 p-4 text-sm text-gray-600 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-400">
                                No riders available at the moment.
                            </div>
                        @else
                            <div class="space-y-3">
                                @foreach ($riders as $rider)
                                    @php
                                        $percentage = $rider['stats']['percentage'] ?? 0;
                                        $total = $rider['stats']['total'] ?? 0;
                                        $isSelected = old('rider_id') == $rider['id'];
                                    @endphp
                                    <label class="flex items-start gap-3 p-4 rounded-xl border border-gray-200 cursor-pointer hover:border-gray-300 dark:border-gray-700 dark:hover:border-gray-600 {{ $isSelected ? 'bg-gray-50 border-gray-300 ring-2 ring-market-orange/20' : '' }}">
                                        <input type="radio" name="rider_id" value="{{ $rider['id'] }}" class="mt-1" {{ $isSelected ? 'checked' : '' }} required>
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center justify-between gap-2">
                                                <div class="font-bold text-sm">{{ $rider['name'] }}</div>
                                                <div class="shrink-0 inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2 py-0.5 text-[11px] font-bold text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300">
                                                    {{ $percentage }}% active
                                                </div>
                                            </div>
                                            @if ($rider['phone'])
                                                <div class="text-xs text-gray-500 mt-0.5">{{ $rider['phone'] }}</div>
                                            @endif
                                            <div class="mt-2">
                                                <div class="h-1.5 w-full rounded-full bg-gray-100 dark:bg-gray-800 overflow-hidden">
                                                    <div class="h-full rounded-full bg-emerald-500 transition-all" style="width: {{ $percentage }}%"></div>
                                                </div>
                                                <div class="mt-1 text-[11px] text-gray-400">{{ $rider['stats']['delivered'] ?? 0 }} of {{ $total }} deliveries completed</div>
                                            </div>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        @endif
                        @error('rider_id')
                            <div class="mt-2 rounded-2xl bg-red-50 border border-red-200 p-4 text-sm text-red-800 dark:bg-red-900/20 dark:border-red-800 dark:text-red-200">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- PAYMENT -->
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-2 font-black">Payment Method</label>
                        <div class="grid grid-cols-2 gap-3">
                            <label class="flex items-center p-3 rounded-xl border border-gray-200 cursor-pointer hover:border-gray-300 dark:border-gray-700 dark:hover:border-gray-600
                                         {{ old('payment_method') == 'cash' ? 'bg-gray-50 border-gray-300 ring-2 ring-market-orange/20' : '' }}">
                                <input type="radio" name="payment_method" value="cash" class="mr-3" {{ old('payment_method') != 'gcash' ? 'checked' : '' }}>
                                <div>
                                    <div class="font-bold text-sm">Cash on Delivery</div>
                                    <div class="text-xs text-gray-500">Pay when delivered</div>
                                </div>
                            </label>
                            <label class="flex items-center p-3 rounded-xl border border-gray-200 cursor-pointer hover:border-gray-300 dark:border-gray-700 dark:hover:border-gray-600
                                         {{ old('payment_method') == 'gcash' ? 'bg-gray-50 border-gray-300 ring-2 ring-market-orange/20' : '' }}">
                                <input type="radio" name="payment_method" value="gcash" class="mr-3">
                                <div>
                                    <div class="font-bold text-sm">GCash</div>
                                    <div class="text-xs text-gray-500">Pay now</div>
                                </div>
                            </label>
                        </div>
                    </div>

                    @error('address.*')
                        <div class="rounded-2xl bg-red-50 border border-red-200 p-4 text-sm text-red-800 dark:bg-red-900/20 dark:border-red-800 dark:text-red-200">
                            {{ $message }}
                        </div>
                    @enderror

                    <button id="placeOrderBtn" type="submit"
                        class="w-full bg-market-orange text-white py-4 rounded-2xl font-black text-lg shadow-lg hover:bg-market-orange/90 disabled:opacity-50 disabled:cursor-not-allowed"
                        disabled>
                        <span id="placeOrderText">Place Order</span>
                        <span id="placeOrderSpinner" class="hidden ml-2">⏳ Processing...</span>
                    </button>
                </form>
            </div>
        </section>

        <aside class="lg:col-span-5 space-y-6">
            <!-- CART SUMMARY -->
            <div class="rounded-3xl bg-white p-6 shadow-sm dark:border dark:border-gray-800 dark:bg-gray-900">
                <div class="text-sm font-black mb-4">Order Summary</div>
                @php $subtotal = $items->sum(fn($item) => $item->product->price * $item->quantity); @endphp
                <div class="space-y-3 divide-y divide-gray-100 dark:divide-gray-800">
                    <div class="flex justify-between py-2">
                        <span class="text-sm">Items ({{ $items->count() }})</span>
                        <span class="font-bold">₱{{ number_format($subtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between py-2">
                        <span class="text-sm">Shipping</span>
                        <span class="font-bold text-green-600">FREE</span>
                    </div>
                    <div class="flex justify-between pt-2 font-black text-lg">
                        <span>Total</span>
                        <span class="text-market-orange">₱{{ number_format($subtotal, 2) }}</span>
                    </div>
                </div>

                <!-- ITEMS LIST -->
                <div class="mt-6 divide-y divide-gray-100 dark:divide-gray-800 max-h-96 overflow-y-auto">
                    @foreach($items as $item)
                        <div class="py-3 flex items-center gap-3">
                            <div class="w-16 h-16 bg-gray-100 rounded-xl overflow-hidden flex-shrink-0">
                                <img src="{{ $item->product->images->first?->getUrl('thumb') ?? '/placeholder-shop.jpg' }}" 
                                     alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="font-semibold text-sm leading-tight">{{ Str::limit($item->product->name, 40) }}</div>
                                <div class="text-xs text-gray-500 mt-1">by {{ $item->product->shop->name }}</div>
                                <div class="text-xs text-gray-500 mt-1">{{ $item->quantity }} × ₱{{ number_format($item->product->price, 2) }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </aside>
    </div>
</x-market-layout>

<!-- Leaflet CSS/JS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
(() => {
    const btn = document.getElementById('useLocationBtn');
    const latEl = document.getElementById('addressLat');
    const lngEl = document.getElementById('addressLng');
    const latPreview = document.getElementById('latPreview');
    const lngPreview = document.getElementById('lngPreview');
    const statusEl = document.getElementById('locationStatus');
    const mapEl = document.getElementById('dropoffMap');
    const addrEl = document.getElementById('mapAddress');
    const placeOrderBtn = document.getElementById('placeOrderBtn');
    const placeOrderText = document.getElementById('placeOrderText');
    const placeOrderSpinner = document.getElementById('placeOrderSpinner');
    const form = document.getElementById('checkoutForm');

    let map = null;
    let marker = null;
    let locationSet = false;

    // INIT MAP (Cebu default)
    map = L.map('dropoffMap').setView([10.3157, 123.8854], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap'
    }).addTo(map);

    function updatePreview(lat, lng) {
        latPreview.textContent = parseFloat(lat).toFixed(6);
        lngPreview.textContent = parseFloat(lng).toFixed(6);
    }

    async function reverseGeocode(lat, lng) {
        try {
            const res = await fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json&addressdetails=1`);
            const data = await res.json();
            return data.display_name || '';
        } catch {
            return '';
        }
    }

    function setLocation(lat, lng) {
        latEl.value = lat;
        lngEl.value = lng;
        locationSet = true;
        updatePreview(lat, lng);

        if (marker) marker.remove();
        marker = L.marker([lat, lng]).addTo(map)
            .bindPopup('Drop-off location')
            .openPopup();

        map.setView([lat, lng], 16);
        map.invalidateSize();

        reverseGeocode(lat, lng).then(address => {
            if (address) {
                addrEl.textContent = address;
                addrEl.classList.remove('hidden');
            }
        });

        statusEl.textContent = '✅ Location ready';
        statusEl.classList.add('text-green-600');
        updateButtonState();
    }

    function updateButtonState() {
        const hasLocation = latEl.value && lngEl.value;
        const hasName = form.querySelector('input[name="address[name]"]').value.trim();
        const hasPhone = form.querySelector('input[name="address[phone]"]').value.trim();
        const hasRider = form.querySelector('input[name="rider_id"]:checked') !== null;
        placeOrderBtn.disabled = !(hasLocation && hasName && hasPhone && hasRider);
    }

    // Use current location
    btn.addEventListener('click', () => {
        if (!navigator.geolocation) {
            statusEl.textContent = 'Geolocation not supported';
            return;
        }

        statusEl.textContent = 'Getting location...';
        statusEl.classList.remove('text-green-600');

        navigator.geolocation.getCurrentPosition(
            pos => setLocation(pos.coords.latitude, pos.coords.longitude),
            () => statusEl.textContent = 'Failed to get location. Please pick manually.'
        );
    });

    // Form events
    form.addEventListener('input', updateButtonState);
    form.addEventListener('submit', () => {
        placeOrderBtn.disabled = true;
        placeOrderText.classList.add('hidden');
        placeOrderSpinner.classList.remove('hidden');
    });
})();
</script>
