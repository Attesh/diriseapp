@extends('seller.layouts.app')
@section('panel_content')

<div class="container-xxl flex-grow-1 container-p-y">

    <div class="card mb-4">
        <div class="card-body">
            <form class="row g-2" method="GET" action="{{ route('seller.shopify.products') }}">
                <div class="col-sm-8 col-md-6">
                    <input type="text" name="q" value="{{ $q ?? '' }}" class="form-control"
                        placeholder="Search title, handle, vendor">
                </div>
                <div class="col-sm-auto">
                    <button class="btn btn-primary">Search</button>
                    <a class="btn btn-outline-secondary" href="{{ route('seller.shopify.products') }}">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table">
                <thead class="table-light">
                    <tr>
                        <th style="width:64px">Image</th>
                        <th>Product</th>
                        <th>Vendor / Type</th>
                        <th class="text-center">Variants</th>
                        <th class="text-center">Inventory</th>
                        <th class="text-center">Published</th>
                        <th style="width:14rem">Updated</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $p)
                    @php
                    $images = is_array($p->images) ? $p->images : (json_decode($p->images ?? '[]', true) ?: []);
                    $first = data_get($images, '0.src');
                    $variants = is_array($p->variants) ? $p->variants : (json_decode($p->variants ?? '[]', true) ?: []);
                    @endphp
                    <tr>
                        <td>
                            @if($first)
                            <img src="{{ $first }}" alt="" class="rounded"
                                style="width:48px;height:48px;object-fit:cover">
                            @else
                            <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                style="width:48px;height:48px">—</div>
                            @endif
                        </td>
                        <td class="align-middle">
                            <div class="fw-semibold">{{ $p->title }}</div>
                            <div class="text-muted small">/products/{{ $p->handle }}</div>
                            @if(!empty($p->tags))
                            <div class="small">
                                @foreach(explode(',', $p->tags) as $tag)
                                @if(trim($tag)!=='')
                                <span class="badge bg-label-secondary me-1">{{ trim($tag) }}</span>
                                @endif
                                @endforeach
                            </div>
                            @endif
                        </td>
                        <td class="align-middle">
                            <div>{{ $p->vendor ?: '—' }}</div>
                            <div class="text-muted small">{{ $p->product_type ?: '—' }}</div>
                        </td>
                        <td class="align-middle text-center">{{ is_countable($variants) ? count($variants) : 0 }}</td>
                        <td class="align-middle text-center">{{ (int) $p->total_inventory }}</td>
                        <td class="align-middle text-center">
                            @if($p->published)
                            <span class="badge bg-success">Yes</span>
                            @else
                            <span class="badge bg-secondary">No</span>
                            @endif
                        </td>
                        <td class="align-middle">
                            @if($p->shopify_updated_at)
                            <span title="{{ $p->shopify_updated_at }}">{{
                                \Illuminate\Support\Carbon::parse($p->shopify_updated_at)->diffForHumans() }}</span>
                            @else
                            —
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No products found.</td>
                    </tr>
                    @endforelse
                </tbody>
                @if(method_exists($products, 'links'))
                <tfoot>
                    <tr>
                        <td colspan="7">{{ $products->withQueryString()->links() }}</td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>

</div>
@endsection
