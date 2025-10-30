@extends('seller.layouts.app')
@section('panel_content')

<div class="container-xxl flex-grow-1 container-p-y">

    <div class="row g-4">
        {{-- FORM: Connect a new WooCommerce store --}}
        <div class="col-12 col-lg-5">
            <div class="card">
                <div class="card-header d-flex align-items-center">
                    <h5 class="mb-0">Connect WooCommerce Store</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('seller.woocommerce.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Store URL</label>
                            <input type="text" name="store_url" class="form-control" placeholder="https://example.com"
                                required>
                            <div class="form-text">Use full URL (must be HTTPS and WooCommerce REST enabled).</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Consumer Key</label>
                            <input type="text" name="consumer_key" class="form-control" placeholder="ck_xxx" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Consumer Secret</label>
                            <input type="password" name="consumer_secret" class="form-control" placeholder="cs_xxx"
                                required>
                        </div>

                        <div class="d-flex gap-2">
                            <button class="btn btn-primary" type="submit">
                                <span class="btn-label">Save Store</span>
                            </button>
                        </div>
                    </form>

                    @if ($errors->any())
                    <div class="alert alert-danger mt-3">
                        @foreach ($errors->all() as $e) <div>{{ $e }}</div> @endforeach
                    </div>
                    @endif

                    @if (session('success'))
                    <div class="alert alert-success mt-3">{{ session('success') }}</div>
                    @endif
                </div>
            </div>
        </div>

        {{-- TABLE: Connected stores --}}
        <div class="col-12 col-lg-7">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="mb-0">Connected Stores</h5>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Store URL</th>
                                    <th>Enabled</th>
                                    <th>Last Sync</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($stores as $store)
                                <tr>
                                    <td class="fw-medium">{{ $store->store_url }}</td>
                                    <td>
                                        <span
                                            class="rounded p-1 px-2 {{ $store->enabled ? 'bg-success' : 'bg-secondary' }}">
                                            {{ $store->enabled ? 'Enabled' : 'Disabled' }}
                                        </span>
                                    </td>
                                    <td>
                                        @php
                                        $ls = $store->last_orders_sync_at ?? $store->last_products_sync_at;
                                        @endphp
                                        {{ $ls ? $ls->diffForHumans() : '—' }}
                                    </td>
                                    <td class="text-end">
                                        {{-- Import Products --}}
                                        <form class="d-inline" method="GET"
                                            action="{{ route('seller.woocommerce.all.products') }}">
                                            <input type="hidden" name="store_id" value="{{ $store->id }}">
                                            <button class="btn btn-sm btn-outline-primary" {{ $store->enabled ? '' :
                                                'disabled' }}>
                                                Import Products
                                            </button>
                                        </form>

                                        {{-- Import Orders --}}
                                        <form class="d-inline" method="GET"
                                            action="{{ route('seller.woocommerce.all.orders') }}">
                                            <input type="hidden" name="store_id" value="{{ $store->id }}">
                                            <button class="btn btn-sm btn-outline-secondary" {{ $store->enabled ? '' :
                                                'disabled' }}>
                                                Import Orders
                                            </button>
                                        </form>

                                        <a href="{{ route('seller.woocommerce.list.products', ['store_id' => $store->id]) }}"
                                            class="btn btn-sm btn-outline-primary">Products</a>

                                        <a href="{{ route('seller.woocommerce.list.orders', ['store_id' => $store->id]) }}"
                                            class="btn btn-sm btn-outline-secondary">Orders</a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">No stores connected yet.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>
@endsection
