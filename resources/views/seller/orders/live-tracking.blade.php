@extends('seller.layouts.app')

@section('panel_content')

    <section class="py-5">
        <div class="container">
            <div class="mb-4">
                <h2 class="fw-700 fs-20 fs-md-24 text-dark">{{ translate('Live Order Tracking') }}</h2>
                <p class="text-muted mb-0">
                    {{ translate('Search an order and view live location (updates every 30 seconds).') }}</p>
            </div>

            {{-- Searchable dropdown --}}
            <div class="bg-white border rounded-0 p-3 mb-3">
                <label
                    class="fw-600 mb-2">{{ translate('Select Order (Search by tracking code, customer name, email, or address)') }}</label>
                <select id="orderSelect" class="form-control aiz-selectpicker" data-live-search="true" data-size="7">
                    <option value="">{{ translate('Select an order') }}</option>
                    @foreach ($orders as $o)
                        <option value="{{ $o->id }}" data-source="{{ $o->source }}"
                            data-tracking="{{ $o->tracking_code }}">
                            {{ $o->code }} / {{ $o->tracking_code }} — {{ $o->delivery_status }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Order details + map --}}
            <div id="orderWrap" class="d-none">
                <div class="bg-white border rounded-0 mb-3">
                    <div class="fs-15 fw-600 p-3 border-bottom d-flex align-items-center">
                        {{ translate('Order Summary') }}
                        <div id="sum-source" class="bg-primary rounded text-white p-1 px-3 ml-3 w-auto">—</div>
                    </div>
                    <div class="p-3">
                        <div class="row">
                            <div class="col-lg-6">
                                <table class="table table-borderless mb-0">
                                    <tr>
                                        <td class="w-50 fw-600">{{ translate('Order Code') }}:</td>
                                        <td id="od-code">—</td>
                                    </tr>
                                    <tr>
                                        <td class="w-50 fw-600">{{ translate('Tracking Code') }}:</td>
                                        <td id="od-trk">—</td>
                                    </tr>
                                    <tr>
                                        <td class="w-50 fw-600">{{ translate('Status') }}:</td>
                                        <td id="od-status">—</td>
                                    </tr>
                                    <tr>
                                        <td class="w-50 fw-600">{{ translate('Order Date') }}:</td>
                                        <td id="od-date">—</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-lg-6">
                                <table class="table table-borderless mb-0">
                                    <tr>
                                        <td class="w-50 fw-600">{{ translate('Customer') }}:</td>
                                        <td id="od-cust">—</td>
                                    </tr>
                                    <tr>
                                        <td class="w-50 fw-600">{{ translate('Email') }}:</td>
                                        <td id="od-email">—</td>
                                    </tr>
                                    <tr>
                                        <td class="w-50 fw-600">{{ translate('Phone') }}:</td>
                                        <td id="od-phone">—</td>
                                    </tr>
                                    <tr>
                                        <td class="w-50 fw-600">{{ translate('Address') }}:</td>
                                        <td id="od-addr">—</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white border rounded-0">
                    <div
                        class="card-header d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between">
                        <h5 class="mb-2 mb-md-0 fw-700 text-dark">{{ translate('Live Delivery Tracking') }}</h5>
                        <div class="small">
                            <span class="mr-3">{{ translate('Status') }}: <b id="trk-status">—</b></span>
                            <span>{{ translate('Last update') }}: <b id="trk-last">—</b></span>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div id="track-map" style="height:420px;width:100%;"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Leaflet --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        (function() {
            const selectEl = document.getElementById('orderSelect');
            const orderWrap = document.getElementById('orderWrap');

            // Initialize the map
            function initMap(center) {
                if (window.map) {
                    window.map.remove();
                    window.map = null;
                    window.courierMarker = null;
                    window.destMarker = null;
                }

                window.map = L.map('track-map').setView(center || {
                    lat: 24.8607,
                    lng: 67.0011
                }, center ? 14 : 12);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap'
                }).addTo(window.map);
            }

            // Initialize map on page load
            initMap();

            // Get the correct summary route based on order source
            function getSummaryRoute(orderId, source) {
                const routes = {
                    'dirise': @json(route('seller.orders.summary', ['order' => ':orderId'])),
                    'shopify': @json(route('seller.orders.summary.shopify', ['order' => ':orderId'])),
                    'woocommerce': @json(route('seller.orders.summary.woo', ['order' => ':orderId']))
                };

                return routes[source]?.replace(':orderId', orderId) || '';
            }

            // Load order summary
            async function loadSummary(orderId, source) {
                const url = getSummaryRoute(orderId, source);
                if (!url) {
                    console.error('No summary route found for source:', source);
                    return;
                }

                try {
                    const r = await fetch(url, {
                        cache: 'no-store'
                    });
                    if (!r.ok) throw new Error('summary ' + r.status);

                    const j = await r.json();

                    // Fill details
                    orderWrap.classList.remove('d-none');
                    document.getElementById('sum-source').textContent = j.source;
                    document.getElementById('od-code').textContent = j.code ?? '—';
                    document.getElementById('od-trk').textContent = j.tracking_code ?? '—';
                    document.getElementById('od-status').textContent = j.delivery_status ?? '—';
                    document.getElementById('od-date').textContent = j.date ?? '—';
                    document.getElementById('od-cust').textContent = j.customer?.name ?? '—';
                    document.getElementById('od-email').textContent = j.customer?.email ?? '—';
                    document.getElementById('od-phone').textContent = j.customer?.phone ?? '—';
                    document.getElementById('od-addr').textContent = [j.customer?.address, j.customer?.city, j
                            .customer?.country
                        ]
                        .filter(Boolean).join(', ') || '—';

                    // Init map around destination or last location
                    let center = null;
                    if (j.dest_lat && j.dest_lng) {
                        center = {
                            lat: Number(j.dest_lat),
                            lng: Number(j.dest_lng)
                        };
                    } else if (j.last_lat && j.last_lng) {
                        center = {
                            lat: Number(j.last_lat),
                            lng: Number(j.last_lng)
                        };
                    }

                    initMap(center);

                    if (j.dest_lat && j.dest_lng) {
                        window.destMarker = L.marker([Number(j.dest_lat), Number(j.dest_lng)], {
                            title: 'Destination'
                        }).addTo(window.map);
                    }

                    if (j.last_lat && j.last_lng) {
                        window.courierMarker = L.marker([Number(j.last_lat), Number(j.last_lng)], {
                            title: 'Courier'
                        }).addTo(window.map);
                    }

                    window.currentTracking = j.tracking_code || null;

                    // Start polling if status is eligible
                    const eligible = ['in_delivery', 'on_the_way', 'shipped'];
                    if (window.currentTracking && eligible.includes((j.delivery_status || '').toLowerCase())) {
                        startPolling(window.currentTracking, !!window.destMarker);
                    } else {
                        stopPolling();
                        document.getElementById('trk-status').textContent =
                            '{{ translate('Live tracking not available for this status') }}';
                        document.getElementById('trk-last').textContent = '—';
                    }
                } catch (e) {
                    console.error('Error loading summary:', e);
                    AIZ.plugins.notify('danger', '{{ translate('Error loading order details') }}');
                }
            }

            // Poll for location updates
            async function pollOnce(tracking) {
                const url = @json(route('seller.track.last', 'TRACK_CODE'));
                const api = url.replace('TRACK_CODE', encodeURIComponent(tracking));

                try {
                    const r = await fetch(api, {
                        cache: 'no-store'
                    });
                    if (r.status === 403) {
                        const j = await r.json();
                        document.getElementById('trk-status').textContent = j.delivery_status ||
                            '{{ translate('Not allowed') }}';
                        return;
                    }

                    if (!r.ok) throw new Error('poll ' + r.status);

                    const j = await r.json();
                    if (j && j.lat && j.lng) {
                        const pos = {
                            lat: parseFloat(j.lat),
                            lng: parseFloat(j.lng)
                        };

                        if (!window.courierMarker) {
                            window.courierMarker = L.marker([pos.lat, pos.lng], {
                                title: 'Courier'
                            }).addTo(window.map);

                            if (window.destMarker) {
                                const group = L.featureGroup([window.courierMarker, window.destMarker]);
                                window.map.fitBounds(group.getBounds().pad(0.2));
                            } else {
                                window.map.setView([pos.lat, pos.lng], 14);
                            }
                        } else {
                            smoothMove(pos);
                        }

                        window.map.panTo([pos.lat, pos.lng]);
                        document.getElementById('trk-status').textContent = '{{ translate('En route') }}';
                        document.getElementById('trk-last').textContent = j.updated_at ?
                            new Date(j.updated_at).toLocaleString() : '{{ translate('Just now') }}';
                    } else {
                        document.getElementById('trk-status').textContent =
                            '{{ translate('Waiting for driver location…') }}';
                    }
                } catch (e) {
                    console.error('Error polling location:', e);
                    document.getElementById('trk-status').textContent = '{{ translate('Connection issue') }}';
                }
            }

            // Smooth marker movement
            function smoothMove(to) {
                if (!window.courierMarker) return;

                let frames = 30;
                let dur = 1000;
                let i = 0;

                const from = window.courierMarker.getLatLng();
                const h = setInterval(() => {
                    i++;
                    const p = i / frames;
                    window.courierMarker.setLatLng([
                        from.lat + (to.lat - from.lat) * p,
                        from.lng + (to.lng - from.lng) * p
                    ]);

                    if (i >= frames) clearInterval(h);
                }, dur / frames);
            }

            // Start polling
            function startPolling(tracking, hasDest) {
                stopPolling();
                pollOnce(tracking);
                window.pollTimer = setInterval(() => pollOnce(tracking), 30000);
            }

            // Stop polling
            function stopPolling() {
                if (window.pollTimer) {
                    clearInterval(window.pollTimer);
                    window.pollTimer = null;
                }
            }

            // On change → load summary + map
            selectEl.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];

                if (!selectedOption || !selectedOption.value) {
                    orderWrap.classList.add('d-none');
                    stopPolling();
                    return;
                }

                const orderId = selectedOption.value;
                const source = selectedOption.dataset.source;

                loadSummary(orderId, source);
            });

            // Initialize search functionality
            function initSearch() {
                // Helper: init or refresh Bootstrap-Select
                function refreshPicker() {
                    if (window.AIZ?.plugins?.bootstrapSelect) {
                        AIZ.plugins.bootstrapSelect('refresh');
                    }
                }

                // Debounce
                let typeTimer = null;

                function debounce(fn, t = 300) {
                    clearTimeout(typeTimer);
                    typeTimer = setTimeout(fn, t);
                }

                // Attach a listener to the generated search input
                function bindSearchbox() {
                    const box = selectEl.parentElement.querySelector('.bs-searchbox input');
                    if (!box) return;

                    box.addEventListener('input', function() {
                        const q = this.value.trim();
                        debounce(() => doSearch(q), 300);
                    });
                }

                // Perform search
                async function doSearch(q) {
                    const url = @json(route('seller.orders.search')) + '?q=' + encodeURIComponent(q);

                    try {
                        const r = await fetch(url, {
                            cache: 'no-store'
                        });
                        const j = await r.json();

                        // Rebuild options
                        selectEl.innerHTML = '<option value="">{{ translate('Select an order') }}</option>';

                        (j.items || []).forEach(it => {
                            const opt = document.createElement('option');
                            opt.value = it.id;
                            opt.textContent = it.text + (it.status ? ' — ' + it.status : '');
                            opt.dataset.tracking = it.tracking_code;
                            opt.dataset.source = it.source;
                            selectEl.appendChild(opt);
                        });

                        refreshPicker();
                        bindSearchbox();
                    } catch (e) {
                        console.error('Search error:', e);
                        AIZ.plugins.notify('danger', '{{ translate('Search failed') }}');
                    }
                }

                // Initialize picker and bind searchbox once dropdown is shown
                document.addEventListener('DOMContentLoaded', function() {
                    refreshPicker();
                    $(selectEl).on('shown.bs.select', bindSearchbox);
                });
            }

            // Initialize search
            initSearch();
        })();
    </script>
@endsection