@extends('layouts.vertical-menu.master')
@section('css')
<link href="{{ URL::asset('assets/plugins/datatable/dataTables.bootstrap4.min.css')}}" rel="stylesheet">
<link href="{{ URL::asset('assets/plugins/select2/select2.min.css')}}" rel="stylesheet">
<style type="text/css">
    .d-flex form {
        margin-right: 10px;
    }
</style>
@endsection
@section('page-header')
{{-- PAGE-HEADER --}}
<div>
    <h1 class="page-title">{{$title}}</h1>
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="#">Order</a></li>
        <li class="breadcrumb-item active" aria-current="page">List</li>
    </ol>
</div>
{{-- PAGE-HEADER END --}}
@endsection
@section('content')
<!-- ROW-1 OPEN -->
@if(Auth::user()->roles->first()->title == 'Admin')
<div class="row">
    <div class="col-md-12 col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="form-group mt-5 float-right">
                    <label for="checkAll" class="form-label">
                    Select all
                        <input type="checkbox" id="checkAll">
                    <button type="button" id="deleteSelected" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button></label>
                </div>
                <div class="table-responsive">
                    <div class="paging-section">
                        <div class="d-flex">
                            <form method="get" class="page-number">
                                <select id="pagination" name="paginate" class="form-control select2">
                                    <option value="10" {{ isset($_GET['paginate']) && ($_GET['paginate'] == 10) ? 'selected':''}}>10</option>
                                    <option value="20" {{ isset($_GET['paginate']) && ($_GET['paginate'] == 20) ? 'selected':''}}>20</option>
                                    <option value="30" {{ isset($_GET['paginate']) && ($_GET['paginate'] == 30) ? 'selected':''}}>30</option>
                                    <option value="40" {{ isset($_GET['paginate']) && ($_GET['paginate'] == 40) ? 'selected':''}}>40</option>
                                    @if(isset($_GET['page']))<input type="hidden" name="page" value="{{$_GET['page']}}">@endif
                                    <input type="submit" name=""  style="display:none;">
                            </form>
                        </div>
                        <div class="d-flex">
                            <a href="{{route('dashboard.export-orders')}}" class="form-control src-btn"><i class="fa fa-download" aria-hidden="true"></i></a>
                            <form method="get" class="d-flex">
                                <select id="filter-status" name="status" class="form-control ml-1 select2">
                                    <option value="">Select Status</option>
                                    <option value="in process" {{ (request()->get('status') == 'in process') ? 'selected' : '' }}>In Process</option>
                                    <option value="order placed" {{ (request()->get('status') == 'order placed') ? 'selected' : '' }}>Order Placed</option>
                                    <option value="shipped" {{ (request()->get('status') == 'shipped') ? 'selected' : '' }}>Shipped</option>
                                    <option value="packed" {{ (request()->get('status') == 'packed') ? 'selected' : '' }}>Packed</option>
                                    <option value="refunded" {{ (request()->get('status') == 'refunded') ? 'selected' : '' }}>Refunded</option>
                                    <option value="cancelled" {{ (request()->get('status') == 'cancelled') ? 'selected' : '' }}>Cancelled</option>
                                    <option value="delivered" {{ (request()->get('status') == 'delivered') ? 'selected' : '' }}>Delivered</option>
                                    <option value="out of delivery" {{ (request()->get('status') == 'out of delivery') ? 'selected' : '' }}>Out of delivery</option>
                                    <option value="return" {{ (request()->get('status') == 'return') ? 'selected' : '' }}>Return</option>
                                    <option value="ready to ship" {{ (request()->get('status') == 'ready to ship') ? 'selected' : '' }}>Ready to ship</option>
                                    <option value="payment pending" {{ (request()->get('status') == 'payment pending') ? 'selected' : '' }}>Payment pending</option>
                                    <option value="payment fail" {{ (request()->get('status') == 'payment fail') ? 'selected' : '' }}>Payment fail</option>
                                </select>
                                <!-- </form>
                                                        <form id="datee"> -->
                                <select id="date" name="date" class="form-control ml-1">
                                    <option value="">Select Date</option>
                                    @for($date = 1; $date <= 31; $date++) <option value="{{$date}}" {{ isset($_GET['date']) && ($_GET['date'] == $date) ? 'selected':''}}>{{$date}}</option>
                                        @endfor()
                                </select>
                                <select id="month" name="month" class="form-control ml-1">
                                    <option value="">Select Month</option>
                                    @foreach($months as $key => $month)
                                    <option value="{{$month}}" {{ isset($_GET['month']) && ($_GET['month'] == $month) ? 'selected':''}}>{{$key}}</option>
                                    @endforeach()
                                </select>
                                <select id="year" name="year" class="form-control ml-1">
                                    <option value="">Select year</option>
                                    @for($year = 2000; $year <= date("Y"); $year++) <option value="{{$year}}" {{ isset($_GET['year']) && ($_GET['year'] == $year) ? 'selected':''}}>{{$year}}</option>
                                        @endfor()
                                </select>
                                <!-- </form>
                                                        <form> -->

                                <input type="" class="form-control ml-1" id="search" name="search" value="{{ (request()->get('search') != null) ? request()->get('search') : ''}}" placeholder="Search OrderId"></input>
                                <button type="submit" class="form-control ml-1 buttons">Submit</button>
                                <a class="form-control src-btn" href="{{ route('dashboard.order.index') }}"><i class="angle fe fe-rotate-ccw"></i></a>

                            </form>
                            {{--<button type="submit" class="form-control src-btn" data-toggle="modal" data-target="#exampleModal"><i class="fa fa-upload" aria-hidden="true"></i></button> --}}

                        </div>
                    </div>
                    <table id="" class="table table-striped table-bordered text-nowrap w-100">
                        <thead>
                            <tr>
                                <th class="wd-15p">ORDER number</th>
                                <th class="wd-15p">Vendor</th>
                                <th class="wd-15p">status</th>
                                <th class="wd-15p">Delivery Type</th>
                                <th class="wd-15p">Subtotal</th>
                                <th class="wd-15p">Shipping Charges</th>
                                {{-- <th class="wd-15p">Admin Commission</th> --}}
                                <th class="wd-15p">Total</th>
                                <th>action</th>
                            </tr>
                        </thead>
                        <tbody>

                            @if(count($order)>0)
                            @foreach($order as $key => $item)
                            <tr>
                                <td><input type="checkbox" >
                                   #{{$item->id}} @if(isset($item->user) && !empty($item->user->email)) {{$item->user->email ?? '-'}} @else   <span style="color:red;font-weight:red">User Deleted</span>  @endif
                                
                                </td>
                                <td>
                                   @if(isset($item->vendor) && !empty($item->vendor->email)) {{$item->vendor->email ?? '-'}} @else   <span style="color:red;font-weight:red">Vendor Deleted</span>  @endif
                                </td>
                               

                                @if($item->status == 'order placed')
                                <td><span class=" tag tag-blue">{{ $item->status ?? '' }}</span></td>
                                @elseif($item->status == 'order incomplete')
                                <td><span class=" tag tag-azure">{{ $item->status ?? '' }}</span></td>
                                @elseif($item->status == 'in process')
                                <td><span class=" tag tag-azure">{{ $item->status ?? '' }}</span></td>
                                @elseif($item->status == 'shipped')
                                <td><span class=" tag tag-indigo">{{ $item->status ?? '' }}</span></td>
                                @elseif($item->status == 'packed')
                                <td><span class=" tag tag-orange">{{ $item->status ?? '' }}</span></td>
                                @elseif($item->status == 'refunded')
                                <td><span class=" tag tag-gray">{{ $item->status ?? '' }}</span></td>
                                @elseif($item->status == 'cancelled')
                                <td><span class=" tag tag-red">{{ $item->status ?? '' }}</span></td>
                                @elseif($item->status == 'delivered')
                                <td><span class=" tag tag-green">{{ $item->status ?? '' }}</span></td>
                                @elseif($item->status == 'out of delivery')
                                <td><span class=" tag tag-lime">{{ $item->status ?? '' }}</span></td>
                                @elseif($item->status == 'return')
                                <td><span class=" tag tag-cyan">{{ $item->status ?? '' }}</span></td>
                                @elseif($item->status == 'out for reach')
                                <td><span class=" tag tag-gray-dark">{{ $item->status ?? '' }}</span></td>
                                @elseif($item->status == 'ready to ship')
                                <td><span class=" tag tag-teal">{{ $item->status ?? '' }}</span></td>
                                @elseif($item->status == 'payment pending')
                                <td><span class=" tag tag-teal">{{ $item->status ?? ''}}</span></td>
                                @elseif($item->status == 'payment failed')
                                <td><span class=" tag tag-teal">{{ $item->status ?? ''}}</span></td>
                                @elseif($item->status == 'request return order')
                                <td><span class=" tag tag-danger">{{ $item->status ?? ''}}</span></td>
                                @endif

                                @if(isset($item) && $item !== null)
                                @php
                                        $billingDetails = json_decode($item->billing, true);
                                        // dd($billingDetails);
                                        $shipping_price = isset($billingDetails['shipping_price']) ? $billingDetails['shipping_price'] : null;
                                        $discounted_price = isset($billingDetails['discounted_price']) ? $billingDetails['discounted_price'] : null;
                                        @endphp
                                @endif

                                <td>{{ ucwords(str_replace('_', ' ', $item['delivery_type'] ?? '-')) }}</td>
                                <td> KWD {{$item['product_price'] ?? 0}} </td>
                                <td> KWD {{$item['ship_pr'] ?? 0}} </td>
                                {{-- <td>{{$order_commision}} %</td> --}}
                                {{-- <td>{{!empty($item->amount) ? ('$'.$item->amount) : '$0'}}</td> --}}
                                <td>KWD {{$discounted_price ?? '0'}}</td>
                               
                                <td>
                                    <a class="btn btn-sm buttons" href="{{ route('dashboard.order.show', $item->id) }}"><i class="fa fa-eye"></i></a>
                                    <a class="btn btn-sm buttons" href="{{ route('dashboard.invoice', $item->id) }}"><i class="fa fa-file-text"></i></a>
                                    @can('order_delete')
                                    <form action="{{ route('dashboard.order.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Are you sure');" style="display: inline-block;">
                                        <input type="hidden" name="_method" value="DELETE">
                                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                        <button type="submit" class="btn btn-sm btn-danger" value="{{ trans('global.delete') }}"><i class="fa fa-trash"></i></button>
                                    </form>
                                    @endcan
                                </td>
                            </tr>
                            @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
                <div id="pagination" class="paginate">{{{ $order->links() }}}</div>
            </div>
            <!-- TABLE WRAPPER -->
        </div>
        <!-- SECTION WRAPPER -->
    </div>
