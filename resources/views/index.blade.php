@extends('layouts.vertical-menu.master')
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
@section('css')
    <style>
        .bg-secondary {
            background-color: #d43f8d !important;
        }

        .w-30,
        .w-20 {
            width: 25% !important;
        }
    </style>
@endsection
@section('page-header')
    <!-- PAGE-HEADER -->
    <div>
        <h1 class="page-title">Dashboard</h1>
        {{-- <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                                </ol> --}}
    </div>
    <!-- PAGE-HEADER END -->
@endsection
@section('content')

<div class="row">
    {{-- @if(Auth::user()->roles->first()->title == 'Vendor')  --}}
    @if(Auth::user()->roles->contains('title', 'Vendor'))
        <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Plan </h3>
                </div>
                <div class="card-body">
                    <small class="text-muted">Active Plan</small>
                    
                    <h3 class="number-font">{{ ucfirst(trans($plan->venderPlan->business_type ?? 'No Plan is Activated') ) }}</h3>
                    

                    @if($plan->venderPlan)
                        @if($plan->venderPlan->business_type == 'advertisement')
                            <h3 class="number-font">Showcasing Cloud Space</h3>
                        @elseif($plan->venderPlan->business_type == 'personal')
                            <h3 class="number-font">Cloud Office Space</h3>
                        @elseif($plan->venderPlan->business_type == 'company')
                            <h3 class="number-font">Enterprise Cloud Space</h3>
                        @else
                            <h3 class="number-font">No Plan is Activated</h3>
                        @endif
                    @else
                        <h3 class="number-font">No Plan is Activated</h3>
                    @endif


                    <small class="text-muted">Plan Start Date</small>
                    <h4 class="number-font">{{ !empty($plan->plan_start_date) ?\Carbon\Carbon::parse($plan->plan_start_date)->format('d M, Y \a\t h:i A') ?? ''  : '- - -'}}</h4>
                    <small class="text-muted">Plan Expiry Date</small>
                    <h4 class="number-font">{{  !empty($plan->plan_expire_date) ?\Carbon\Carbon::parse($plan->plan_expire_date)->format('d M, Y \a\t h:i A') ?? ''  : '- - -'}}</h4>

                    @if(Auth::user()->vendor_publish_status == 'pending')
                        <div class="card-body">
                            <h5 class="number-font" style="color:red;">Pre-approved: You must upload the required documents to get approved and receive your payments. </h5>
                            <a href="{{url('https://dirise.eoxyslive.com/dashboard/vendorsetting')}}"> Link to upload documents </a>
                            {{-- <a href="{{url('https://admin.diriseApp.com/dashboard/vendorsetting')}}"> Link to upload documents </a> --}}
                        </div>
                    @endif

                    @if($plan->subscription_status == 'pending' && $plan->active_plan_id == NULL)
                        <a href="{{url('dashboard/renew-plans-list')}}"><button class="btn btn-outline-warning" style="float:right; margin-top: -100px; margin-right: 120px; margin-top: -150px">Renew Plan</button></a>
                    @else

                        <a href="{{url('dashboard/plans-list')}}"><button class="btn btn-outline-success {{ isset($plan->venderPlan->business_type) && $plan->venderPlan->business_type  == 'company' ? 'hide' : 'show' }}" style="float:right; margin-top: -179px" >Upgrade Plan</button></a>
                        {{-- <a href="{{url('dashboard/plans-list')}}"><button class="btn btn-outline-success {{ isset($plan->venderPlan->business_type) && $plan->venderPlan->business_type  == 'company' ? 'hide' : 'show' }}" style="float:right; margin-top: -150px" >Upgrade Plan</button></a> --}}

                        <a href="{{url('dashboard/renew-plans-list')}}"><button class="btn btn-outline-warning {{ Carbon\Carbon::now()->lt($plan->plan_expire_date) || $plan->active_plan_id == NULL ? 'hide' : 'show' }}" style="float:right; margin-top: -139px">Renew Plan</button></a>
                        {{-- <a href="{{url('dashboard/renew-plans-list')}}"><button class="btn btn-outline-warning {{ Carbon\Carbon::now()->lt($plan->plan_expire_date) || $plan->active_plan_id == NULL ? 'hide' : 'show' }}" style="float:right; margin-top: -100px; margin-right: 120px; margin-top: -150px">Renew Plan</button></a> --}}
                    @endif

                    @if(isset($user) && $user->RecurringId != NULL)
                    <form method="POST" action="{{ route('cancel-recurring-payment',['id' => Auth::user()->id]) }}">
                        @csrf
                        <div class="div">
                           <button type="submit" style="float:right;">Cancel Recurring Payment</button>
                        </div>
                    </form>
                    @endif

                    @if(isset($user) && $user->cancel_recurring == 1)
                    <form method="POST" action="{{ route('resume-recurring-payment') }}">
                        @csrf
                        <div class="div">
                           <button type="submit" style="float:right; margin-right: 20;">Resume Recurring Payment</button>
                        </div>
                    </form>
                    @endif
                </div>
            </div>

        </div><!-- COL END -->
    @endif
