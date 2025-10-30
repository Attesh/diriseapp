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

{{-- <link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.6/cropper.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"> --}}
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
<form action="{{ route('dashboard.vendorsettings.store') }}" method="post" enctype="multipart/form-data">
    <input type="hidden" value="3" name="form_no">
    <input type="hidden" value="{{$vender_id}}" name="vendor_id">
    @csrf
    <div class="row">
        <div class="col-md-12">
            <h3 class="mt-5">Social Links</h3>
            <hr>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <div class="left-inner-addon input-container">
                            <i class="fa fa-instagram"></i>
                            <input type="text" class="form-control" placeholder="instagram" name="instagram"
                                value="{{($data['instagram'])??''}}" />
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <div class="left-inner-addon input-container">
                            <i class="fa fa-youtube-play"></i>
                            <input type="text" class="form-control" placeholder="youtube" name="youtube"
                                value="{{($data['youtube'])??''}}" />
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <div class="left-inner-addon input-container">
                            <i class="fa fa-x-twitter"></i>
                            <input type="text" class="form-control" placeholder="twitter" name="twitter"
                                value="{{($data['twitter'])??''}}" />
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <div class="left-inner-addon input-container">
                            <i class="fa fa-linkedin-square"></i>
                            <input type="text" class="form-control" placeholder="linkedin" name="linkedin"
                                value="{{($data['linkedin'])??''}}" />
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <div class="left-inner-addon input-container">
                            {{-- <i class="fa fa-facebook" aria-hidden="true"></i> --}}
                            <i class="fa fa-facebook-official" aria-hidden="true"></i>
                            <input type="text" class="form-control" placeholder="facebook" name="facebook"
                                value="{{($data['facebook'])??''}}" />
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <div class="left-inner-addon input-container">
                            <i class="fa fa-pinterest-square"></i>
                            <input type="text" class="form-control" placeholder="pinterest" name="pinterest"
                                value="{{($data['pinterest'])??''}}" />
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <div class="left-inner-addon input-container">
                            <i class="fa fa-snapchat"></i>
                            <input type="text" class="form-control" placeholder="snapchat" name="snapchat"
                                value="{{($data['snapchat'])??''}}" />
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <div class="left-inner-addon input-container">
                            <i class="fab fa-tiktok"></i>
                            <input type="text" class="form-control" placeholder="tiktok" name="tiktok"
                                value="{{($data['tiktok'])??''}}" />
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <div class="left-inner-addon input-container">
                            <i class="fa-brands fa-threads"></i>
                            <input type="text" class="form-control" placeholder="threads" name="threads"
                                value="{{($data['threads'])??''}}" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="form-actions" id="add_space">
        <button class="btn btn-success-light mt-3">Save & update</button>
    </div>
</form>
</div>
</div>
@endsection