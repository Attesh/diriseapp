@extends('layouts.vertical-menu.master')
@section('css')

<link href="{{ URL::asset('assets/plugins/summernote/summernote-bs4.css')}}" rel="stylesheet">
<link href="{{ URL::asset('assets/plugins/wysiwyag/richtext.css')}}" rel="stylesheet">

@endsection

@section('page-header')
    <!-- PAGE-HEADER -->
        <div>
            <h1 class="page-title">{{$title}}</h1>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard.order.index') }}">Order</a></li>
                <li class="breadcrumb-item active" aria-current="page">Details</li>
            </ol>
        </div>
    <!-- PAGE-HEADER END -->
@endsection
@section('content')

<div class="card">
<div class="card-body">
<div class="content-wrapper">
  <section class="content-header">
     <div class="container-fluid">
        <form method="POST" action="{{ route('dashboard.order.update',$order->id) }}" enctype="multipart/form-data">
            @csrf
            @method('put')
            <div class="row">
                <div class="col-12">
                    <div class="invoice p-3 mb-3">
                        @php
                            $date = date("d F Y", strtotime($order->created_at));
                            // $amount = ($order->product_price) * ($order->quantity);
                            // $t_amount = $amount+($order->shipping_price);
                        @endphp

                        <div class="row">
                            <div class="col-12">
                                <h2>
                                    Order #0{{$order->id}} Details
                                   <small class="float-right">Date:{{$date}}</small>
                                </h2>
                            </div>
                        </div>

                        <div class="row invoice-info">
                            <div class="col-sm-4 invoice-col edit_billing1">
                                <h3><strong>Billing Details </strong></h3>
                                        First Name : {{ isset($order->first_name) ? $order->first_name : $user_detail->first_name }}<br>
                                        Last Name : {{ isset($order->billing_last_name)  ? $order->billing_last_name : $user_detail->last_name }}<br>
                                        Phone : {{ isset($order->billing_phone) ? $order->billing_phone : $user_detail->phone}}<br>
                                        City : {{ $order->billing_city ?? '' }}<br>
                                        Address : {{ $order->billing_address2 ?? '' }}<br>
                                        <!-- Address-2 : <br> -->
                                        Zip-Code : {{ $order->billing_zip_code ?? '' }}<br> 
                            </div>

                            <div class="col-sm-4 invoice-col edit_shipping1">
                                <h3><strong>Shipping Details</strong></h3>
                                    First Name : {{ isset($order->shipping_first_name) ? $order->shipping_first_name : $user_detail->first_name }}<br>
                                    Last Name : {{ isset($order->shipping_last_name) ? $order->shipping_last_name : $user_detail->last_name}}<br>
                                    Phone : {{ isset($order->shipping_phone) ? $order->shipping_phone : $user_detail->phone}}<br>
                                    City : {{ $order->shipping_city ?? '' }}<br>
                                    Address : {{ $order->shipping_address2 ?? '' }}<br>
                                    <!-- Address-2 : <br> -->
                                    Zip-Code : {{ $order->shipping_zip_code ?? '' }}<br>
                            </div>

                            {{-- <div class="col-sm-4 invoice-col edit_shipping1">
                                <h3><strong>Vendor Details</strong></h3>
                                    First Name : {{ $vendor_details->first_name ?? '' }}<br>
                                    Last Name : {{ $vendor_details->last_name ?? '' }}<br>
                                    Phone : {{ $vendor_details->phone ?? '' }}<br>
                                    Country : {{ $vendor_details->country_id ?? '' }}<br>
                                    Address : {{ $vendor_details->street_name ?? '' }}<br>
                                    Address-2 : <br>
                                    Zip-Code : {{ $vendor_details->shipping_zip_code ?? '' }}<br>
                            </div> --}}

                            <input type ="hidden" value="{{$order->id}}" name = "order_id">
                           
                            @if(isset($order) && $order->is_shipment_created == true)
                                <div class="col-sm-4 invoice-col edit_billing1">
                                    <h3><strong>Tracking Details</strong></h3>
                                    Tracking No.: {{ $shiped->tracking_no ?? '' }}<br>
                                    Provider: {{ ucfirst($shiped->provider) ?? '' }}<br>
                                    Label: <a href="{{ $shiped->label ?? '#' }}" class="btn btn-sm btn-danger" target="_blank">PDF</a>
                                </div>
                            @endif
                        </div>
                    </div>

                <div class="row">
                    <div class="col-12">
                        <div class="form-group">
                            <label class="form-label">Order Status</label>

                            <select name="order_status" class="form-control" id="pc">
                                {{-- <option value="new" {{ $order->status == 'new' ?  'selected' : '' }}>New</option> --}}
                                <option value="order placed" {{ $order->status == 'order placed' ?  'selected' : '' }}>Order Placed</option>
                                <option value="cancel requested" {{ $order->status == 'cancel requested' ?  'selected' : '' }}>Cancel Request</option>
                                <option value="order incomplete" {{ $order->status == 'order incomplete' ?  'selected' : '' }}>Order Incomplete</option>
                                <option value="packed" {{ $order->status == 'packed' ?  'selected' : '' }}>Packed</option>
                                <option value="ready to ship" {{ $order->status == 'ready to ship' ?  'selected' : '' }}>Ready to Ship</option>
                                <option value="shipped" {{ $order->status == 'shipped' ?  'selected' : '' }}>Shipped</option>
                                <option value="delivered" {{ $order->status == 'delivered' ?  'selected' : '' }}>Delivered</option>
                                <option value="out of delivery" {{ $order->status == 'out of delivery' ?  'selected' : '' }}>Out Of Delivery</option>
                                <option value="return" {{ $order->status == 'return' ?  'selected' : '' }}>Return</option>
                                <option value="refunded" {{ $order->status == 'refunded' ?  'selected' : '' }}>Refunded</option>
                                <option value="cancelled" {{ $order->status == 'cancelled' ?  'selected' : '' }}>Cancelled</option>
                                <option value="out for reach" {{ $order->status == 'out for reach' ?  'selected' : '' }}>Out For Reach</option>
                                <option value="payment pending" {{ $order->status == 'payment pending' ?  'selected' : '' }}>Payment Pending</option>
                                <option value="payment failed" {{ $order->status == 'payment failed' ?  'selected' : '' }}>Payment Failed</option>
                            </select>
                        </div>
                    </div>


                    <div class="col-12">
                        <div class="form-group">
                            <label class="form-label">Status Note</label>
                            @if(!empty($ordernotedata))
                            <textarea class="form-control" name="status_note" rows="4" placeholder="text here.." value="">{{isset($ordernotedata->order_note) ? $ordernotedata->order_note : $ordernotedata->order_note}}</textarea>
                            @endif
                        </div>
                    </div>
                </div>

                 @if(Session::has('success'))
                  <div class="alert alert-success">{{Session::get('success')}}</div>
                 @endif
                 @if(Session::has('error'))
                  <div class="alert alert-danger">{{Session::get('error')}}</div>
                 @endif

                <button class="btn buttons mt-3 " type="submit">Submit</button>
                @if($order->is_shipment_created == false)
                    <a class="btn btn-secondary-light mt-3 " href="{{url('dashboard/create-shipment',$order->id)}}" style="margin-left:10px;" type="submit">Create shipment</a> 
                @endif

                <input type="checkbox" id="editCheckbox" name="editCheckbox" value="1" style="margin-left:20px"> Edit Shipment
                <div id="editFields" style="display: none;">
                    <div class="row cloned-row">
                       
                        <!-- Weight -->
                        <div class="col-md-1" style="margin-top: 18px;">
                            <div class="form-group">
                                <label for="weight">Weight</label>
                                <input type="text" id="weight" name="weight" class="form-control" >
                            </div>
                        </div>
                        <div class="col-md-2" style="margin-top: 18px;">
                            <div class="form-group">
                            <label for="weight_unit">Weight Unit</label>
                                <select name="weight_unit" class="form-control" required>
                                    <option value="KG">kg</option>
                                    <option value="LB">lb</option>
                                </select>
                            </div>
                        </div>

                        <!-- Dimensions -->
                        <!-- <div class="col-md-4">
                            <div class="form-group">
                                <label for="dimensions">Dimensions (L x W x H):</label>
                                <input type="text" id="dimensions" name="dimensions" class="form-control" required>
                            </div>
                        </div> -->
                        <div class="col-md-1" style="margin-top: 18px;">
                            <div class="form-group">
                                <label for="dimensions">Length</label>
                                <input type="text" id="length" name="length" class="form-control" >
                            </div>
                        </div>
                        <div class="col-md-1" style="margin-top: 18px;">
                            <div class="form-group">
                                <label for="dimensions">Width</label>
                                <input type="text" id="width" name="width" class="form-control" >
                            </div>
                        </div>
                        <div class="col-md-1" style="margin-top: 18px;">
                            <div class="form-group">
                                <label for="dimensions">Height</label>
                                <input type="text" id="height" name="height" class="form-control" >
                            </div>
                        </div>
                        <!-- Measurement System -->
                        <div class="col-md-2" style="margin-top: 18px;">
                            <div class="form-group">
                                <label for="dimension_unit">Unit</label>
                                <select id="dimension_unit" name="dimension_unit" class="form-control" required>
                                    <option value="CM">cm</option>
                                    <option value="IN">in</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-1" style="margin-top: 48px;">
                            <div class="form-group">
                                <label></label>
                                <button type="button" class="btn btn-success btn-sm add-row">+</button>
                                <button type="button" class="btn btn-danger btn-sm remove-row" style="display:none;">-</button>
                            </div>
                        </div>
                        
                    </div>
                </div>
                <button id="createShipmentBtn" type="button" class="btn btn-primary" style="display: none;">Create Shipment</button>
        </form>
    </section>
  </div>

