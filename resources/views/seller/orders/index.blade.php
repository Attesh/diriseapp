@extends('seller.layouts.app')

@section('panel_content')

<div class="card">
    <form class="" action="" id="sort_orders" method="GET">
        <div class="card-header row gutters-5">
            <div class="col text-center text-md-left">
                <h5 class="mb-md-0 h6">{{ translate('Orders') }}</h5>
            </div>

            <div class="dropdown mb-2 mb-md-0">
                <button class="btn border dropdown-toggle" type="button" data-toggle="dropdown">
                    {{ translate('Bulk Action') }}
                </button>
                <div class="dropdown-menu dropdown-menu-right">
                    <a class="dropdown-item" href="javascript:void(0)" onclick="order_bulk_export()">{{
                        translate('Export') }}</a>
                    <a class="dropdown-item" href="javascript:void(0)">{{ translate('Execute the order') }}</a>
                    <a class="dropdown-item" href="javascript:void(0)">{{ translate('Move to trash') }}</a>
                    <a class="dropdown-item" href="javascript:void(0)">{{ translate('Print invoices') }}</a>
                    <a class="dropdown-item" href="javascript:void(0)">{{ translate('Download invoices') }}</a>
                    <a class="dropdown-item" href="javascript:void(0)">{{ translate('Mark is waiting for payment')
                        }}</a>
                    <a class="dropdown-item" href="javascript:void(0)">{{ translate('Mark new request') }}</a>
                    <a class="dropdown-item" href="javascript:void(0)">{{ translate('Mark in preparation') }}</a>
                    <a class="dropdown-item" href="javascript:void(0)">{{ translate('Mark in delivery') }}</a>
                    <a class="dropdown-item" href="javascript:void(0)">{{ translate('Mark Delivered') }}</a>
                    <a class="dropdown-item" href="javascript:void(0)">{{ translate('Mark is commenting') }}</a>
                    <a class="dropdown-item" href="javascript:void(0)">{{ translate('Mark failed') }}</a>
                    <a class="dropdown-item" href="javascript:void(0)">{{ translate('Mark completed') }}</a>
                </div>
            </div>
            <div class="col-md-3 ml-auto">
                <select class="form-control aiz-selectpicker"
                    data-placeholder="{{ translate('Filter by Payment Status') }}" name="payment_status"
                    onchange="sort_orders()">
                    <option value="paid" @isset($payment_status) @if ($payment_status=='paid' ) selected @endif
                        @endisset>
                        {{ translate('Paid') }}</option>
                    {{-- <option value="unpaid" @isset($payment_status) @if ($payment_status=='unpaid' ) selected @endif
                        @endisset>
                        {{ translate('unpaid') }}</option> --}}
                </select>
            </div>

            <div class="col-md-3 ml-auto">
                <select class="form-control aiz-selectpicker"
                    data-placeholder="{{ translate('Filter by Payment Status') }}" name="delivery_status"
                    onchange="sort_orders()">
                    <option value="">{{ translate('Filter by Deliver Status') }}</option>
                    <option value="pending" @isset($delivery_status) @if ($delivery_status=='pending' ) selected @endif
                        @endisset>
                        {{ translate('Pending') }}</option>
                    <option value="confirmed" @isset($delivery_status) @if ($delivery_status=='confirmed' ) selected
                        @endif @endisset>
                        {{ translate('Confirmed') }}</option>
                    <option value="on_the_way" @isset($delivery_status) @if ($delivery_status=='on_the_way' ) selected
                        @endif @endisset>
                        {{ translate('On The Way') }}</option>
                    <option value="delivered" @isset($delivery_status) @if ($delivery_status=='delivered' ) selected
                        @endif @endisset>
                        {{ translate('Delivered') }}</option>
                </select>
            </div>
            <div class="col-md-3">
                <div class="from-group mb-0">
                    <input type="text" class="form-control" id="search" name="search" value="{{ $sort_search ?? '' }}"
                        placeholder="{{ translate('Type Order code & hit Enter') }}">
                </div>
            </div>
        </div>


        @if (count($orders) > 0)
        <div class="card-body p-3">
            <table class="table aiz-table mb-0">
                <thead>
                    <tr>
                        <th>
                            <div class="form-group">
                                <div class="aiz-checkbox-inline">
                                    <label class="aiz-checkbox">
                                        <input type="checkbox" class="check-all">
                                        <span class="aiz-square-check"></span>
                                    </label>
                                </div>
                            </div>
                        </th>
                        <th>{{ translate('Order Code') }}</th>
                        <th data-breakpoints="lg">{{ translate('Num. of Products') }}</th>
                        <th data-breakpoints="lg">{{ translate('Customer') }}</th>
                        <th data-breakpoints="md">{{ translate('Quantity') }}</th>
                        <th data-breakpoints="md">{{ translate('Amount') }}</th>
                        <th data-breakpoints="lg">{{ translate('Delivery Status') }}</th>
                        <th>{{ translate('Products') }}</th>
                        <th>{{ translate('Date') }}</th>
                        <th>{{ translate('Payment Status') }}</th>
                        <th class="text-right">{{ translate('Options') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $key => $order_id)
                    @php
                    $order = \App\Models\Order::find($order_id->id);
                    @endphp
                    @if ($order != null)
                    <tr>
                        <td>
                            <div class="form-group">
                                <div class="aiz-checkbox-inline">
                                    <label class="aiz-checkbox">
                                        <input type="checkbox" class="check-one" name="id[]" value="{{ $order->id }}">
                                        <span class="aiz-square-check"></span>
                                    </label>
                                </div>
                            </div>
                        </td>
                        <td>
                            <a href="#{{ $order->code }}" onclick="show_order_details({{ $order->id }})">{{ $order->code
                                }}</a>
                            @if (addon_is_activated('pos_system') && $order->order_from == 'pos')
                            <span class="badge badge-inline badge-danger">{{ translate('POS') }}</span>
                            @endif
                        </td>
                        <td>
                            {{ count($order->orderDetails->where('seller_id', Auth::user()->id)) }}
                        </td>
                        <td>
                            {{optional($order->user)->name ?? translate('Guest') }}
                        </td>
                        <td>

                            @php
                            $totalQuantity = $order->orderDetails->sum('quantity');
                            @endphp
                            {{ $totalQuantity }}
                        </td>
                        <td>
                            {{ single_price($order->grand_total) }}
                        </td>
                        <td>
                            @php
                            $status = $order->delivery_status;
                            @endphp
                            {{ translate(ucfirst(str_replace('_', ' ', $status))) }}
                        </td>


                        <td>
                            @foreach ($order->orderDetails as $orderDetail)
                            @php
                            $product = $orderDetail->product;
                            @endphp
                            @if ($product)
                            <p>{{ $product->name }} </p>
                            @else
                            <p>{{ translate('Product Not Found') }}</p>
                            @endif
                            @endforeach
                        </td>

                        <td>
                            {{ $order->created_at->format('d M, Y') }}
                        </td>
                        <td>
                            @if ($order->payment_status == 'paid')
                            <span class="badge badge-inline badge-success">{{ translate('Paid') }}</span>
                            @else
                            <span class="badge badge-inline badge-danger">{{ translate('Unpaid') }}</span>
                            @endif
                        </td>
                        <td class="text-right">
                            @if (addon_is_activated('pos_system') && $order->order_from == 'pos')
                            <a class="btn btn-soft-success btn-icon btn-circle btn-sm"
                                href="{{ route('seller.invoice.thermal_printer', $order->id) }}" target="_blank"
                                title="{{ translate('Thermal Printer') }}">
                                <i class="las la-print"></i>
                            </a>
                            @endif

                            <a href="{{ route('seller.orders.show', encrypt($order->id)) }}"
                                class="btn btn-soft-info btn-icon btn-circle btn-sm"
                                title="{{ translate('Order Details') }}">
                                <i class="las la-eye"></i>
                            </a>

                            <a href="{{ route('seller.invoice.download', $order->id) }}"
                                class="btn btn-soft-warning btn-icon btn-circle btn-sm"
                                title="{{ translate('Download Invoice') }}">
                                <i class="las la-download"></i>
                            </a>

                            <a href="{{ route('seller.invoice.view', $order->id) }}" target="_blank"
                                class="btn btn-soft-warning btn-icon btn-circle btn-sm"
                                title="{{ translate('View Invoice') }}">
                                <i class="las la-file-invoice"></i>
                            </a>

                            {{-- <a href="javascript:void(0);" class="btn btn-soft-primary btn-icon btn-circle btn-sm"
                                title="{{ translate('Mark as In Delivery') }}"
                                onClick="update_delivery_status({{ $order->id }}, 'on_the_way')">
                                <i class="las la-truck"></i>
                            </a>

                            <a href="javascript:void(0);" class="btn btn-soft-success btn-icon btn-circle btn-sm"
                                title="{{ translate('Mark as Delivered') }}"
                                onClick="update_delivery_status({{ $order->id }}, 'delivered')">
                                <i class="las la-check-circle"></i>
                            </a>

                            <a href="javascript:void(0);" class="btn btn-soft-success btn-icon btn-circle btn-sm"
                                title="{{ translate('Mark as Completed') }}"
                                onClick="update_delivery_status({{ $order->id }}, 'completed')">
                                <i class="las la-clipboard-check"></i>
                            </a>

                            <a href="javascript:void(0);" class="btn btn-soft-danger btn-icon btn-circle btn-sm"
                                title="{{ translate('Cancel Order') }}"
                                onClick="update_delivery_status({{ $order->id }}, 'cancelled')">
                                <i class="las la-times-circle"></i>
                            </a> --}}
                        </td>

                        @endif
                        @endforeach
                </tbody>

            </table>
            <div class="aiz-pagination">
                {{ $orders->links() }}
            </div>
        </div>
        @else
            <div class="card-body p-3">
            <table class="table aiz-table mb-0">
                <thead>
                    <tr>
                        <th>{{ translate('Order Code') }}</th>
                        <th data-breakpoints="lg">{{ translate('Num. of Products') }}</th>
                        <th data-breakpoints="lg">{{ translate('Customer') }}</th>
                        <th data-breakpoints="md">{{ translate('Quantity') }}</th>
                        <th data-breakpoints="md">{{ translate('Amount') }}</th>
                        <th data-breakpoints="lg">{{ translate('Delivery Status') }}</th>
                        <th>{{ translate('Products') }}</th>
                        <th>{{ translate('Date') }}</th>
                        <th>{{ translate('Payment Status') }}</th>
                        <th class="text-right">{{ translate('Options') }}</th>
                    </tr>
                </thead>
                <tbody>
                    <td colspan="10" class="text-center">
                        <h4 class="mb-0">{{ translate('No record found!') }}</h4>
                    </td>
                </tbody>
            </table>
        </div>
        @endif
    </form>
    <form action="{{route('seller.orders.update_delivery_status')}}" method="POST" id="update_delivery_status">
        @csrf
        <input type="hidden" name="order_id" id="id">
        <input type="hidden" name="status" id="status">
    </form>

</div>

@endsection

@section('script')
<script type="text/javascript">
    $(document).on("change", ".check-all", function() {
    if (this.checked) {
            $('.check-one:checkbox').each(function() {
                this.checked = true;
            });
        } else {
            $('.check-one:checkbox').each(function() {
                this.checked = false;
            });
        }
    });

    function sort_orders(el) {
        $('#sort_orders').submit();
    }

    function order_bulk_export (){
        var url = @json(route('seller.order-bulk-export'));
        $("#sort_orders").attr("action", url);
        $('#sort_orders').submit();
        $("#sort_orders").attr("action", '');
    }

    function update_delivery_status(id, status){
        var update_delivery_status = @json(route('seller.orders.update_delivery_status'));
        $('#id').val(id);
        $('#status').val(status);
        $('#update_delivery_status').submit();
    }
</script>
@endsection
