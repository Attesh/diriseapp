@php
    $meta = $o['meta'] ?? [];
    $customer = $o['customer'] ?? [];
    $billing = $o['billing'] ?? [];
    $shipping = $o['shipping'] ?? [];
    $payment = $o['payment'] ?? [];
    $totals = $o['totals'] ?? [];
    $shipMeta = $o['shipping_meta'] ?? [];
    $location = $o['location'] ?? [];
    $seller = $o['seller'] ?? [];
    $driver = $o['driver'] ?? [];
    $items = $o['items'] ?? [];
    $notes = $o['notes'] ?? [];
    $timeline = $o['timeline'] ?? [];

    $statusClass = [
        'pending' => 'bg-warning p-1 px-2 rounded',
        'processing' => 'bg-info p-1 px-2 rounded',
        'confirmed' => 'bg-primary p-1 px-2 rounded',
        'picked_up' => 'bg-secondary p-1 px-2 rounded',
        'on_the_way' => 'bg-secondary p-1 px-2 rounded',
        'delivered' => 'bg-success p-1 px-2 rounded',
        'completed' => 'bg-success p-1 px-2 rounded',
        'cancelled' => 'bg-danger p-1 px-2 rounded',
        'shipped' => 'bg-info p-1 px-2 rounded',
        'paid' => 'bg-success p-1 px-2 rounded',
        'unpaid' => 'bg-danger p-1 px-2 rounded',
        'refunded' => 'bg-info p-1 px-2 rounded',
    ];
@endphp

