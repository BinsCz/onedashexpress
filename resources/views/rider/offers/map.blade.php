<x-app-layout>
    <x-slot name="header">
        <x-ui.page-header title="Live Map" subtitle="Tap an order pin to accept or decline">
            <x-slot name="actions">
                <a href="{{ route('rider.deliveries.index') }}" class="hidden sm:inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm font-bold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">
                    Deliveries
                </a>
            </x-slot>
        </x-ui.page-header>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
        <x-flash-messages />

        <div class="grid gap-4 lg:grid-cols-12">
            <div class="lg:col-span-8 rounded-3xl border border-gray-100 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <div class="text-sm font-semibold">Available orders</div>
                        <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Pins show buyer drop-off points.</div>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" id="locateMeBtn" class="inline-flex rounded-xl bg-gray-900 px-3 py-2 text-xs font-bold text-white hover:bg-gray-800">My location</button>
                        <button type="button" id="refreshOffersBtn" class="inline-flex rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs font-bold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">Refresh</button>
                        <div id="offersStatus" class="text-xs text-gray-500 dark:text-gray-400"></div>
                    </div>
                </div>

                <div class="mt-3 rounded-3xl overflow-hidden border border-gray-100 dark:border-gray-800">
                    <div id="riderOffersMap" class="h-[72vh] w-full bg-gray-50 dark:bg-gray-950"></div>
                </div>

                <div id="mapHelp" class="mt-3 text-xs text-gray-500 dark:text-gray-400">Checking location…</div>

                <details class="mt-3 rounded-2xl border border-gray-100 bg-gray-50 px-4 py-3 text-xs text-gray-700 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-200">
                    <summary class="cursor-pointer font-semibold">Diagnostics</summary>
                    <div class="mt-3 space-y-1">
                        <div><span class="font-semibold">JS status:</span> <span id="diagJsStatus">Not running</span></div>
                        <div><span class="font-semibold">Origin:</span> <span id="diagOrigin">—</span></div>
                        <div><span class="font-semibold">Secure context:</span> <span id="diagSecure">—</span></div>
                        <div><span class="font-semibold">Geolocation permission:</span> <span id="diagPerm">—</span></div>
                        <div><span class="font-semibold">Leaflet loaded:</span> <span id="diagLeaflet">—</span></div>
                        <div><span class="font-semibold">Last GPS error:</span> <span id="diagGpsError">—</span></div>
                        <div><span class="font-semibold">Offers API:</span> <span id="diagOffers">—</span></div>
                        <div><span class="font-semibold">JS error:</span> <span id="diagJsError">—</span></div>
                    </div>
                </details>
            </div>

            <div class="lg:col-span-4 space-y-4">
                <div class="rounded-3xl border border-gray-100 bg-white p-5 dark:border-gray-800 dark:bg-gray-900">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <div class="text-sm font-semibold">Offer list</div>
                            <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">Click an offer to zoom. You can accept/decline here too.</div>
                        </div>
                        <div id="myLocationStatus" class="text-[11px] text-gray-500 dark:text-gray-400"></div>
                    </div>
                    <div id="offersList" class="mt-4 space-y-2"></div>
                </div>

                <div class="rounded-3xl border border-gray-100 bg-white p-5 dark:border-gray-800 dark:bg-gray-900">
                    <div class="text-sm font-semibold">Orders missing location</div>
                    <div class="mt-2 text-xs text-gray-500 dark:text-gray-400">Buyer didn’t share coordinates at checkout. You can still accept, but you won’t see a pin.</div>
                    <div id="noCoordsList" class="mt-4 space-y-2"></div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<noscript>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
        <div class="rounded-3xl border border-red-200 bg-red-50 p-4 text-sm font-semibold text-red-800">
            JavaScript is disabled in your browser. The live map requires JavaScript to work.
        </div>
    </div>
</noscript>

