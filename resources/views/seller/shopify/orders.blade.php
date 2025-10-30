@extends('seller.layouts.app')

@section('panel_content')

<div class="aiz-titlebar mt-2 mb-4">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1 class="h3">{{ translate('Orders') }}</h1>
        </div>
    </div>
</div>

<div class="card">
    <form class="" id="sort_orders" action="" method="GET">
        <div class="card-header row gutters-5">

            <div class="col">
                <h5 class="mb-md-0 h6">{{ translate('All Shopify Orders') }}</h5>
            </div>

            <div class="dropdown mb-2 mb-md-0">
                <button class="btn border dropdown-toggle" type="button" data-toggle="dropdown">
                    {{translate('Bulk Action')}}
                </button>
                <div class="dropdown-menu dropdown-menu-right">
                    <a class="dropdown-item confirm-alert" href="javascript:void(0)" data-target="#bulk-delete-modal">
                        {{translate('Delete selection')}}</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="input-group input-group-sm">
                    <input type="text" autofocus class="form-control" id="search" name="search" @isset($search)
                        value="{{ $search }}" @endisset placeholder="{{ translate('Search order') }}">
                </div>
            </div>

        </div>

        <div class="card-body">
            <table class="table aiz-table mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:14rem">Order</th>
                        <th style="width:12rem">Status</th>
                        <th style="width:10rem" class="text-end">Total</th>
                        <th style="width:22rem">Billing</th>
                        <th>Items</th>
                        <th style="width:8rem" class="text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($orders as $order)
                    <tr>
                        <td>{{ $order->name }}</td>
                        <td>{{ $order->financial_status ?? '—' }} / {{ $order->fulfillment_status ?? 'unfulfilled' }}
                        </td>
                        <td>{{ number_format($order->total_price, 2) }} {{ $order->currency_code }}</td>
                        <td>
                            @php $b = $order->billing_address ?? []; @endphp
                            {{ $b['name'] ?? (($b['first_name'] ?? '').' '.($b['last_name'] ?? '')) }}<br>
                            {{ $b['address1'] ?? '' }}, {{ $b['city'] ?? '' }} {{ $b['zip'] ?? '' }} {{ $b['country'] ??
                            '' }}
                        </td>
                        <td>
                            <ul class="mb-0">
                                @foreach (($order->line_items ?? []) as $li)
                                <li>
                                    {{ $li['title'] ?? 'Item' }} × {{ $li['quantity'] ?? 1 }}
                                    — {{ number_format((float)($li['price'] ?? 0), 2) }} {{ $order->currency_code }}
                                </li>
                                @endforeach
                            </ul>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="aiz-pagination">
                {{ $orders->links() }}
            </div>
        </div>

    </form>
</div>

@endsection