</div>
@elseif(Auth::user()->roles->contains('title', 'Vendor'))
<div class="row">
    <div class="col-md-12 col-lg-12">
        <div class="card">
            <div class="card-body">
            <div class="form-group mt-5 float-right">
                    <label for="checkAll" class="form-label">
                    Select all
                        <input type="checkbox" id="checkAll">
                    <button type="button" id="deleteSelected" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button></label>
                </div>
                <div class="table-responsive">
                    <div class="paging-section">
                        <form method="get">
                            <h6>show</h6>
                            <select id="pagination" name="paginate" class="form-control select2">
                                <option value="10" {{ isset($_GET['paginate']) && ($_GET['paginate'] == 10) ? 'selected':''}}>10</option>
                                <option value="20" {{ isset($_GET['paginate']) && ($_GET['paginate'] == 20) ? 'selected':''}}>20</option>
                                <option value="30" {{ isset($_GET['paginate']) && ($_GET['paginate'] == 30) ? 'selected':''}}>30</option>
                                <option value="40" {{ isset($_GET['paginate']) && ($_GET['paginate'] == 40) ? 'selected':''}}>40</option>
                            </select>
                            @if(isset($_GET['page']))<input type="hidden" name="page" value="{{$_GET['page']}}">@endif
                            <input type="submit" name="" style="display:none;">
                        </form>
                        <form method="get" class="get-filter" id="filter-submit">
                            <h6>Status Filter</h6>
                            <select id="filter-status" name="status" class="form-control select2">
                                <option value="">select</option>
                                <option value="in process" {{ (request()->get('status') == 'in process') ? 'selected' : '' }}>in process</option>
                                <option value="shipped" {{ (request()->get('status') == 'shipped') ? 'selected' : '' }}>Shipped</option>
                                <option value="order placed" {{ (request()->get('status') == 'order placed') ? 'selected' : '' }}>Order Placed</option>
                                <option value="packed" {{ (request()->get('status') == 'packed') ? 'selected' : '' }}>Packed</option>
                                <option value="refunded" {{ (request()->get('status') == 'refunded') ? 'selected' : '' }}>Refunded</option>
                                <option value="cancelled" {{ (request()->get('status') == 'cancelled') ? 'selected' : '' }}>Cancelled</option>
                                <option value="delivered" {{ (request()->get('status') == 'delivered') ? 'selected' : '' }}>Delivered</option>
                                <option value="out of delivery" {{ (request()->get('status') == 'out of delivery') ? 'selected' : '' }}>Out of delivery</option>
                                <option value="return" {{ (request()->get('status') == 'return') ? 'selected' : '' }}>Return</option>
                                <option value="ready to ship" {{ (request()->get('status') == 'ready to ship') ? 'selected' : '' }}>Ready to ship</option>
                                <option value="payment pending" {{ (request()->get('status') == 'payment pending') ? 'selected' : '' }}>Payment Pending</option>
                                <option value="payment failed" {{ (request()->get('status') == 'payment failed') ? 'selected' : '' }}>Payment Failed</option>
                            </select>
                        </form>
                    </div>
                    <table id="" class="table table-striped table-bordered text-nowrap w-100">
                        <thead>
                            <tr>
                                <th class="wd-15p">ORDER number</th>
                                <th class="wd-15p">status</th>
                                <th class="wd-15p">shipping charges</th>
                                {{-- <th class="wd-15p">Admin Commission </th> --}}
                                <th class="wd-15p">Total Amount</th>
                                <th>action</th>
                            </tr>
                        </thead>
                        <tbody>

                        @if(count($order)>0)

                            @foreach($order as $key => $item)
                            <tr>
                                <td> <input type="checkbox" >
                                    #0{{ $item->id ?? '' }}<br>
                                    {{($item->user->name)??''}}
                                    {{!empty($item->user->name) ? $item->user->name : (isset($item->user->first_name)?$item->user->first_name:'')}} ({{ isset($item->user->email)?$item->user->email:'' }})
                                </td>
                                @if($item->status == 'order placed')
                                <td><span class=" tag tag-blue">{{ $item->status ?? '' }}</span></td>
                                @elseif($item->status == 'in process')
                                <td><span class=" tag tag-azure">{{ $item->status ?? '' }}</span></td>
                                @elseif($item->status == 'shipped')
                                <td><span class=" tag tag-indigo">{{ $item->status ?? '' }}</span></td>
                                @elseif($item->status == 'packed')
                                <td><span class=" tag tag-orange">{{ $item->status ?? '' }}</span></td>
                                @elseif($item->status == 'refunded')
                                <td><span class=" tag tag-gray">{{ $item->status ?? '' }}</span></td>
                                @elseif($item->status == 'cancelled')
                                <td><span class=" tag tag-red">{{ $item->status ?? '' }}</span></td>
                                @elseif($item->status == 'delivered')
                                <td><span class=" tag tag-green">{{ $item->status ?? '' }}</span></td>
                                @elseif($item->status == 'out of delivery')
                                <td><span class=" tag tag-lime">{{ $item->status ?? '' }}</span></td>
                                @elseif($item->status == 'return')
                                <td><span class=" tag tag-cyan">{{ $item->status ?? '' }}</span></td>
                                @elseif($item->status == 'out for reach')
                                <td><span class=" tag tag-gray-dark">{{ $item->status ?? '' }}</span></td>
                                @elseif($item->status == 'ready to ship')
                                <td><span class=" tag tag-teal">{{ $item->status ?? '' }}</span></td>
                                @elseif($item->status == 'payment pending')
                                <td><span class=" tag tag-teal">{{ $item->status }}</span></td>
                                @elseif($item->status == 'payment failed')
                                <td><span class=" tag tag-teal">{{ $item->status }}</span></td>
                                @elseif($item->status == 'request return order')
                                <td><span class=" tag tag-danger">{{ $item->status }}</span></td>
                                @endif
                                @if(isset($item) && $item !== null)
                                    @php
                                        $billingDetails = json_decode($item->billing, true);
                                        $shipping_price = isset($billingDetails['shipping_price']) ? $billingDetails['shipping_price'] : null;
                                        $discounted_price = isset($billingDetails['discounted_price']) ? $billingDetails['discounted_price'] : null;
                                    @endphp
                                @endif
                                <td> KWD {{$item['ship_pr'] ?? 0}} </td> 
                                <!-- <td>KWD {{ $shipping_price->shipping_price ?? '' }}</td> -->
                                {{-- <td>{{$order_commision}} %</td> --}}
                                <td>KWD {{ $discounted_price ?? 0}}</td>
                                {{-- <td>{{!empty($item->amount) ? ('$'.$item->amount) : '$0'}}</td> --}}
                                <td>
                                    <a class="btn btn-sm buttons" href="{{ route('dashboard.order.show', $item->id) }}"><i class="fa fa-eye"></i></a>
                                    <a class="btn btn-sm buttons" href="{{ route('dashboard.invoice', $item->id) }}"><i class="fa fa-file-text"></i></a>
                                    @can('order_delete')
                                    <form action="{{ route('dashboard.order.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Are you sure');" style="display: inline-block;">
                                        <input type="hidden" name="_method" value="DELETE">
                                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                        <button type="submit" class="btn btn-sm btn-danger" value="{{ trans('global.delete') }}"><i class="fa fa-trash"></i></button>
                                    </form>
                                    @endcan
                                </td>
                            </tr>
                            @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
                <div id="pagination">{{{ $order->links() }}}</div>
            </div>
            <!-- TABLE WRAPPER -->
        </div>
        <!-- SECTION WRAPPER -->
    </div>