@push('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <style>
        .leaflet-popup-content { margin: 10px 12px; }
        .leaflet-container a { color: inherit; }
        /* Make the map visible even if Tailwind/Vite assets aren't loaded yet */
        #riderOffersMap { height: 72vh; min-height: 420px; }
    </style>
@endpush

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        (() => {
            const mapEl = document.getElementById('riderOffersMap');
            const statusEl = document.getElementById('offersStatus');
            const noCoordsList = document.getElementById('noCoordsList');
            const offersList = document.getElementById('offersList');
            const locateMeBtn = document.getElementById('locateMeBtn');
            const refreshOffersBtn = document.getElementById('refreshOffersBtn');
            const myLocationStatus = document.getElementById('myLocationStatus');
            const mapHelp = document.getElementById('mapHelp');

            const diagJsStatus = document.getElementById('diagJsStatus');
            const diagOrigin = document.getElementById('diagOrigin');
            const diagSecure = document.getElementById('diagSecure');
            const diagPerm = document.getElementById('diagPerm');
            const diagLeaflet = document.getElementById('diagLeaflet');
            const diagGpsError = document.getElementById('diagGpsError');
            const diagOffers = document.getElementById('diagOffers');
            const diagJsError = document.getElementById('diagJsError');

            const setStatus = (t) => { if (statusEl) statusEl.textContent = t || ''; };
            const setHelp = (t) => { if (mapHelp) mapHelp.textContent = t || ''; };
            const setDiag = (el, t) => { if (el) el.textContent = t || ''; };

            setDiag(diagJsStatus, 'Starting…');

            try {
                if (!mapEl || !statusEl || !noCoordsList || !offersList || !locateMeBtn || !refreshOffersBtn || !myLocationStatus || !mapHelp) {
                    setDiag(diagJsStatus, 'Missing DOM nodes');
                    return;
                }

                const offersUrl = @json(route('rider.offers'));
                const acceptUrlTpl = @json(route('rider.deliveries.accept', ['delivery' => 'DELIVERY_ID']));
                const declineUrlTpl = @json(route('rider.deliveries.decline', ['delivery' => 'DELIVERY_ID']));
                const csrf = @json(csrf_token());

                const hasLeaflet = typeof window.L !== 'undefined' && typeof window.L.map === 'function';
                let map = null;
                const markers = new Map(); // deliveryId -> marker
                let markerGroup = null;

                let hasCentered = false;
                let myMarker = null;
                let myLatLng = null;
                let lastGpsError = '';

            const safe = (v) => (v ?? '').toString();
            const humanize = (v) => safe(v).replaceAll('_', ' ');

            const haversineKm = (a, b) => {
                if (!a || !b) return null;
                const toRad = (x) => (x * Math.PI) / 180;
                const R = 6371;
                const dLat = toRad(b.lat - a.lat);
                const dLng = toRad(b.lng - a.lng);
                const lat1 = toRad(a.lat);
                const lat2 = toRad(b.lat);
                const s = Math.sin(dLat / 2) ** 2 + Math.cos(lat1) * Math.cos(lat2) * (Math.sin(dLng / 2) ** 2);
                return 2 * R * Math.asin(Math.sqrt(s));
            };

            const postJson = async (url, body = {}) => {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json'
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify(body)
                });
                return res;
            };

            const popupHtml = (offer) => {
                const shopName = safe(offer.shop?.name || '');
                const orderNum = safe(offer.order_number || '');
                const name = safe(offer.dropoff?.name || '');
                const phone = safe(offer.dropoff?.phone || '');
                const line1 = safe(offer.dropoff?.line1 || '');
                const city = safe(offer.dropoff?.city || '');
                const hasCoords = !!offer.has_coords;
                const km = hasCoords && myLatLng ? haversineKm(myLatLng, { lat: offer.dropoff.lat, lng: offer.dropoff.lng }) : null;
                const dist = km !== null ? `${km.toFixed(2)} km away` : '';

                return `
                    <div class="space-y-2">
                        <div class="text-sm font-bold">${shopName}</div>
                        <div class="text-xs text-gray-600">${orderNum}${dist ? ` • ${dist}` : ''}</div>
                        <div class="text-xs text-gray-700">${name}</div>
                        <div class="text-xs text-gray-500">${phone}</div>
                        <div class="text-xs text-gray-700">${line1}</div>
                        <div class="text-[11px] text-gray-500">${city}</div>
                        <div class="mt-2 flex gap-2">
                            <button data-action="accept" data-id="${offer.id}" class="rounded-xl bg-emerald-600 px-3 py-2 text-xs font-bold text-white hover:bg-emerald-700">Accept</button>
                            <button data-action="decline" data-id="${offer.id}" class="rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs font-bold text-gray-700 hover:bg-gray-50">Decline</button>
                        </div>
                    </div>
                `;
            };

            const acceptOffer = async (id) => {
                const url = acceptUrlTpl.replace('DELIVERY_ID', id);
                const res = await postJson(url);
                const data = await res.json().catch(() => null);
                if (res.ok && data?.ok && data?.redirect) {
                    window.location.href = data.redirect;
                    return true;
                }
                alert(data?.message || 'Unable to accept. Please refresh.');
                return false;
            };

            const declineOffer = async (id) => {
                const url = declineUrlTpl.replace('DELIVERY_ID', id);
                const res = await postJson(url);
                if (!res.ok) {
                    const data = await res.json().catch(() => null);
                    alert(data?.message || 'Unable to decline. Please refresh.');
                    return false;
                }
                // remove marker from map immediately
                const marker = markers.get(Number(id));
                if (marker) {
                    markerGroup.removeLayer(marker);
                    markers.delete(Number(id));
                }
                return true;
            };

            const wirePopupButtons = (container) => {
                container.querySelectorAll('button[data-action]').forEach((btn) => {
                    btn.addEventListener('click', async () => {
                        const action = btn.getAttribute('data-action');
                        const id = btn.getAttribute('data-id');
                        if (!id) return;

                        btn.disabled = true;
                        try {
                            if (action === 'accept') await acceptOffer(id);
                            if (action === 'decline') await declineOffer(id);
                        } finally {
                            btn.disabled = false;
                        }
                    });
                });
            };

            const renderNoCoords = (offers) => {
                const list = offers.filter((o) => !o.has_coords);
                if (list.length === 0) {
                    noCoordsList.innerHTML = `<div class="rounded-2xl border border-gray-100 bg-gray-50 px-4 py-3 text-sm text-gray-700 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-200">All offers have locations.</div>`;
                    return;
                }

                noCoordsList.innerHTML = list.slice(0, 20).map((o) => `
                    <div class="rounded-2xl border border-gray-100 bg-gray-50 px-4 py-3 dark:border-gray-800 dark:bg-gray-950">
                        <div class="flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <div class="truncate text-sm font-semibold text-gray-900 dark:text-gray-100">${safe(o.shop?.name || '')}</div>
                                <div class="mt-1 truncate text-xs text-gray-500 dark:text-gray-400">${safe(o.dropoff?.line1 || '')} ${safe(o.dropoff?.city || '')}</div>
                            </div>
                            <div class="shrink-0 text-right">
                                <div class="text-xs text-gray-500 dark:text-gray-400">${safe(o.order_number || '')}</div>
                                <div class="mt-2 flex justify-end gap-2">
                                    <button data-list-action="accept" data-id="${o.id}" class="rounded-xl bg-emerald-600 px-3 py-2 text-xs font-bold text-white hover:bg-emerald-700">Accept</button>
                                    <button data-list-action="decline" data-id="${o.id}" class="rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs font-bold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">Decline</button>
                                </div>
                            </div>
                        </div>
                    </div>
                `).join('');
            };

            const renderOffersList = (offers) => {
                const list = offers.filter((o) => o.has_coords);
                if (list.length === 0) {
                    offersList.innerHTML = `<div class="rounded-2xl border border-gray-100 bg-gray-50 px-4 py-3 text-sm text-gray-700 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-200">No mappable offers right now.</div>`;
                    return;
                }

                const items = list.slice(0, 25).map((o) => {
                    const km = myLatLng ? haversineKm(myLatLng, { lat: o.dropoff.lat, lng: o.dropoff.lng }) : null;
                    const dist = km !== null ? `${km.toFixed(2)} km` : null;
                    return `
                        <div class="rounded-2xl border border-gray-100 bg-gray-50 px-4 py-3 dark:border-gray-800 dark:bg-gray-950">
                            <button type="button" class="w-full text-left" data-zoom-id="${o.id}">
                                <div class="flex items-center justify-between gap-3">
                                    <div class="min-w-0">
                                        <div class="truncate text-sm font-semibold text-gray-900 dark:text-gray-100">${safe(o.shop?.name || '')}</div>
                                        <div class="mt-1 truncate text-xs text-gray-500 dark:text-gray-400">${safe(o.dropoff?.line1 || '')} ${safe(o.dropoff?.city || '')}</div>
                                    </div>
                                    <div class="shrink-0 text-right">
                                        <div class="text-xs text-gray-500 dark:text-gray-400">${safe(o.order_number || '')}</div>
                                        ${dist ? `<div class="mt-1 text-[11px] text-gray-500 dark:text-gray-400">${dist}</div>` : ''}
                                    </div>
                                </div>
                            </button>
                            <div class="mt-3 flex gap-2">
                                <button data-list-action="accept" data-id="${o.id}" class="flex-1 rounded-xl bg-emerald-600 px-3 py-2 text-xs font-bold text-white hover:bg-emerald-700">Accept</button>
                                <button data-list-action="decline" data-id="${o.id}" class="flex-1 rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs font-bold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">Decline</button>
                            </div>
                        </div>
                    `;
                }).join('');

                offersList.innerHTML = items;
            };

            const syncMarkers = (offers) => {
                if (!map || !markerGroup) {
                    return;
                }
                const withCoords = offers.filter((o) => o.has_coords && typeof o.dropoff?.lat === 'number' && typeof o.dropoff?.lng === 'number');
                const seen = new Set(withCoords.map((o) => Number(o.id)));

                // remove stale markers
                for (const [id, marker] of markers.entries()) {
                    if (!seen.has(id)) {
                        markerGroup.removeLayer(marker);
                        markers.delete(id);
                    }
                }

                // add/update markers
                withCoords.forEach((offer) => {
                    const id = Number(offer.id);
                    if (markers.has(id)) return;

                    const marker = L.marker([offer.dropoff.lat, offer.dropoff.lng]);
                    marker.bindPopup(popupHtml(offer));
                    marker.on('popupopen', (e) => wirePopupButtons(e.popup.getElement()));
                    marker.addTo(markerGroup);
                    markers.set(id, marker);
                });

                // fit bounds once
                if (!hasCentered) {
                    if (withCoords.length > 0) {
                        const bounds = L.latLngBounds(withCoords.map((o) => [o.dropoff.lat, o.dropoff.lng]));
                        map.fitBounds(bounds.pad(0.2));
                        hasCentered = true;
                    } else {
                        map.setView([14.5995, 120.9842], 11); // fallback
                        hasCentered = true;
                    }
                }
            };

            const updateMyLocation = async (force = false) => {
                if (!navigator.geolocation) {
                    myLocationStatus.textContent = 'No GPS';
                    setHelp('This browser does not support geolocation.');
                    lastGpsError = 'Geolocation API not available';
                    setDiag(diagGpsError, lastGpsError);
                    return;
                }
                if (myLatLng && !force) return;

                myLocationStatus.textContent = 'Locating…';
                setHelp('Requesting your location…');
                lastGpsError = '';
                setDiag(diagGpsError, '');

                return new Promise((resolve) => {
                    navigator.geolocation.getCurrentPosition((pos) => {
                        const lat = pos?.coords?.latitude;
                        const lng = pos?.coords?.longitude;
                        if (typeof lat !== 'number' || typeof lng !== 'number') {
                            myLocationStatus.textContent = 'GPS error';
                            lastGpsError = 'Position unavailable';
                            setDiag(diagGpsError, lastGpsError);
                            resolve(false);
                            return;
                        }

                        myLatLng = { lat, lng };
                        myLocationStatus.textContent = 'GPS on';
                        mapHelp.textContent = 'Tap a pin or an offer in the list to accept/decline.';

                        if (!myMarker) {
                            if (map && hasLeaflet) {
                                myMarker = L.circleMarker([lat, lng], { radius: 7, color: '#2563eb', fillColor: '#3b82f6', fillOpacity: 0.9 }).addTo(map);
                                myMarker.bindTooltip('You', { permanent: false, direction: 'top' });
                            }
                        } else {
                            myMarker.setLatLng([lat, lng]);
                        }

                        if (!hasCentered) {
                            if (map) {
                                map.setView([lat, lng], 13);
                            }
                            hasCentered = true;
                        }

                        resolve(true);
                    }, (err) => {
                        myLocationStatus.textContent = 'GPS off';
                        setHelp('Location permission denied. You can still accept offers from the list.');
                        const code = err?.code;
                        const msg = err?.message;
                        lastGpsError = `(${code ?? '?'}) ${msg ?? 'Permission denied / unavailable'}`;
                        setDiag(diagGpsError, lastGpsError);
                        resolve(false);
                    }, { enableHighAccuracy: true, maximumAge: 15000, timeout: 10000 });
                });
            };

                const poll = async () => {
                try {
                    setStatus('Refreshing…');
                    setDiag(diagOffers, 'Fetching…');
                    const res = await fetch(offersUrl, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' });
                    if (!res.ok) {
                        setDiag(diagOffers, `HTTP ${res.status}`);
                        return;
                    }
                    const data = await res.json();
                    if (!data?.ok) {
                        setDiag(diagOffers, 'Bad payload');
                        return;
                    }

                    const offers = Array.isArray(data.offers) ? data.offers : [];
                    setStatus(`${offers.length} offer(s)`);
                    setDiag(diagOffers, `OK (${offers.length})`);
                    renderOffersList(offers);
                    renderNoCoords(offers);
                    syncMarkers(offers);
                } catch (_) {
                    setStatus('Offline');
                    setDiag(diagOffers, 'Offline');
                }
                };

                let timer = null;
                const start = () => {
                    poll();
                    timer = setInterval(poll, 10000);
                };
                const stop = () => {
                    if (timer) clearInterval(timer);
                    timer = null;
                };

            const bindListActions = () => {
                const handler = async (e) => {
                    const btn = e.target.closest('button[data-list-action],button[data-zoom-id]');
                    if (!btn) return;

                    const zoomId = btn.getAttribute('data-zoom-id');
                    if (zoomId) {
                        if (!map) return;
                        const marker = markers.get(Number(zoomId));
                        if (marker) {
                            map.setView(marker.getLatLng(), Math.max(map.getZoom(), 15));
                            marker.openPopup();
                        }
                        return;
                    }

                    const action = btn.getAttribute('data-list-action');
                    const id = btn.getAttribute('data-id');
                    if (!action || !id) return;

                    btn.disabled = true;
                    try {
                        if (action === 'accept') await acceptOffer(id);
                        if (action === 'decline') {
                            const ok = await declineOffer(id);
                            if (ok) poll();
                        }
                    } finally {
                        btn.disabled = false;
                    }
                };

                offersList.addEventListener('click', handler);
                noCoordsList.addEventListener('click', handler);
            };

            document.addEventListener('visibilitychange', () => {
                if (document.hidden) stop();
                else start();
            });

                locateMeBtn.addEventListener('click', async () => {
                if (!window.isSecureContext && !['localhost', '127.0.0.1'].includes(window.location.hostname)) {
                    setHelp('Location requires HTTPS (or localhost). Open the rider site using HTTPS to enable GPS centering.');
                    myLocationStatus.textContent = 'HTTPS required';
                    return;
                }
                await updateMyLocation(true);
                if (myLatLng && map) map.setView([myLatLng.lat, myLatLng.lng], Math.max(map.getZoom(), 13));
                poll();
                });

                refreshOffersBtn.addEventListener('click', () => poll());

                bindListActions();

            // Location: explain common reasons it doesn't activate even if device GPS is on.
                setDiag(diagOrigin, `${window.location.protocol}//${window.location.host}`);
                setDiag(diagSecure, window.isSecureContext ? 'Yes' : 'No');
                setDiag(diagLeaflet, hasLeaflet ? 'Yes' : 'No');

                if (navigator.permissions?.query) {
                    navigator.permissions.query({ name: 'geolocation' }).then((p) => {
                        setDiag(diagPerm, p.state);
                        p.onchange = () => setDiag(diagPerm, p.state);
                    }).catch(() => setDiag(diagPerm, 'Unknown'));
                } else {
                    setDiag(diagPerm, 'Unknown');
                }

                if (!window.isSecureContext && !['localhost', '127.0.0.1'].includes(window.location.hostname)) {
                    setHelp('Location requires HTTPS (or localhost). If you opened this site via an IP address over HTTP, GPS won’t work.');
                    myLocationStatus.textContent = 'HTTPS required';
                } else {
                    setHelp('Tip: tap “My location” to center the map and show distances.');
                }

                if (!hasLeaflet) {
                    setStatus('Map blocked');
                    setHelp('Map library failed to load (check internet/CDN). Offers list will still refresh.');
                } else {
                    map = L.map(mapEl, { zoomControl: true });
                    // Leaflet needs an initial view, otherwise the map can render as "blank".
                    // We'll re-center when we get GPS or when an offer is selected.
                    map.setView([14.5995, 120.9842], 12);
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19,
                        attribution: '&copy; OpenStreetMap contributors'
                    }).addTo(map);

                    markerGroup = L.layerGroup().addTo(map);
                    updateMyLocation(false);
                }

                poll();
                start();
                setDiag(diagJsStatus, 'Running');
            } catch (err) {
                const msg = (err && err.message) ? err.message : String(err);
                setDiag(diagJsStatus, 'Crashed');
                setDiag(diagJsError, msg);
                setHelp(`Map script error: ${msg}`);
                console.error(err);
            }
        })();
    </script>
@endpush
