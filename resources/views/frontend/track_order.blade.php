@extends('frontend.layouts.app')

@section('content')
    <section class="pt-4 mb-4">
        <div class="container text-center">
            <div class="row">
                <div class="col-lg-6 text-center text-lg-left">
                    <h1 class="fw-700 fs-20 fs-md-24 text-dark">{{ translate('Track Order') }}</h1>
                </div>
                <div class="col-lg-6">
                    <ul class="breadcrumb bg-transparent p-0 justify-content-center justify-content-lg-end">
                        <li class="breadcrumb-item has-transition opacity-50 hov-opacity-100">
                            <a class="text-reset" href="{{ route('home') }}">{{ translate('Home') }}</a>
                        </li>
                        <li class="text-dark fw-600 breadcrumb-item">
                            "{{ translate('Track Order') }}"
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <section class="mb-5">
        <div class="container text-left">
            <div class="row">
                <div class="col-xxl-5 col-xl-6 col-lg-8 mx-auto">
                    <form class="" action="{{ route('orders.track') }}" method="GET" enctype="multipart/form-data">
                        <div class="bg-white border rounded-0">
                            <div class="fs-15 fw-600 p-3 border-bottom text-center">
                                {{ translate('Check Your Order Status') }}
                            </div>
                            <div class="form-box-content p-3">
                                <div class="form-group">
                                    <input type="text" class="form-control rounded-0 mb-3"
                                        placeholder="{{ translate('Order Code / Tracking Code / Email') }}"
                                        name="order_track" required>
                                </div>
                                <div class="text-right">
                                    <button type="submit"
                                        class="btn btn-primary rounded-0 w-150px">{{ translate('Track
                                                                            Order') }}</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            @isset($order)
                <div class="card my-4 border-0 shadow-sm">
                    <div
                        class="card-body text-center
                            @if ($order->delivery_status == 'pending') bg-warning text-dark
                            @elseif($order->delivery_status == 'on_the_way') bg-info text-white
                            @elseif($order->delivery_status == 'delivered') bg-success text-white
                            @elseif($order->delivery_status == 'cancelled') bg-danger text-white
                            @else bg-secondary text-white @endif
                            rounded-0">

                        <h5 class="mb-1">{{ translate('Current Delivery Status') }}</h5>
                        <h3 class="mb-0 font-weight-bold">
                            {{ translate(ucfirst(str_replace('_', ' ', $order->delivery_status))) }}
                        </h3>
                    </div>
                </div>

                @php
                    $showLiveMap = in_array($order->delivery_status, ['in_delivery', 'on_the_way', 'shipped']);
                @endphp

                @if ($showLiveMap)
                    <div class="bg-white border rounded-0 mt-4">
                        <div class="card mb-0 border-0">
                            <div
                                class="card-header d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between">
                                <h5 class="mb-2 mb-md-0 fw-700 text-dark">{{ translate('Live Delivery Tracking') }}</h5>
                                <div class="small">
                                    <span class="mr-3">{{ translate('Tracking code') }}:
                                        <b>{{ $order->tracking_code }}</b></span>
                                    <span class="mr-3">{{ translate('Status') }}: <b
                                            id="trk-status">{{ translate('Loading…') }}</b></span>
                                    <span>{{ translate('Last update') }}: <b id="trk-last">—</b></span>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <div id="track-map" style="height: 420px; width: 100%;"></div>
                            </div>
                        </div>
                    </div>

                    {{-- Leaflet assets (safe to include here) --}}
                    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
                    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

                    <script>
                        (function() {
                            const lastUrl = @json(route('track.last', $order->tracking_code));
                            const hasDest = @json(!is_null($order->dest_lat) && !is_null($order->dest_lng));
                            const destLat = @json($order->dest_lat);
                            const destLng = @json($order->dest_lng);

                            let map, courierMarker = null,
                                destMarker = null,
                                animTimer = null;

                            function initMap() {
                                // Start near destination if we have one, otherwise a global default
                                const center = hasDest ? {
                                    lat: Number(destLat),
                                    lng: Number(destLng)
                                } : {
                                    lat: 24.8607,
                                    lng: 67.0011
                                };
                                map = L.map('track-map').setView(center, hasDest ? 13 : 12);
                                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                    maxZoom: 19,
                                    attribution: '&copy; OpenStreetMap'
                                }).addTo(map);

                                if (hasDest) {
                                    destMarker = L.marker([Number(destLat), Number(destLng)], {
                                        title: 'Destination'
                                    }).addTo(map);
                                }
                            }
                            initMap();

                            function smoothMove(to) {
                                if (!courierMarker) return;
                                if (animTimer) {
                                    clearInterval(animTimer);
                                    animTimer = null;
                                }
                                const from = courierMarker.getLatLng();
                                const frames = 30,
                                    dur = 1000;
                                let i = 0;
                                animTimer = setInterval(() => {
                                    i++;
                                    const p = i / frames;
                                    const lat = from.lat + (to.lat - from.lat) * p;
                                    const lng = from.lng + (to.lng - from.lng) * p;
                                    courierMarker.setLatLng([lat, lng]);
                                    if (i >= frames) clearInterval(animTimer);
                                }, dur / frames);
                            }

                            async function refreshOnce() {
                                try {
                                    const r = await fetch(lastUrl, {
                                        cache: 'no-store'
                                    });
                                    if (!r.ok) throw new Error('HTTP ' + r.status);
                                    const j = await r.json();

                                    if (j && j.lat && j.lng) {
                                        const pos = {
                                            lat: parseFloat(j.lat),
                                            lng: parseFloat(j.lng)
                                        };

                                        if (!courierMarker) {
                                            courierMarker = L.marker([pos.lat, pos.lng], {
                                                title: 'Courier'
                                            }).addTo(map);
                                            // Fit both courier and destination if available
                                            if (destMarker) {
                                                const group = L.featureGroup([courierMarker, destMarker]);
                                                map.fitBounds(group.getBounds().pad(0.2));
                                            } else {
                                                map.setView([pos.lat, pos.lng], 14);
                                            }
                                        } else {
                                            smoothMove(pos);
                                        }

                                        document.getElementById('trk-status').textContent = '{{ translate('En route') }}';
                                        document.getElementById('trk-last').textContent = j.updated_at ?
                                            new Date(j.updated_at).toLocaleString() :
                                            '{{ translate('Just now') }}';
                                    } else {
                                        document.getElementById('trk-status').textContent =
                                            '{{ translate('Waiting for driver location…') }}';
                                    }
                                } catch (e) {
                                    console.error(e);
                                    document.getElementById('trk-status').textContent = '{{ translate('Connection issue') }}';
                                }
                            }

                            // Initial fetch + every 30s
                            refreshOnce();
                            setInterval(refreshOnce, 30000);
                        })();
                    </script>
                @endif


                <div class="bg-white border rounded-0 mt-5">

                    <div class="fs-15 fw-600 p-3">
                        {{ translate('Order Summary') }}
                    </div>

                    <div class="p-3">
                        <div class="row">
                            <div class="col-lg-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <td class="w-50 fw-600">{{ translate('Order Code') }}:</td>
                                        <td>{{ $order->code }}</td>
                                    </tr>
                                    <tr>
                                        <td class="w-50 fw-600">{{ translate('Customer') }}:</td>
                                        <td>{{ json_decode($order->shipping_address)->name ?? '' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="w-50 fw-600">{{ translate('Email') }}:</td>
                                        @if ($order->user_id != null)
                                            <td>{{ isset($order->user->email) ? $order->user->email : json_decode($order->shipping_address)->email ?? '' }}
                                            </td>
                                        @endif
                                    </tr>
                                    <tr>
                                        <td class="w-50 fw-600">{{ translate('Shipping address') }}:</td>
                                        <td>{{ json_decode($order->shipping_address)->address ?? '' }}{{ isset(json_decode($order->shipping_address)->city) ? ', ' . json_decode($order->shipping_address)->city : '' }},
                                            {{ json_decode($order->shipping_address)->country ?? '' }}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-lg-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <td class="w-50 fw-600">{{ translate('Order date') }}:</td>
                                        <td>{{ date('d-m-Y H:i A', $order->date) }}</td>
                                    </tr>
                                    <tr>
                                        <td class="w-50 fw-600">{{ translate('Total order amount') }}:</td>
                                        <td>{{ single_price($order->orderDetails->sum('price') + $order->orderDetails->sum('tax')) }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="w-50 fw-600">{{ translate('Shipping method') }}:</td>
                                        <td>{{ translate('Flat shipping rate') }}</td>
                                    </tr>
                                    <tr>
                                        <td class="w-50 fw-600">{{ translate('Payment method') }}:</td>
                                        <td>{{ translate(ucfirst(str_replace('_', ' ', $order->payment_type))) }}</td>
                                    </tr>
                                    <tr>
                                        <td class="w-50 fw-600">{{ translate('Delivery Status') }}:</td>
                                        <td>{{ translate(ucfirst(str_replace('_', ' ', $order->delivery_status))) }}</td>
                                    </tr>
                                    @if ($order->tracking_code)
                                        <tr>
                                            <td class="w-50 fw-600">{{ translate('Tracking code') }}:</td>
                                            <td>{{ $order->tracking_code }}</td>
                                        </tr>
                                    @endif
                                </table>
                            </div>
                        </div>
                    </div>
                </div>


                @foreach ($order->orderDetails as $key => $orderDetail)
                    @php
                        $status = $order->delivery_status;
                    @endphp
                    <div class="bg-white border rounded-0 mt-4">

                        @if ($orderDetail->product != null)
                            <div class="p-3">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th class="border-0">{{ translate('Product Name') }}</th>
                                            <th class="border-0">{{ translate('Quantity') }}</th>
                                            <th class="border-0">{{ translate('Shipped By') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>{{ $orderDetail->product->getTranslation('name') }}
                                                ({{ $orderDetail->variation }})
                                            </td>
                                            <td>{{ $orderDetail->quantity }}</td>
                                            <td>{{ $orderDetail->product->user->name }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                @endforeach
            @endisset
        </div>
    </section>
@endsection
