@extends('seller.layouts.app')
@section('panel_content')

<div class="container-xxl flex-grow-1 container-p-y">

    <div class="card mb-3">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h5 class="mb-0">WooCommerce Orders</h5>

            <form class="d-flex gap-2" method="GET" action="{{ route('seller.woocommerce.list.orders') }}">
                <select class="form-select" name="store_id" onchange="this.form.submit()">
                    <option value="">All Stores</option>
                    @foreach($stores as $s)
                    <option value="{{ $s->id }}" {{ request('store_id')==$s->id ? 'selected' : '' }}>
                        {{ $s->store_url }}
                    </option>
                    @endforeach
                </select>
                <input type="text" class="form-control" name="q" value="{{ request('q') }}"
                    placeholder="Search # / status / email">
                <button class="btn btn-primary">Filter</button>
            </form>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Status</th>
                            <th>Total</th>
                            <th>Customer</th>
                            <th>Items</th>
                            <th>Store</th>
                            <th>Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $o)
                        @php
                        $name = $o->billing['first_name'] ?? null;
                        $lname = $o->billing['last_name'] ?? null;
                        $email = $o->billing['email'] ?? null;
                        $itemsCount = is_array($o->line_items) ? collect($o->line_items)->sum('quantity') : null;
                        @endphp
                        <tr>
                            <td class="fw-medium">{{ $o->order_number ?? $o->woocommerce_id }}</td>
                            <td>{{ $o->status }}</td>
                            <td>
                                {{ $o->currency ? $o->currency.' ' : '' }}
                                {{ !is_null($o->total) ? number_format((float)$o->total, 2) : '—' }}
                            </td>
                            <td>
                                @if($name || $lname)
                                {{ trim(($name ?? '').' '.($lname ?? '')) }}
                                @if($email)<div class="small text-muted">{{ $email }}</div>@endif
                                @else
                                <span class="text-muted">{{ $email ?? '—' }}</span>
                                @endif
                            </td>
                            <td>{{ $itemsCount ?? '—' }}</td>
                            <td class="small text-break">{{ optional($o->store)->store_url ?? '—' }}</td>
                            <td class="small">{{ optional($o->date_created ?? $o->created_at)->diffForHumans() }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">No orders found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer">
            {{ $orders->withQueryString()->links() }}
        </div>
    </div>

</div>
@endsection
