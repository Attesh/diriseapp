@extends('frontend.layouts.app')
@section('content')
    <section class="py-5">
        <div class="container">
            @include('frontend.drivers.menu')

            <div class="py-3">

                <div class="card shadow-none rounded-0 border">
                    <div class="card-header border-bottom-0">
                        <div
                            class="d-flex align-items-start align-items-md-center justify-content-between flex-column flex-md-row w-100">

                            <h5 class="mb-2 mb-md-0 fs-20 fw-700 text-dark">
                                {{ translate('Pending Orders') }}
                            </h5>

                            {{-- Tracking toolbar --}}
                            <div
                                class="d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center gap-2 w-100 w-md-auto">

                                <div class="bg-secondary text-white p-2 px-3 mb-sm-0 me-sm-2 rounded-pill text-wrap mr-1 mt-2"
                                    id="trk-summary" style="line-height:1.2">
                                    <span id="trk-selected">0</span>&nbsp;{{ translate('selected') }} |
                                    {{ translate('Status') }}: <b id="trk-status">{{ translate('Not started') }}</b> |
                                    {{ translate('Last sent') }}: <b id="trk-last">—</b>
                                </div>

                                <div class="d-flex flex-wrap">
                                    <button class="btn btn-success btn-sm rounded-3 mr-1 mt-2" id="trk-start">
                                        {{ translate('Start Live Tracking') }}
                                    </button>
                                    <button class="btn btn-warning btn-sm rounded-3 mr-1 mt-2" id="trk-stop" disabled>
                                        {{ translate('Stop') }}
                                    </button>
                                    <button class="btn btn-info btn-sm rounded-3 mt-2" id="trk-send-now" disabled>
                                        {{ translate('Send Now') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        {{-- Map --}}
                        <div id="driver-map" style="height:320px;border:1px dashed #ddd;border-radius:10px" class="mb-3">
                        </div>

                        <div class="table-responsive">
                            <table class="table aiz-table mb-0">
                                <thead class="text-gray fs-12">
                                    <tr>
                                        <th class="pl-0" style="width:30px;">
                                            <input type="checkbox" id="chk-all">
                                        </th>
                                        <th class="pl-0">{{ translate('Code') }}</th>
                                        <th>{{ translate('Customer') }}</th>
                                        <th data-breakpoints="md">{{ translate('Date') }}</th>
                                        <th>{{ translate('Amount') }}</th>
                                        <th data-breakpoints="md">{{ translate('Delivery Status') }}</th>
                                        <th data-breakpoints="md">{{ translate('Payment Status') }}</th>
                                        <th class="text-right pr-0">{{ translate('Options') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="fs-14" id="orders-body">
                                    @forelse ($orders as $row)
                                        <tr data-order-ref="{{ $row->ref }}">
                                            <td class="pl-0">
                                                <input type="checkbox" class="chk-order" value="{{ $row->ref }}">
                                            </td>

                                            <td class="pl-0">{{ $row->code }}</td>

                                            <td>
                                                <b>{{ translate('Name') }}: </b> {{ $row->customer_name }} <br />
                                                <b>{{ translate('Phone') }}: </b>
                                                @if ($row->customer_phone)
                                                    <a
                                                        href="tel:{{ $row->customer_phone }}">{{ $row->customer_phone }}</a>
                                                @else
                                                    —
                                                @endif
                                                <br />
                                                <b>{{ translate('Email') }}: </b>
                                                @if ($row->customer_email)
                                                    <a
                                                        href="mailto:{{ $row->customer_email }}">{{ $row->customer_email }}</a>
                                                @else
                                                    —
                                                @endif
                                                <br />
                                                <b>{{ translate('Address') }}:</b> {{ $row->address_line ?? '—' }}
                                            </td>

                                            <td class="text-secondary">{{ $row->date_display }}</td>
                                            <td class="fw-700">{{ single_price($row->amount) }}</td>

                                            <td class="fw-700">
                                                {{ translate(ucfirst(str_replace('_', ' ', $row->delivery_status))) }}
                                                @if ($row->delivery_flag)
                                                    <span class="ml-2" style="color:green"><strong>*</strong></span>
                                                @endif
                                            </td>

                                            <td>
                                                @if ($row->payment_status === 'paid')
                                                    <span class="badge badge-inline badge-success p-3 fs-12"
                                                        style="border-radius:25px;min-width:80px">{{ translate('Paid') }}</span>
                                                @else
                                                    <span class="badge badge-inline badge-danger p-3 fs-12"
                                                        style="border-radius:25px;min-width:80px">{{ translate('Unpaid') }}</span>
                                                @endif
                                                @if ($row->payment_flag)
                                                    <span class="ml-2" style="color:green"><strong>*</strong></span>
                                                @endif
                                            </td>

                                            <td class="text-right pr-0">
                                                <button class="btn btn-primary rounded-3 btn-sm mr-1 text-white btn-deliver"
                                                    data-ref="{{ $row->ref }}">
                                                    {{ translate('Delivered') }}
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center text-muted py-4">
                                                {{ translate('No orders') }}
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>

                            </table>
                        </div>

                        {{-- Pagination --}}
                        <div class="aiz-pagination mt-2">
                            {{ $orders->links() }}
                        </div>
                    </div>
                </div>

                {{-- Leaflet & Tracking JS --}}
                <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
                <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
                <script>
                    (function() {
                        // --- Config / Routes ---
                        const csrf = document.querySelector('meta[name="csrf-token"]').content;
                        const pingUrl = @json(route('driver.orders.ping_bulk'));
                        const deliverUrl = @json(route('driver.orders.deliver'));

                        // --- Leaflet Map (optional visual) ---
                        let map, marker;
                        const defaultCenter = {
                            lat: 24.8607,
                            lng: 67.0011
                        }; // Karachi fallback
                        function initMap() {
                            const el = document.getElementById('driver-map');
                            if (!el) return;
                            map = L.map('driver-map').setView(defaultCenter, 12);
                            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                maxZoom: 19,
                                attribution: '&copy; OpenStreetMap'
                            }).addTo(map);
                            marker = L.marker(defaultCenter, {
                                title: 'You'
                            }).addTo(map);
                        }
                        if (window.L) initMap();

                        // --- Selection handling (packed refs like "shopify:123") ---
                        const selected = new Set();
                        const chkAll = document.getElementById('chk-all');
                        const bodyEl = document.getElementById('orders-body');
                        const btnStart = document.getElementById('trk-start');
                        const btnStop = document.getElementById('trk-stop');
                        const btnNow = document.getElementById('trk-send-now');

                        const chkBoxes = () => Array.from(document.querySelectorAll('.chk-order'));

                        function refreshSummary() {
                            const selCountEl = document.getElementById('trk-selected');
                            if (selCountEl) selCountEl.textContent = selected.size;
                            const hasSel = selected.size > 0;
                            if (btnStart) btnStart.disabled = !hasSel;
                            if (btnNow) btnNow.disabled = !hasSel || watchId === null;
                            updateMasterCheckbox();
                        }

                        function updateMasterCheckbox() {
                            if (!chkAll) return;
                            const total = chkBoxes().length;
                            const sel = selected.size;
                            chkAll.indeterminate = sel > 0 && sel < total;
                            chkAll.checked = sel === total && total > 0;
                        }
                        if (chkAll) {
                            chkAll.addEventListener('change', () => {
                                const check = chkAll.checked;
                                chkBoxes().forEach(cb => {
                                    cb.checked = check;
                                    cb.dispatchEvent(new Event('change', {
                                        bubbles: true
                                    }));
                                });
                            });
                        }
                        if (bodyEl) {
                            bodyEl.addEventListener('change', (e) => {
                                if (!e.target.classList.contains('chk-order')) return;
                                const ref = e.target.value;
                                if (e.target.checked) selected.add(ref);
                                else selected.delete(ref);
                                refreshSummary();
                            });
                        }
                        chkBoxes().forEach(cb => {
                            if (cb.checked) selected.add(cb.value);
                        });
                        refreshSummary();

                        // --- Deliver single order (POST JSON: { order_ref }) ---
                        if (bodyEl) {
                            bodyEl.addEventListener('click', async (e) => {
                                if (!e.target.classList.contains('btn-deliver')) return;
                                const ref = e.target.getAttribute('data-ref') || e.target.getAttribute('data-id') || '';
                                if (!ref) return;
                                e.target.disabled = true;
                                try {
                                    const res = await fetch(deliverUrl, {
                                        method: 'POST',
                                        headers: {
                                            'Content-Type': 'application/json',
                                            'X-CSRF-TOKEN': csrf
                                        },
                                        body: JSON.stringify({
                                            order_ref: ref
                                        })
                                    });
                                    if (!res.ok) throw new Error('deliver-failed');
                                    e.target.textContent = '{{ translate('Delivered') }} ✓';
                                    e.target.classList.remove('btn-primary');
                                    e.target.classList.add('btn-success');
                                } catch (err) {
                                    console.error(err);
                                    e.target.disabled = false;
                                    alert('{{ translate('Failed to mark delivered') }}');
                                }
                            });
                        }

                        // --- Permission helper: ensure browser prompts if needed ---
                        async function ensureGeoPermission() {
                            const insecure = location.protocol !== 'https:' && location.hostname !== 'localhost';
                            if (insecure) throw new Error('{{ translate('Geolocation requires HTTPS (or localhost).') }}');

                            if (navigator.permissions?.query) {
                                try {
                                    const status = await navigator.permissions.query({
                                        name: 'geolocation'
                                    });
                                    if (status.state === 'granted') return 'granted';
                                    if (status.state === 'denied') throw new Error(
                                        '{{ translate('Permission denied. Enable it in site settings.') }}');
                                    // 'prompt' → fall through to one-shot to trigger the prompt
                                } catch (_) {
                                    /* continue */ }
                            }

                            return new Promise((resolve, reject) => {
                                if (!navigator.geolocation) return reject(new Error(
                                    '{{ translate('Geolocation not supported') }}'));
                                navigator.geolocation.getCurrentPosition(
                                    () => resolve('granted'),
                                    (err) => {
                                        if (err.code === 1) reject(new Error(
                                            '{{ translate('Permission denied. Enable it in site settings.') }}'
                                            ));
                                        else if (err.code === 2) reject(new Error(
                                            '{{ translate('Location unavailable. Turn on device location.') }}'
                                            ));
                                        else if (err.code === 3) reject(new Error(
                                            '{{ translate('Location timeout. Try again.') }}'));
                                        else reject(new Error('{{ translate('Could not get location.') }}'));
                                    }, {
                                        enableHighAccuracy: true,
                                        maximumAge: 0,
                                        timeout: 15000
                                    }
                                );
                            });
                        }

                        // --- Geolocation tracking + cadence ---
                        let watchId = null;
                        let lastSent = 0;
                        let lastPoint = null;
                        let lastCoords = null;
                        let forceTimer = null;
                        let wakeLock = null;

                        function setStatus(txt) {
                            const el = document.getElementById('trk-status');
                            if (el) el.textContent = txt;
                        }

                        function setLastSentNow() {
                            const el = document.getElementById('trk-last');
                            if (el) el.textContent = new Date().toLocaleTimeString();
                        }

                        // Distance meters (Haversine)
                        function meters(a, b) {
                            const toRad = x => x * Math.PI / 180,
                                R = 6371000;
                            const dLat = toRad(b.lat - a.lat),
                                dLng = toRad(b.lng - a.lng);
                            const la1 = toRad(a.lat),
                                la2 = toRad(b.lat);
                            const h = Math.sin(dLat / 2) ** 2 + Math.cos(la1) * Math.cos(la2) * Math.sin(dLng / 2) ** 2;
                            return 2 * R * Math.asin(Math.sqrt(h));
                        }

                        async function postBulk(cur, coords, force = false) {
                            if (selected.size === 0) return;
                            const now = Date.now();

                            if (!force) {
                                if (now - lastSent < 10000) return; // ≥10s
                                if (lastPoint && meters(lastPoint, cur) < 6) return; // ≥6m
                            }

                            lastPoint = cur;
                            lastSent = now;

                            try {
                                const res = await fetch(pingUrl, {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': csrf
                                    },
                                    body: JSON.stringify({
                                        order_refs: Array.from(selected), // packed refs
                                        lat: cur.lat,
                                        lng: cur.lng,
                                        accuracy: coords?.accuracy ?? null,
                                        speed: coords?.speed ?? null,
                                        heading: Number.isFinite(coords?.heading) ? Math.round(coords.heading) :
                                            null
                                    })
                                });
                                await res.json();
                                setStatus('{{ translate('Live') }}');
                                setLastSentNow();
                            } catch (err) {
                                console.error(err);
                                setStatus('{{ translate('Send error') }}');
                            }
                        }

                        function handlePosition(pos) {
                            const cur = {
                                lat: pos.coords.latitude,
                                lng: pos.coords.longitude
                            };
                            lastCoords = pos.coords;
                            if (marker && map) {
                                marker.setLatLng(cur);
                                map.panTo(cur);
                            }
                            postBulk(cur, pos.coords, /*force=*/ false);
                        }

                        function handleError(err) {
                            console.warn(err);
                            if (err.code === 3) {
                                setStatus('{{ translate('Timeout – retrying') }}');
                                return;
                            }
                            setStatus('{{ translate('Location Denied/Unavailable') }}');
                        }

                        async function forceTick() {
                            let cur = null,
                                coords = lastCoords;
                            if (marker) {
                                const p = marker.getLatLng();
                                cur = {
                                    lat: p.lat,
                                    lng: p.lng
                                };
                            }

                            // Try a quick one-shot if we have nothing recent
                            if (!cur && navigator.geolocation) {
                                await new Promise((resolve) => {
                                    navigator.geolocation.getCurrentPosition(
                                        pos => {
                                            coords = pos.coords;
                                            cur = {
                                                lat: pos.coords.latitude,
                                                lng: pos.coords.longitude
                                            };
                                            resolve();
                                        },
                                        () => resolve(), {
                                            enableHighAccuracy: true,
                                            maximumAge: 5000,
                                            timeout: 8000
                                        }
                                    );
                                });
                                if (marker && cur) {
                                    marker.setLatLng(cur);
                                    map?.panTo(cur);
                                }
                            }

                            if (cur) await postBulk(cur, coords, /*force=*/ true);
                        }

                        // Wake lock (best-effort)
                        async function requestWakeLock() {
                            try {
                                if ('wakeLock' in navigator) wakeLock = await navigator.wakeLock.request('screen');
                            } catch (_) {}
                        }

                        function releaseWakeLock() {
                            try {
                                wakeLock?.release();
                            } catch (_) {}
                            wakeLock = null;
                        }

                        // --- Buttons wiring ---
                        if (btnStart) {
                            btnStart.addEventListener('click', async () => {
                                if (selected.size === 0) {
                                    alert('{{ translate('Select at least one order to start tracking.') }}');
                                    return;
                                }
                                if (!navigator.geolocation) {
                                    alert('{{ translate('Geolocation not supported') }}');
                                    return;
                                }

                                setStatus('{{ translate('Requesting permission…') }}');

                                try {
                                    await ensureGeoPermission(); // will prompt if needed
                                    setStatus('{{ translate('Starting…') }}');

                                    watchId = navigator.geolocation.watchPosition(
                                        handlePosition, handleError, {
                                            enableHighAccuracy: true,
                                            maximumAge: 5000,
                                            timeout: 20000
                                        }
                                    );

                                    if (forceTimer) clearInterval(forceTimer);
                                    forceTimer = setInterval(forceTick, 15000);

                                    await requestWakeLock();
                                    document.addEventListener('visibilitychange', () => {
                                        if (document.visibilityState === 'visible' && watchId !== null)
                                            requestWakeLock();
                                    });

                                    btnStart.disabled = true;
                                    btnStop.disabled = false;
                                    btnNow.disabled = false;
                                    btnStart.textContent = '{{ translate('Tracking…') }}';
                                } catch (e) {
                                    console.warn(e);
                                    setStatus(e.message || '{{ translate('Permission / location error') }}');
                                }
                            });
                        }

                        if (btnStop) {
                            btnStop.addEventListener('click', () => {
                                if (watchId !== null) navigator.geolocation.clearWatch(watchId);
                                watchId = null;
                                if (forceTimer) {
                                    clearInterval(forceTimer);
                                    forceTimer = null;
                                }
                                releaseWakeLock();
                                setStatus('{{ translate('Stopped') }}');
                                btnStart.disabled = false;
                                btnStop.disabled = true;
                                btnNow.disabled = selected.size === 0;
                                btnStart.textContent = '{{ translate('Start Live Tracking') }}';
                            });
                        }

                        if (btnNow) {
                            btnNow.addEventListener('click', async () => {
                                if (selected.size === 0) return alert('{{ translate('No orders selected') }}');
                                let p = marker ? marker.getLatLng() : defaultCenter;
                                await postBulk({
                                    lat: p.lat,
                                    lng: p.lng
                                }, lastCoords, /*force=*/ true);
                            });
                        }
                    })();
                </script>



            </div>
        </div>
    </section>
@endsection
