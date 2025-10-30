@extends('seller.layouts.app')
@section('panel_content')

<div class="container-xxl flex-grow-1 container-p-y">

    <div class="card mb-3">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h5 class="mb-0">WooCommerce Products</h5>

            <form class="d-flex gap-2" method="GET" action="{{ route('seller.woocommerce.list.products') }}">
                <select class="form-select" name="store_id" onchange="this.form.submit()">
                    <option value="">All Stores</option>
                    @foreach($stores as $s)
                    <option value="{{ $s->id }}" {{ request('store_id')==$s->id ? 'selected' : '' }}>
                        {{ $s->store_url }}
                    </option>
                    @endforeach
                </select>
                <input type="text" class="form-control" name="q" value="{{ request('q') }}"
                    placeholder="Search name/SKU/slug">
                <button class="btn btn-primary">Filter</button>
            </form>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Image</th>
                            <th>Name / SKU</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th class="text-end">Price</th>
                            <th>Stock</th>
                            <th>Store</th>
                            <th>Updated</th>
                            <th>Link</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $p)
                        @php
                        $img = is_array($p->images) && !empty($p->images) ? ($p->images[0]['src'] ?? null) : null;
                        @endphp
                        <tr>
                            <td style="width:70px">
                                @if($img)
                                <img src="{{ $img }}" alt="" class="rounded"
                                    style="width:60px;height:60px;object-fit:cover">
                                @else
                                <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-medium">{{ $p->name ?? '—' }}</div>
                                <div class="text-muted small">{{ $p->sku ?? '—' }}</div>
                            </td>
                            <td>{{ $p->type ?? '—' }}</td>
                            <td>{{ $p->status ?? '—' }}</td>
                            <td class="text-end">
                                @if(!is_null($p->price))
                                {{ $p->currency ? $p->currency.' ' : '' }}{{ number_format((float)$p->price, 2) }}
                                @else
                                —
                                @endif
                            </td>
                            <td>
                                @if(!is_null($p->stock_quantity))
                                {{ $p->stock_quantity }} ({{ $p->stock_status ?? '—' }})
                                @else
                                {{ $p->stock_status ?? '—' }}
                                @endif
                            </td>
                            <td class="small text-break">{{ optional($p->store)->store_url ?? '—' }}</td>
                            <td class="small">{{ optional($p->date_modified ?? $p->updated_at)->diffForHumans() }}</td>
                            <td>
                                @if($p->permalink)
                                <a href="{{ $p->permalink }}" target="_blank"
                                    class="btn btn-sm btn-outline-primary">View</a>
                                @else
                                <span class="text-muted">—</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">No products found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer">
            {{ $products->withQueryString()->links() }}
        </div>
    </div>

</div>
@endsection