</div>  

</div> 

@if(Auth::user()->roles->first()->title == 'Admin')
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table id="" class="table table-striped table-bordered text-nowrap w-100">
                <thead>
                    <tr>
                        <th>#</th>
                        <th class="wd-15p">Product Name</th>
                        <th class="wd-15p">Cost</th>
                        <th class="wd-15p">Quantity</th>
                        <th class="wd-15p">Delivery Type</th>
                        <th class="wd-15p">status</th>
                        <th class="wd-15p">Note</th>
                        <th class="wd-15p">Total</th>
                    </tr>
                </thead>
                <tbody>          

                        @php
                            $i=1;
                            $total = 0;
                        @endphp

                        @foreach($order->orderItem as $item)
                            @php
                                $price = $item->product_price;
                                $quantity = $item->quantity;
                                $subtotal = ($price*$quantity);
                                $total = $total + $subtotal;
                                $currency = !empty($order->currency_code) && ($order->currency_code == 'USD') ? '$' : 'KD';
                                $note = App\Models\OrderProductNote::where('order_id',$item->order_id)->where('product_id',$item->product_id)->orderBy('id','desc')->first();
                            @endphp
                        <tr>

                            <td>{{ $i++ }}</td>
                            <td>{{$item->product_name}}</td>
                            <td>KWD {{$item->product_price}}</td>
                            <td>
                                <input type="hidden" name="itemid" id="itemid" value="{{$item->id}}">
                                <!-- <input type ="number" class="qty-design" min="0" value="{{$item->quantity}}" name="product_qty" id="product_qty_update" > -->
                                <input type="number" class="qty-design" min="0" value="{{ $item->quantity == -1 ? 1 : $item->quantity }}" name="product_qty" id="product_qty_update">
                                <button class="btn buttons qty-update"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></button>
                            </td>
                            <!-- <td> {{$order->delivery_type}}</td> -->
                            <td>{{ ucwords(str_replace('_', ' ', $order['delivery_type'] ?? '-')) }}</td>

                            <td>  <button  type="button" class="btn btn-sm buttons status-change" data-toggle="modal" data-target="#exampleModal1" value="{{$item->id}}" data-attr-order-id ="{{$item->order_id}}" data-attr-product-id ="{{$item->product_id}}">

                                {{$item->status}}
                                </button></td>
                            <td>{{$note->note}}</td>
                            <td>KWD {{$subtotal}}</td>
                        </tr>
                        @endforeach
                </tbody>
            </table>

            <div class="row">
                    <div class="col-6">
                       <div class="table-responsive">
                       <form action="{{route('dashboard.refund-order')}}" method="post">
                           <input type ="hidden" name="orderid" value="{{$order->id}}"> 
                           @csrf
                            <table class="table">
                                @isset($order_meta['coupon'])
                                <tr>
                                    <th>Coupon: {{$order_meta['coupon']}}</th>
                                    <td>(-) {{$order_meta['coupon_amount']}}</td>
                                </tr>
                                @endisset
                                @if(isset($shipping) && !empty($shipping))
                                    @foreach($shipping as $val)
                                    <tr>
                                        <th>{{$val->title}}</th>
                                        <td>KWD {{$val->ship_price}}</td>
                                    <tr>
                                    @endforeach
                                @else

                                <tr>
                                    <th>Shipping ({{ucwords(str_replace('_',' ',$order->shipping_title))}}):</th>
                                    <td>KWD {{$order->shipping_price}}</td>
                                </tr>
                                @endif

                                <tr>
                                    <th>Total:</th>
                                    <td>KWD {{$total + (int)$order->shipping_price}}</td>
                                </tr>

                                    <tr>
                                        <th>Refund Amount:</th>
                                        <td><input type ="text" class="form-control" name="refund_amount" value=""></td>
                                    </tr>

                                    <tr>
                                        <th>Refund Note:</th>
                                        <td><input type ="text" class="form-control" name="refund_note" value=""></td> 
                                    </tr>
                                    <tr>
                                        <td>
                                            <button class="btn buttons" type="submit" >Refund</button>
                                        </td>
                                    </tr>
                            </table>
                        </form>
                      </div>
                    </div>
                    <div class="col-6">
                        <div class="table-responsive">
                            <h3><strong>Vendor Details</strong></h3>
                                First Name : {{ $vendor_details->first_name ?? '' }}<br>
                                Last Name : {{ $vendor_details->last_name ?? '' }}<br>
                                Phone : {{ $vendor_details->phone ?? '' }}<br>
                                Country : {{ $country->name ?? '' }}<br>
                                Address : {{ $vendor_details->street_name ?? '' }}<br>
                                Address-2 : <br>
                                Zip-Code : {{ $vendor_details->shipping_zip_code ?? '' }}<br>
                        </div>
                    </div>
                </div>
        </div>                                    
    </div>