</div>

@elseif(Auth::user()->roles->contains('title', 'User'))
<div class="row">
    <div class="col-md-12 col-lg-12">
        <div class="card">
            <div class="card-body">
            <div class="form-group mt-5 float-right">
                    <label for="checkAll" class="form-label">
                    Select all
                        <input type="checkbox" id="checkAll">
                    <button type="button" id="deleteSelected" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button></label>
                </div>
                <div class="table-responsive">
                    <div class="paging-section">
                        <form method="get">
                            <h6>show</h6>
                            <select id="pagination" name="paginate" class="form-control select2">
                                <option value="10" {{ isset($_GET['paginate']) && ($_GET['paginate'] == 10) ? 'selected':''}}>10</option>
                                <option value="20" {{ isset($_GET['paginate']) && ($_GET['paginate'] == 20) ? 'selected':''}}>20</option>
                                <option value="30" {{ isset($_GET['paginate']) && ($_GET['paginate'] == 30) ? 'selected':''}}>30</option>
                                <option value="40" {{ isset($_GET['paginate']) && ($_GET['paginate'] == 40) ? 'selected':''}}>40</option>
                            </select>
                            @if(isset($_GET['page']))<input type="hidden" name="page" value="{{$_GET['page']}}">@endif
                            <input type="submit" name="" style="display:none;">
                        </form>
                        <form method="get" class="get-filter" id="filter-submit">
                            <h6>Status Filter</h6>
                            <select id="filter-status" name="status" class="form-control select2">
                                <option value="">select</option>
                                <option value="in process" {{ (request()->get('status') == 'in process') ? 'selected' : '' }}>in process</option>
                                <option value="shipped" {{ (request()->get('status') == 'shipped') ? 'selected' : '' }}>Shipped</option>
                                <option value="order placed" {{ (request()->get('status') == 'order placed') ? 'selected' : '' }}>Order Placed</option>
                                <option value="packed" {{ (request()->get('status') == 'packed') ? 'selected' : '' }}>Packed</option>
                                <option value="refunded" {{ (request()->get('status') == 'refunded') ? 'selected' : '' }}>Refunded</option>
                                <option value="cancelled" {{ (request()->get('status') == 'cancelled') ? 'selected' : '' }}>Cancelled</option>
                                <option value="delivered" {{ (request()->get('status') == 'delivered') ? 'selected' : '' }}>Delivered</option>
                                <option value="out of delivery" {{ (request()->get('status') == 'out of delivery') ? 'selected' : '' }}>Out of delivery</option>
                                <option value="return" {{ (request()->get('status') == 'return') ? 'selected' : '' }}>Return</option>
                                <option value="ready to ship" {{ (request()->get('status') == 'ready to ship') ? 'selected' : '' }}>Ready to ship</option>
                                <option value="payment pending" {{ (request()->get('status') == 'payment pending') ? 'selected' : '' }}>Payment Pending</option>
                                <option value="payment failed" {{ (request()->get('status') == 'payment failed') ? 'selected' : '' }}>Payment Failed</option>
                            </select>
                        </form>
                    </div>
                    <table id="" class="table table-striped table-bordered text-nowrap w-100">
                        <thead>
                            <tr>
                                <th class="wd-15p">ORDER number</th>
                                <th class="wd-15p">status</th>
                                <th class="wd-15p">shipping charges</th>
                                {{-- <th class="wd-15p">Admin Commission </th> --}}
                                <th class="wd-15p">Total Amount</th>
                                <th>action</th>
                            </tr>
                        </thead>
                        <tbody>

                            @if(count($order)>0)
                            @foreach($order as $key => $item)
                            <tr>
                                <td> <input type="checkbox" >
                                    #0{{ $item->id ?? '' }}<br>
                                    {{($item->user->name)??''}}
                                    {{!empty($item->user->name) ? $item->user->name : (isset($item->user->first_name)?$item->user->first_name:'')}} ({{ isset($item->user->email)?$item->user->email:'' }})
                                </td>
                                @if($item->status == 'order placed')
                                <td><span class=" tag tag-blue">{{ $item->status ?? '' }}</span></td>
                                @elseif($item->status == 'in process')
                                <td><span class=" tag tag-azure">{{ $item->status ?? '' }}</span></td>
                                @elseif($item->status == 'shipped')
                                <td><span class=" tag tag-indigo">{{ $item->status ?? '' }}</span></td>
                                @elseif($item->status == 'packed')
                                <td><span class=" tag tag-orange">{{ $item->status ?? '' }}</span></td>
                                @elseif($item->status == 'refunded')
                                <td><span class=" tag tag-gray">{{ $item->status ?? '' }}</span></td>
                                @elseif($item->status == 'cancelled')
                                <td><span class=" tag tag-red">{{ $item->status ?? '' }}</span></td>
                                @elseif($item->status == 'delivered')
                                <td><span class=" tag tag-green">{{ $item->status ?? '' }}</span></td>
                                @elseif($item->status == 'out of delivery')
                                <td><span class=" tag tag-lime">{{ $item->status ?? '' }}</span></td>
                                @elseif($item->status == 'return')
                                <td><span class=" tag tag-cyan">{{ $item->status ?? '' }}</span></td>
                                @elseif($item->status == 'out for reach')
                                <td><span class=" tag tag-gray-dark">{{ $item->status ?? '' }}</span></td>
                                @elseif($item->status == 'ready to ship')
                                <td><span class=" tag tag-teal">{{ $item->status ?? '' }}</span></td>
                                @elseif($item->status == 'payment pending')
                                <td><span class=" tag tag-teal">{{ $item->status }}</span></td>
                                @elseif($item->status == 'payment failed')
                                <td><span class=" tag tag-teal">{{ $item->status }}</span></td>
                                @endif
                                @if(isset($item) && $item !== null)
                                    @php
                                        $billingDetails = json_decode($item->billing, true);
                                        $shipping_price = isset($billingDetails['shipping_price']) ? $billingDetails['shipping_price'] : null;
                                        $discounted_price = isset($billingDetails['discounted_price']) ? $billingDetails['discounted_price'] : null;
                                    @endphp
                                @endif
                                <td> KWD {{$item['ship_pr'] ?? 0}} </td> 
                                <!-- <td>KWD {{ $shipping_price->shipping_price ?? '' }}</td> -->
                                {{-- <td>{{$order_commision}} %</td> --}}
                                <td>KWD {{ $discounted_price ?? 0}}</td>
                                {{-- <td>{{!empty($item->amount) ? ('$'.$item->amount) : '$0'}}</td> --}}
                                <td>
                                    <a class="btn btn-sm btn-primary" href="{{ route('dashboard.order.show', $item->id) }}"><i class="fa fa-eye"></i></a>
                                    <a class="btn btn-sm btn-primary" href="{{ route('dashboard.invoice', $item->id) }}"><i class="fa fa-file-text"></i></a>
                                    @can('order_delete')
                                    <form action="{{ route('dashboard.order.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Are you sure');" style="display: inline-block;">
                                        <input type="hidden" name="_method" value="DELETE">
                                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                        <button type="submit" class="btn btn-sm btn-danger" value="{{ trans('global.delete') }}"><i class="fa fa-trash"></i></button>
                                    </form>
                                    @endcan
                                </td>
                            </tr>
                            @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
                <div id="pagination">{{{ $order->links() }}}</div>
            </div>
            <!-- TABLE WRAPPER -->
        </div>
        <!-- SECTION WRAPPER -->
    </div>