<div class="p-3">
    <div class="d-flex align-items-center mb-3">
        <div class="h5 mb-0">{{ $meta['source'] ?? '-' }} <span class="text-muted ml-2">ID:
                {{ $meta['id'] ?? '-' }}</span></div>
        <div class="d-flex">
        @if (!empty($meta['fulfillment_status']))
            <div class="ml-3 {{ $statusClass[$meta['fulfillment_status']] ?? 'bg-secondary p-1 px-2 rounded' }}">
                {{ ucfirst(str_replace('_', ' ', $meta['fulfillment_status'])) }}
            </div>
        @endif
        @if (!empty($meta['financial_status']))
            <div class="ml-2 {{ $statusClass[$meta['financial_status']] ?? 'bg-secondary p-1 px-2 rounded' }}">
                {{ ucfirst(str_replace('_', ' ', $meta['financial_status'])) }}
            </div>
        @endif
        @if (!empty($shipMeta['delivery_status']))
            <div class="ml-2 {{ $statusClass[$shipMeta['delivery_status']] ?? 'bg-secondary p-1 px-2 rounded' }}">
                {{ ucfirst(str_replace('_', ' ', $shipMeta['delivery_status'])) }}
            </div>
        @endif
        </div>
        <span class="ml-auto text-muted small">{{ $meta['date'] ?? '-' }}</span>
    </div>

    <div class="row no-gutters">
        <div class="col-lg-6 pr-lg-2 mb-3">
            <div class="card h-100">
                <div class="card-header py-2"><strong>Customer</strong></div>
                <div class="card-body">
                    <div>Name: <strong>{{ $customer['name'] ?? '-' }}</strong></div>
                    <div>Email: {{ $customer['email'] ?? '-' }}</div>
                    <div>Phone: {{ $customer['phone'] ?? '-' }}</div>
                </div>
            </div>
        </div>
        <div class="col-lg-6 pl-lg-2 mb-3">
            <div class="card h-100">
                <div class="card-header py-2"><strong>Payment</strong></div>
                <div class="card-body">
                    <div>Status: {{ $payment['status'] ? ucfirst($payment['status']) : '-' }}</div>
                    <div>Method: {{ $payment['method'] ?? '-' }}</div>
                    <div>Paid At: {{ $payment['paid_at'] ?? '-' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row no-gutters">
        <div class="col-lg-6 pr-lg-2 mb-3">
            <div class="card h-100">
                <div class="card-header py-2"><strong>Billing Address</strong></div>
                <div class="card-body">
                    <div>{{ $billing['name'] ?? '-' }}</div>
                    <div>{{ $billing['address'] ?? '-' }}</div>
                    <div>{{ $billing['city'] ?? '-' }} {{ $billing['zip'] ?? '' }} {{ $billing['country'] ?? '' }}
                    </div>
                    <div class="text-muted small">Email: {{ $billing['email'] ?? '-' }} | Phone:
                        {{ $billing['phone'] ?? '-' }}</div>
                </div>
            </div>
        </div>
        <div class="col-lg-6 pl-lg-2 mb-3">
            <div class="card h-100">
                <div class="card-header py-2"><strong>Shipping Address</strong></div>
                <div class="card-body">
                    <div>{{ $shipping['name'] ?? '-' }}</div>
                    <div>{{ $shipping['address'] ?? '-' }}</div>
                    <div>{{ $shipping['city'] ?? '-' }} {{ $shipping['zip'] ?? '' }} {{ $shipping['country'] ?? '' }}
                    </div>
                    <div class="text-muted small">Email: {{ $shipping['email'] ?? '-' }} | Phone:
                        {{ $shipping['phone'] ?? '-' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header py-2"><strong>Items</strong></div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>SKU</th>
                            <th>Variant</th>
                            <th class="text-right">Qty</th>
                            <th class="text-right">Price</th>
                            <th class="text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($items as $it)
                            <tr>
                                <td class="d-flex align-items-center">
                                    @if (!empty($it['image']))
                                        <img src="{{ $it['image'] }}" width="28" class="mr-2 rounded">
                                    @endif
                                    <span>{{ $it['title'] ?? '-' }}</span>
                                </td>
                                <td>{{ $it['sku'] ?? '-' }}</td>
                                <td>{{ $it['variant'] ?? '-' }}</td>
                                <td class="text-right">{{ $it['qty'] ?? 1 }}</td>
                                <td class="text-right">{{ isset($it['price']) ? number_format($it['price'], 2) : '-' }}
                                </td>
                                <td class="text-right">{{ isset($it['total']) ? number_format($it['total'], 2) : '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-3">No items</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer d-flex justify-content-end">
            <div class="text-right">
                <div>Subtotal:
                    <strong>{{ $totals['subtotal'] !== null ? number_format($totals['subtotal'], 2) : '-' }}</strong>
                </div>
                <div>Shipping:
                    <strong>{{ $totals['shipping'] !== null ? number_format($totals['shipping'], 2) : '-' }}</strong>
                </div>
                <div>Tax: <strong>{{ $totals['tax'] !== null ? number_format($totals['tax'], 2) : '-' }}</strong></div>
                <div>Discount:
                    <strong>{{ $totals['discount'] !== null ? number_format($totals['discount'], 2) : '-' }}</strong>
                </div>
                <div class="h6 mb-0">Total {{ $totals['currency'] ? '(' . $totals['currency'] . ')' : '' }}:
                    <strong>{{ $totals['total'] !== null ? number_format($totals['total'], 2) : '-' }}</strong></div>
            </div>
        </div>
    </div>

    <div class="row no-gutters">
        <div class="col-lg-6 pr-lg-2 mb-3">
            <div class="card h-100">
                <div class="card-header py-2"><strong>Tracking & Shipping</strong></div>
                <div class="card-body">
                    <div>Status:
                        {{ isset($shipMeta['delivery_status']) ? ucfirst(str_replace('_', ' ', $shipMeta['delivery_status'])) : '-' }}
                    </div>
                    <div>Method: {{ $shipMeta['method'] ?? '-' }}</div>
                    <div>Tracking: <strong>{{ $o['identifiers']['tracking_code'] ?? '-' }}</strong></div>
                    <div>Provider: {{ $shipMeta['tracking']['provider'] ?? '-' }}</div>
                    @if (!empty($shipMeta['tracking']['url']))
                        <div><a href="{{ $shipMeta['tracking']['url'] }}" target="_blank">Open Tracking</a></div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-6 pl-lg-2 mb-3">
            <div class="card h-100">
                <div class="card-header py-2"><strong>Live Location</strong></div>
                <div class="card-body">
                    <div>Last: {{ $location['last_lat'] ?? '-' }}, {{ $location['last_lng'] ?? '-' }}</div>
                    <div class="text-muted small">Updated: {{ $location['last_location_at'] ?? '-' }}</div>
                    <div>Destination: {{ $location['dest_lat'] ?? '-' }}, {{ $location['dest_lng'] ?? '-' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row no-gutters">
        <div class="col-lg-6 pr-lg-2 mb-3">
            <div class="card h-100">
                <div class="card-header py-2"><strong>Seller & Driver</strong></div>
                <div class="card-body">
                    <div>Seller: {{ $seller['name'] ?? '-' }}</div>
                    <div>Driver: {{ $driver['name'] ?? '-' }}</div>
                </div>
            </div>
        </div>
        <div class="col-lg-6 pl-lg-2 mb-3">
            <div class="card h-100">
                <div class="card-header py-2"><strong>Notes</strong></div>
                <div class="card-body">
                    @if (!empty($notes))
                        <ul class="mb-0">
                            @foreach ($notes as $n)
                                <li><span
                                        class="text-uppercase small text-muted mr-1">{{ $n['type'] ?? 'note' }}:</span>{{ $n['text'] }}
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <span class="text-muted">No notes</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if (!empty($timeline))
        <div class="card">
            <div class="card-header py-2"><strong>Timeline</strong></div>
            <div class="card-body">
                <ul class="mb-0">
                    @foreach ($timeline as $e)
                        <li>
                            <strong>{{ str_replace('_', ' ', $e['key']) }}:</strong>
                            <span>{{ $e['time'] }}</span>
                            @if (!empty($e['meta']['tracking_number']))
                                <span class="text-muted small ml-2">#{{ $e['meta']['tracking_number'] }}
                                    ({{ $e['meta']['company'] ?? '' }})</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif
</div>