</div>

@elseif(Auth::user()->roles->contains('title', 'Vendor'))

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table id="" class="table table-striped table-bordered text-nowrap w-100">
                <thead>
                    <tr>
                        <th>#</th>
                        <th class="wd-15p">Product Name</th>
                        <th class="wd-15p">Cost</th>
                        <th class="wd-15p">Quantity</th>
                        <th class="wd-15p">Vendor Earning</th>
                        <th class="wd-15p">status</th>
                        <th class="wd-15p">Total</th>
                    </tr>
                </thead>

                <tbody>
                        @php
                            $i=1;
                            $total = 0;
                        @endphp

                        @foreach($order->orderItem as $item)
                            @php
                                $price = $item->product_price;
                                $quantity = $item->quantity;
                                $subtotal = ($price*$quantity);
                                $total = $total + $subtotal;
                                $currency = !empty($order->currency_code) && ($order->currency_code == 'USD') ? '$' : 'KD'
                            @endphp
                            @php
                                $price = $item->product_price;
                                $quantity = $item->quantity;
                                $subtotal = ($price*$quantity);
                                $total = $total + $subtotal;
                                $currency = !empty($order->currency_code) && ($order->currency_code == 'USD') ? '$' : 'KD';
                                $note = App\Models\Order::where('id',$item->order_id)->orderBy('id','desc')->first();
                            @endphp

                        <tr>
                            <td>{{ $i++ }}</td>
                            <td>{{$item->product_name}}</td>
                            <td>KWD {{$item->product_price}}</td>
                            <td>{{$item->quantity}}</td>
                            <td>KWD {{$item->product_price}}</td>
                            <td>  
                                <button  type="button" class="btn btn-sm buttons status-change" >
                                {{$item->status}}
                                {{-- {{$note->status}} --}}
                                </button>
                            </td>
                            <td>KWD {{$subtotal}}</td>
                        </tr>

                        @endforeach
                </tbody>
                <div class="row">
                    <div class="col-6">
                       <div class="table-responsive">
                        <table class="table">
                            @isset($order_meta['coupon'])
                            <tr>
                                <th>Coupon: {{$order_meta['coupon']}}</th>
                                <td>(-) {{$order_meta['coupon_amount']}}</td>
                            </tr>

                            @endisset
                            <tr>
                                <th>Shipping ({{ucwords(str_replace('_',' ',$order->shipping_title))}}):</th>
                                <td>KWD {{$order->shipping_price}}</td>
                            </tr>

                            <tr>
                                <th>Total:</th>
                                <td>KWD {{$order->discounted_price ?? 0}}</td>
                                {{-- <td>${{$item->total_price + $order->shipping_price}}</td> --}}
                            </tr>
                        </table>
                      </div>
                    </div>
                </div>
            </table>
        </div>                                    
    </div>
