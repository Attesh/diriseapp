@extends('layouts.vertical-menu.master')
@section('css')
<style>
.input-container {
    padding-bottom: 1em;
}

.left-inner-addon {
    position: relative;
}

.left-inner-addon input {
    padding-left: 35px !important;
}

.left-inner-addon i {
    position: absolute;
    padding: 12px 12px;
    pointer-events: none;
}

strong.select2-results__group {
    font-size: 33px;
}

input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

.modal-dialog {
    max-width: 100%;
    margin: 1rem;
}

.img-container {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 100%;
    height: 500px;
    background-color: #f7f7f7;
    overflow: hidden;
}

.modal-dialog {
    max-width: 100%;
    margin: 1rem;
}

.img-containers {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 100%;
    height: 500px;
    background-color: #f7f7f7;
    overflow: hidden;
}
</style>
{{-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"> --}}

<link rel="stylesheet" type="text/css"
    href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css">
<link href="{{ URL::asset('assets/plugins/ion.rangeSlider/css/ion.rangeSlider.css')}}" rel="stylesheet">
<link href="{{ URL::asset('assets/plugins/ion.rangeSlider/css/ion.rangeSlider.skinSimple.css')}}" rel="stylesheet">
<link href="{{ URL::asset('assets/plugins/bootstrap-daterangepicker/daterangepicker.css')}}" rel="stylesheet" />
<link href="{{ URL::asset('assets/plugins/date-picker/spectrum.css')}}" rel="stylesheet" />
<link href="{{ URL::asset('assets/plugins/fileuploads/css/fileupload.css')}}" rel="stylesheet" />
<link href="{{ URL::asset('assets/plugins/multipleselect/multiple-select.css')}}" rel="stylesheet" />
<link href="{{ URL::asset('assets/plugins/select2/select2.min.css')}}" rel="stylesheet" />
<link href="{{ URL::asset('assets/plugins/time-picker/jquery.timepicker.css')}}" rel="stylesheet" />
<link href="{{ URL::asset('assets/plugins/summernote/summernote-bs4.css')}}" rel="stylesheet">
<link href="{{ URL::asset('assets/plugins/wysiwyag/richtext.css')}}" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha384-GLhlTQ8i04FZRIq3z9tDBL6L2L5Uq7Jwsdaxt02n2bp5FaS98PZQfa/in4N7Jg6e" crossorigin="anonymous">



@endsection
@section('page-header')
<!-- PAGE-HEADER -->
<div>
    <h1 class="page-title">{{$title}}</h1>
</div>
<!-- PAGE-HEADER END -->
@endsection
@section('content')
<div class="card">
    <div class="card-body" id="add_space">
        <form action="{{ route('dashboard.vendorsettings.store') }}" method="post" enctype="multipart/form-data" style="margin-top:20px">
            <input type="hidden" value="5" name="form_no">
            <input type="hidden" value="{{$vender_id}}" name="vendor_id">

            @csrf
            <input type="hidden" name="isTimeUpdate" value="yes">
            <div class="col-md-12">
                <h3 class="mt-5">Store Timing</h3>
                <hr>
            </div>
            <div class ="row">
                <div class="form-group col-md-3">
                    <label class="form-check-label text-muted">Store Timing</label>
                </div>
                <div class="form-group col-md-2 text-muted">Open Time</div>
                <div class="form-group col-md-2 text-muted">Closing Time</div>
                <div class="form-group col-md-2 text-muted">Start Break Time</div>
                <div class="form-group col-md-2 text-muted">End Break Time</div>
            </div> 
            <div class="form-group">
                @if(isset($data) && (count($user->vendor_availability)>0))
                @foreach($user->vendor_availability as $value)
                <input type="hidden" name="vendor_available_id[]" value="{{ $value->id }}">

                <div class="row">
                    <div class="form-group col-md-3">
                        <div class="form-check">
                            <label class="form-check-label text-muted">
                                <input class="form-check-input " type="checkbox" name="weekday[{{$value->week_day}}]"
                                    {{ $value->status == 1 ? 'checked' : '' }} value="1"> {{ $week_arr[$value->week_day] }}
                            </label>
                        </div>
                    </div>

                    <div class="form-group col-md-2">
                        <input type="time" name="start_time[{{$value->week_day}}]" class="form-control"
                            value="{{ $value->start_time }}">
                    </div>

                    <div class="form-group col-md-2">
                        <input type="time" name="end_time[{{$value->week_day}}]" class="form-control"
                            value="{{ $value->end_time }}">
                    </div>

                    <div class="form-group col-md-2">
                        <input type="time" name="start_break_time[{{$value->week_day}}]" class="form-control" value="{{$value->start_break_time}}">
                    </div>

                    <div class="form-group col-md-2">
                        <input type="time" name="end_break_time[{{$value->week_day}}]" class="form-control" value="{{$value->end_break_time}}">
                    </div>  
                </div>
                @endforeach
            @else
                @for($i=1; $i<=7; $i++) <div class="row">
                    <div class="form-group col-md-3">
                        <div class="form-check">
                            <label class="form-check-label text-muted">
                                <input class="form-check-input " type="checkbox" name="weekday[{{$i}}]"
                                    {{ old('weekday[$i]') ? 'checked' : '' }} value="1"> {{ $week_arr[$i] }}
                            </label>
                        </div>
                    </div>

                    <div class="form-group col-md-2">
                        <input type="time" name="start_time[{{$i}}]" class="form-control" value="09:00">
                    </div>
                    <div class="form-group col-md-2">
                        <input type="time" name="end_time[{{$i}}]" class="form-control" value="17:00">
                    </div>
                    <div class="form-group col-md-2">
                        <input type="time" name="start_break_time[{{$i}}]" class="form-control" value="09:00">
                    </div>
                    <div class="form-group col-md-2">
                        <input type="time" name="end_break_time[{{$i}}]" class="form-control" value="05:00">
                </div>
            </div>
                @endfor
            @endif
            <div class="form-actions" id="add_space">
                <button class="btn btn-success-light mt-3">Save & update</button>
            </div>
        </div>
    </div>
        </form>
</div>
</div>
@endsection