</div>




@endif
<!-- ROW-1 CLOSED -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="" method="post" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <label class="form-label">Import Orders</label>
                    <input type="file" class="form-control" name="importfile" value="" required>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Import</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@section('js')
<script src="{{ URL::asset('assets/plugins/datatable/jquery.dataTables.min.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/datatable/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/datatable/datatable.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/datatable/dataTables.responsive.min.js') }}"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $('#pagination').on('change', function() {
            var $form = $(this).closest('form');
            //$form.submit();
            $form.find('input[type=submit]').click();

        });

        $('#filter-status').on('change', function() {
            $('#filter-submit').submit();
        });
        $(".price").change(function() {
            $('#price-select').submit();
        });
        $("#date-select").change(function() {
            var startDate = document.getElementById("date-select").value;
            var endDate = new Date();

            if ((Date.parse(endDate) < Date.parse(startDate))) {
                alert('You can not select date after Today');
                document.getElementById("date-select").value = "";
                return false;
            }
            $('#datee').submit();
        });
    });

  
</script>

<script>
    $(document).ready(function() {
    $('#checkAll').click(function() {
        $('input[type="checkbox"]').prop('checked', this.checked);
    });

    $('#deleteSelected').click(function() {
        var selectedIds = [];
        $('input[type="checkbox"]:checked').each(function() {
            var tdContent = $(this).closest('td').text().trim();
            
            var idMatch = tdContent.match(/#(\d+)/);
            if (idMatch) {
                selectedIds.push(idMatch[1]); 
            }
        });

        if (selectedIds.length > 0) {
            if (confirm('Are you sure you want to delete the selected products?')) {
                $.ajax({
                    url: '{{ route('dashboard.order-massdelete') }}',
                    method: 'POST',
                    data: {
                        ids: selectedIds,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        location.reload();
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            }
        } else {
            alert('Please select at least one product to delete.');
        }
    });
});

</script>
@endsection