</div>
@endif

<!-- Modal -->

<div class="modal fade" id="exampleModal1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
      <form action ="{{ route('dashboard.chnage-order-status') }}" method="post"> 
        @csrf
          <input type="hidden" class="form-control itemid"  name="id" value="">
          <input type="hidden" class="form-control orderid"  name="orderid" value="">
          <input type="hidden" class="form-control productid"  name="productid" value="">
          <div class="modal-body">
            <label>Change status</label>
           <select class="form-control select2" name="status" >
               <option value="new">new</option>
               <!-- <option value="in process">in process</option> -->
               <!-- <option value="packed">packed</option> -->
               <!-- <option value="ready to ship">ready to ship</option> -->
               <option value="shipped">shipped</option>
               <option value="out for delivery">out for delivery</option>
               <option value="delivered">delivered</option>
               <option value="cancelled">cancelled</option>
               <option value="return">return</option>
               <option value="refunded">refunded</option>
               <option value="out for reach">out for reach</option>
           </select>
          </div>
        <div class="modal-body">
          <label>Add Note</label>
          <textarea class="form-control" name="comment" value="" required></textarea>
        </div>

        <div class="modal-footer">
            <button type="submit" class="btn btn-primary">Save changes</button>
        </div>

        </form>
      </div>
    </div>
  </div>  