</div>

{{-- <div class="row">
    @if(Auth::user()->roles->first()->title == 'Vendor') 
        <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Status</h3>
                </div>
                <div class="card-body">
                    <h5 class="text-muted">Vendor Publish Status</h5>
                    <h2 class="number-font">{{ ucfirst(trans(Auth::user()->vendor_publish_status ?? '')) }}</h2>
                </div>
            </div>

        </div><!-- COL END -->
    @endif
</div> --}}

    <!-- ROW-1 -->
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xl-6">
            <div class="row">
                <div class="col-lg-6 col-md-12 col-sm-12 col-xl-6">
                    <div class="card">
                        <div class="card-body text-center statistics-info">
                            <div class="counter-icon bg-primary mb-0 box-primary-shadow">
                                <i class="fe fe-trending-up text-white"></i>
                            </div>
                            <h6 class="mt-4 mb-1">Gross Sales</h6>
                            <h2 class="mb-2 number-font">
                            KWD</br>
                                @if(strlen($total_sales)>=6)
                                <!-- ${{substr($total_sales, 0,  6).'' ??''}} -->
                                 {{number_format($total_sales,3)}}
                                @else
                                {{ isset($total_sales) ? number_format($total_sales,3) : '0' }}
                                @endif
                            </h2>
                            <p class="text-muted"></p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 col-md-12 col-sm-12 col-xl-6">
                    <div class="card">
                        <div class="card-body text-center statistics-info">
                            <div class="counter-icon bg-success mb-0 box-success-shadow">
                                <i class="fe fe-dollar-sign text-white"></i>
                            </div>
                            <h6 class="mt-4 mb-1">Earnings</h6>
                            <h2 class="mb-2  number-font">
                            KWD</br>
                                @if(strlen($total_profit)>=6)
                                <!-- KWD {{substr($total_profit, 0,  6).'' ??''}} -->
                               {{number_format($total_profit,3)}}

                                @else
                                {{ isset($total_profit) ? number_format($total_profit,3) : '0' }}
                                @endif
                    
                            </h2>
                            <p class="text-muted"></p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 col-md-12 col-sm-12 col-xl-6">
                    <div class="card">
                        <div class="card-body text-center statistics-info">
                            <div class="counter-icon bg-info mb-0 box-info-shadow">
                                <i class="fe fe-briefcase text-white"></i>
                            </div>
                            <h6 class="mt-4 mb-1">Sold Items</h6>
                            <h2 class="mb-2  number-font">{{ isset($total_product) ? $total_product : '0' }}</h2>
                            <p class="text-muted"></p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 col-md-12 col-sm-12 col-xl-6">
                    <div class="card">
                        <div class="card-body text-center statistics-info">
                            <div class="counter-icon bg-secondary mb-0 box-secondary-shadow">
                                <i class="fe fe-users text-white"></i>
                            </div>
                            <h6 class="mt-4 mb-1">Order Received</h6>
                            <h2 class="mb-2 number-font">{{ $total_orders ?? '0' }}</h2>
                            <p class="text-muted"></p>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
        <div class="col-sm-12 col-md-12 col-lg-12 col-xl-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Earnings</h3>
                   
                        <!-- <div class="dropdown float-end">
                            <svg xmlns="http://www.w3.org/2000/svg" class="float-end" width="16" height="16" fill="currentColor" class="bi bi-three-dots-vertical" viewBox="0 0 16 16 " id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" >
                                <path d="M9.5 13a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0z"/>
                            </svg>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                            <a class="dropdown-item" href="#">Action</a>
                            <a class="dropdown-item" href="#">Another action</a>
                            <a class="dropdown-item" href="#">Something else here</a>
                            </div>
                        </div> -->
                </div>
               
                <div class="card-body">
                    <div id="echart1" class="chart-donut chart-dropshadow"></div>
                    <div class="mt-4">
                        <span class="ml-5"><span class="dot-label bg-info mr-2"></span>Sales</span>
                        <span class="ml-5"><span class="dot-label bg-success mr-2"></span>Profit</span>
                    </div>
                </div>
                
            </div>
        </div><!-- COL END -->
    </div>
    <!-- ROW-1 END -->

    <!-- ROW-3 -->
    <div class="row">

        <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Order Status </h3>
                </div>
                <div class="card-body">
                    <small class="text-muted">Total Orders</small>
                    <h2 class="number-font">{{ isset($total_orders) ? $total_orders : '0' }}</h2>
                    <div class="progress grouped h-3">
                        <div class="progress-bar w-25 bg-primary " role="progressbar"></div>
                        <div class="progress-bar w-20 bg-warning" role="progressbar"></div>
                        <div class="progress-bar w-20 bg-danger" role="progressbar"></div>
                        <div class="progress-bar w-30 bg-info" role="progressbar"></div>
                    </div>
                    <div class="row mt-3 pt-3">
                        <div class="col border-right">
                            <p class=" number-font1 mb-0"><span class="dot-label bg-primary"></span>Placed Orders</p>
                            <h5 class="mt-2 font-weight-semibold mb-0">
                                {{ isset($total_placed_orders) ? $total_placed_orders : '0' }}</h5>
                        </div>
                        <div class="col">
                            <p class="number-font1 mb-0"><span class="dot-label bg-warning"></span>Cancelled Orders</p>
                            <h5 class="mt-2 font-weight-semibold mb-0">
                                {{ isset($total_cancelled_orders) ? $total_cancelled_orders : '0' }}</h5>
                        </div>
                        <div class="col">
                            <p class="number-font1 mb-0"><span class="dot-label bg-danger"></span>Return Orders</p>
                            <h5 class="mt-2 font-weight-semibold mb-0">
                                {{ isset($total_return_orders) ? $total_return_orders : '0' }}</h5>
                        </div>
                        <div class="col  border-right">
                            <p class=" number-font mb-0"><span class="dot-label bg-info"></span>Delivered Orders</p>
                            <h5 class="mt-2 font-weight-semibold mb-0">
                                {{ isset($total_delivered_orders) ? $total_delivered_orders : '0' }}</h5>
                        </div>
                    </div>
                </div>
            </div>

        </div><!-- COL END -->
    </div>
    <!-- ROW-3 END -->




    </div>
    </div>
    <!-- CONTAINER END -->
    </div>
