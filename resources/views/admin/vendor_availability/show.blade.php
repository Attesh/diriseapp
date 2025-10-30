@extends('layouts.master') 
@section('content')

<div class="content-wrapper">
    <!-- Content -->

    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="mb-2">                            
                                <div class="row mt-4">
                                    <div class="col-md-12">
                                        <div class="p-3 listViewclr">  
                                            <h6 class="fw-bolder">Store Timing</h6>
                                            @if(isset($data) && count($data->vendor_availability)>0)
                                                <table class="table">
                                                    <thead>
                                                        <tr>
                                                            <th>Day</th>
                                                            <th>Open Time</th>
                                                            <th>Close Time</th>
                                                            <th>Status</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    @foreach($data->vendor_availability as $value)
                                                        <tr>
                                                            <td>{{$week_arr[$value->week_day]}}</td>
                                                            <td>{{date("h:i A", strtotime($value->start_time))}}</td>
                                                            <td>{{date("h:i A", strtotime($value->end_time))}}</td>
                                                            <td><p class="mb-0 {{$value->status == 1 ? 'text-success' : 'text-danger'}}">{{$value->status == 1 ? 'Open' : 'Close'}}</p></td>
                                                        </tr>
                                                    @endforeach
                                                    </tbody>
                                                </table>
                                            @else
                                                <p class="mb-0">No Data Found</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            <a class="btn btn-danger btn_back" href="{{ url()->previous() }}">
                                {{ 'Back to list' }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