@endsection

@section('js')

<script src="{{ URL::asset('assets/plugins/chart/Chart.bundle.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/chart/utils.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/wysiwyag/jquery.richtext.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/wysiwyag/wysiwyag.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/summernote/summernote-bs4.js') }}"></script>
<script src="{{ URL::asset('assets/js/summernote.js') }}"></script>
<script src="{{ URL::asset('assets/js/formeditor.js') }}"></script>

<script>
 $('document').ready(function() {
     $('.note-codable').attr('name', 'content').html('{{old('body')}}');
  });
</script>

<script type="text/javascript">
    $(document).ready(function() {
        $('.edit_billing2').hide();
        $('.edit_shipping2').hide();
      $('.edit_billing').on('click', function() {
       $('.edit_billing1').hide();
       $('.edit_billing2').show();
      });
    });

    $(document).ready(function() {
      $('.edit_shipping').on('click', function() {
       $('.edit_shipping1').hide();
       $('.edit_shipping2').show();
      });

      $('.status-change').on('click', function() {
      var status = $(this).val();
      var orderid = $(this).attr("data-attr-order-id");
      var productid = $(this).attr("data-attr-product-id");
      $('.itemid').val(status);
      $('.orderid').val(orderid);
      $('.productid').val(productid);

    });

    $(document).ready(function () {
        $('#country').on('change', function () {
            var idCountry = this.value;
            $("#state").html('');

            $.ajax({
                url: "{{url('dashboard/fetch-states')}}",
                type: "POST",
                data: {
                    country_id: idCountry,
                    _token: '{{csrf_token()}}'
                },

                dataType: 'json',
                success: function (result) {
                    $('#state').html('<option value="">Select State</option>');
                    $.each(result.states, function (key, value) {
                        $("#state").append('<option value="' + value
                            .state_id + '">' + value.state_name + '</option>');
                    });

                    $('#city').html('<option value="">Select City</option>');
                }
            });
        });

        $('#state').on('change', function () {
            var idState = this.value;
            $("#city").html('');

            $.ajax({
                url: "{{url('dashboard/fetch-cities')}}",
                type: "POST",
                data: {
                    state_id: idState,
                    _token: '{{csrf_token()}}'
                },

                dataType: 'json',
                success: function (res) {
                    $('#city').html('<option value="">Select City</option>');
                    $.each(res.cities, function (key, value) {
                        $("#city").append('<option value="' + value
                            .city_id + '">' + value.city_name + '</option>');
                    });
                }
            });
        });

        $('.qty-update').on('click', function (){
            var qty = $('#product_qty_update').val();
            var itemid = $('#itemid').val();
            $.ajax({
                type: 'GET',
                url: '{{ route("dashboard.order-qty-update") }}',
                data: {
                             qty: qty,
                             itemid: itemid,
							_token: '{{csrf_token()}}'
					},

                dataType: "json",
                success: function(data) {
                    console.log( data );    
                    location.reload();
                }
            });
        });
    });
});
</script>