@endsection
@section('js')
    <!-- <script src="{{ URL::asset('assets/plugins/chart/Chart.bundle.js') }}"></script>
                                                    <script src="{{ URL::asset('assets/plugins/chart/utils.js') }}"></script> -->
    <script src="{{ URL::asset('assets/plugins/echarts/echarts.js') }}"></script>
    <!-- <script src="{{ URL::asset('assets/plugins/apexcharts/apexcharts.js') }}"></script>
                                                    <script src="{{ URL::asset('assets/plugins/peitychart/jquery.peity.min.js') }}"></script>
                                                    <script src="{{ URL::asset('assets/plugins/peitychart/peitychart.init.js') }}"></script>
                                                    <script src="{{ URL::asset('assets/js/index1.js') }}"></script> -->
    <script type="text/javascript">
        $((function(e) {
            var t = document.getElementById("echart1"),
                a = {
                    grid: {
                        top: "6",
                        right: "0",
                        bottom: "17",
                        left: "50"
                    },
                    xAxis: {
                        data: [<?php if (isset($days)) {
                            echo '"' . implode('","', $days) . '"';
                        } ?>],
                        axisLine: {
                            lineStyle: {
                                color: "rgba(119, 119, 142, 0.2)"
                            }
                        },
                        axisLabel: {
                            fontSize: 10,
                            color: "#77778e"
                        }
                    },
                    tooltip: {
                        show: !0,
                        showContent: !0,
                        alwaysShowContent: !0,
                        triggerOn: "mousemove",
                        trigger: "axis",
                        axisPointer: {
                            label: {
                                show: !1
                            }
                        }
                    },
                    yAxis: {
                        splitLine: {
                            lineStyle: {
                                color: "rgba(119, 119, 142, 0.2)"
                            }
                        },
                        axisLine: {
                            lineStyle: {
                                color: "rgba(119, 119, 142, 0.2)"
                            }
                        },
                        axisLabel: {
                            fontSize: 10,
                            color: "#77778e"
                        }
                    },
                    series: [{
                            name: "sales",
                            type: "bar",
                            data: [<?php if (isset($dataArray)) {
                                echo implode(',', $dataArray);
                            } ?>]
                        },
                        {
                            name: "Profit",
                            type: "bar",
                            data: [<?php if (isset($dataArray1)) {
                                echo implode(',', $dataArray1);
                            } ?>]
                        }
                    ],
                    color: ["#0774f8", "#09ad95"]
                };
            echarts.init(t).setOption(a), $(".sparkline_bar1").sparkline([2, 4, 3, 4, 5, 4, 5, 0], {
                type: "bar",
                height: 78,
                width: 250,
                barWidth: 4,
                barSpacing: 7,
                colorMap: {
                    9: "#a1a1a1"
                },
                barColor: "#d43f8d"
            });

        }));
    </script>
@endsection
