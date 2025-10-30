@extends('layouts.vertical-menu.master')

@section('css')

<link href="{{ URL::asset('assets/plugins/ion.rangeSlider/css/ion.rangeSlider.css')}}" rel="stylesheet">
<link href="{{ URL::asset('assets/plugins/ion.rangeSlider/css/ion.rangeSlider.skinSimple.css')}}" rel="stylesheet">
<link href="{{ URL::asset('assets/plugins/bootstrap-daterangepicker/daterangepicker.css')}}" rel="stylesheet" />
<link href="{{ URL::asset('assets/plugins/date-picker/spectrum.css')}}" rel="stylesheet" />
<link href="{{ URL::asset('assets/plugins/summernote/summernote-bs4.css')}}" rel="stylesheet">
<link href="{{ URL::asset('assets/plugins/fileuploads/css/fileupload.css')}}" rel="stylesheet" />
<link href="{{ URL::asset('assets/plugins/multipleselect/multiple-select.css')}}" rel="stylesheet" />
<link href="{{ URL::asset('assets/plugins/select2/select2.min.css')}}" rel="stylesheet" />
<link href="{{ URL::asset('assets/plugins/time-picker/jquery.timepicker.css')}}" rel="stylesheet" />
<link href="{{ URL::asset('assets/css/custom.css') }}" rel="stylesheet" />

@endsection

@section('page-header')

    <!-- PAGE-HEADER -->
        <div>
            {{-- <h1 class="page-title">{{$title}}</h1> --}}
            <h1 class="page-title"></h1>
            <ol class="breadcrumb">
                {{-- <li class="breadcrumb-item"><a href="{{ route('dashboard.product.index') }}">Role</a></li>
                @if(isset($role->id))
                    <li class="breadcrumb-item active" aria-current="page">Edit</li>
                @else
                    <li class="breadcrumb-item active" aria-current="page">Add</li>
                @endif --}}
                <li class="breadcrumb-item"><a href="">Return-Policy</a></li>
            </ol>
        </div>
    <!-- PAGE-HEADER END -->

@endsection

@section('content')

    <!-- ROW-1 OPEN-->
    <div class="card">
        <form  method="post" action=" {{route('dashboard.return-policy.store')}}" class="form-valid" enctype="multipart/form-data">
            @csrf

            <div class="card-body">
                <div class="row">
                    <input type="hidden" name="id" value="">
                    <input type="hidden" name="id" value="{{ old('id', isset($user) ? $user->id : '') }}">

                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Days</label>
                            <input type="text" class="form-control" name="days" placeholder="Days" value="{{ old('days', isset($user) ? $user->days : '') }}" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Title</label>
                            <input type="text" class="form-control" name="title" placeholder="Title" value="{{ old('title', isset($user) ? $user->title : '') }}" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Return Shipping Fees</label><br>
                            <input type="radio" id="buyer_pays" name="return_shipping_fees" value="buyer_pays" {{ isset($user) && $user->return_shipping_fees === 'buyer_pays' ? 'checked' : '' }}>
                            <label for="buyer_pays">Buyer Pays</label><br>
                            <input type="radio" id="seller_pays" name="return_shipping_fees" value="seller_pays" {{ isset($user) && $user->return_shipping_fees === 'seller_pays' ? 'checked' : '' }}>
                            <label for="seller_pays">Seller Pays</label><br>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Policy Description</label>
                            <input type="text" class="form-control" name="policy_discreption" placeholder="Policy Description" value="{{ old('policy_discreption', isset($user) ? $user->policy_discreption : '') }}" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        @if(Auth::user()->roles->first()->title == 'Admin')
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Make it Default </label>
                                    <input type="checkbox" id="is_default" name="is_default" value="1" {{ old('is_default', isset($user) ? $user->is_default : '') == '1' ? 'checked' : '' }}>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
                    
                @if(isset($user->id))
                    <button class="btn btn-success-light mt-3 " type="submit">Update</button>
                @else
                    <button class="btn btn-success-light mt-3 " type="submit">Save</button>
                @endif 
            </div>
        </form>
    </div>                  

@endsection

@section('js')

<script src="{{ URL::asset('assets/plugins/bootstrap-daterangepicker/moment.min.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/bootstrap-daterangepicker/daterangepicker.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/date-picker/spectrum.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/date-picker/jquery-ui.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/fileuploads/js/fileupload.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/fileuploads/js/file-upload.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/input-mask/jquery.maskedinput.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/multipleselect/multiple-select.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/multipleselect/multi-select.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/select2/select2.full.min.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/time-picker/jquery.timepicker.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/time-picker/toggles.min.js') }}"></script>
<script src="{{ URL::asset('assets/js/form-elements.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/summernote/summernote-bs4.js') }}"></script>
<script src="{{ URL::asset('assets/js/summernote.js') }}"></script>
<script src="{{ URL::asset('assets/js/jquery.validate.min.js') }}"></script>

<script>

    $(document).ready(function() {
        $('.form-valid').validate();
          $('#dataTable').DataTable();

    });

</script>

@endsection