<script>
    $(document).ready(function() {
        $('#editCheckbox').change(function() {
            if(this.checked) {
                $('#editFields').show();
            } else {
                $('#editFields').hide();
            }
        });
    });
</script>

<script>
    function checkFields() {
        var allFilled = true;
        $('.cloned-row').each(function () {
            $(this).find('input, select').each(function () {
                if ($(this).prop('required') && !$(this).val()) {
                    allFilled = false;
                    return false;
                }
            });
            if (!allFilled) return false;
        });
        return allFilled;
    }

    function toggleCreateButton() {
        if (checkFields()) {
            $('#createShipmentBtn').show();
        } else {
            $('#createShipmentBtn').hide();
        }
    }

    function toggleRemoveButton() {
        if ($('.cloned-row').length > 1) {
            $('.remove-row').show();
        } else {
            $('.remove-row').hide();
        }
    }

    $(document).on('input change', '.cloned-row input, .cloned-row select', function () {
        toggleCreateButton();
        toggleRemoveButton();
    });

    // Add a row
    $(document).on('click', '.add-row', function () {
        var clonedRow = $('.cloned-row').first().clone();
        clonedRow.find('input, select').val('');
        $('.cloned-row').last().after(clonedRow);
        toggleCreateButton();
        toggleRemoveButton();
    });

    $(document).on('click', '.remove-row', function () {
        $(this).closest('.cloned-row').remove();
        toggleCreateButton();
        toggleRemoveButton();
    });

    toggleRemoveButton();
</script>

<script>
    document.getElementById('createShipmentBtn').addEventListener('click', function() {
        var payload = [];

        var clonedRows = document.querySelectorAll('.cloned-row');
        
        clonedRows.forEach(function(row) {
            var packageData = {};
            
            var weight = row.querySelector('[name="weight"]').value;
            var weightUnit = row.querySelector('[name="weight_unit"]').value;
            var length = row.querySelector('[name="length"]').value;
            var width = row.querySelector('[name="width"]').value;
            var height = row.querySelector('[name="height"]').value;
            var dimensionUnit = row.querySelector('[name="dimension_unit"]').value;

            // packageData.groupPackageCount = "1";
            packageData = {
                weight_unit: weightUnit,
                weight: weight,
                length: length,
                width: width,
                height: height,
                units: dimensionUnit
            };


            
            payload.push(packageData);
        });
        // clonedRows.forEach(function(row) {
        //     var packageData = {};
            
        //     var weight = row.querySelector('[name="weight"]').value;
        //     var weightUnit = row.querySelector('[name="weight_unit"]').value;
        //     var length = row.querySelector('[name="length"]').value;
        //     var width = row.querySelector('[name="width"]').value;
        //     var height = row.querySelector('[name="height"]').value;
        //     var dimensionUnit = row.querySelector('[name="dimension_unit"]').value;

        //     packageData.groupPackageCount = "1";
        //     packageData.weight = {
        //         units: weightUnit,
        //         value: weight
        //     };
        //     packageData.dimensions = {
        //         length: length,
        //         width: width,
        //         height: height,
        //         units: dimensionUnit
        //     };
            
        //     payload.push(packageData);
        // });

        console.log(payload);
        $.ajax({
            method: "GET",
            url: "{{ url('dashboard/create-shipment', $order->id) }}",
            data: { payload: payload }
        })
    });
</script>
@endsection







