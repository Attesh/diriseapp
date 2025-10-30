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
                <li class="breadcrumb-item"><a href="">PickUp-Policy</a></li>
            </ol>
        </div>
    <!-- PAGE-HEADER END -->
@endsection

@section('content')

<!-- ROW-1 OPEN-->

    <div class="card">
        <form  method="post" action=" {{route('dashboard.pickup-policy.store')}}" enctype="multipart/form-data">
            @csrf

            <div class="card-body">
                <div class="row">

                    <input type="hidden" name="id" value="">
                    <input type="hidden" name="id" value="{{ old('id', isset($user) ? $user->id : '') }}">

                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Policy Name</label>
                            <input type="text" class="form-control" name="title" placeholder="Policy Name" value="{{ old('title', isset($user) ? $user->title : '') }}" required>
                        </div>
                    </div>
                </div>
                {{-- <label class="form-label">Policy Description</label>

                <div id="summernote" required></div> --}}
                <div class="form-group">
                    <label><strong>Description :</strong></label>
                    <textarea id="summernote" name="description"></textarea>
                </div>


                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">PickUp Option </label>
                            <select name="pick_option" class="form-control select2 pro_type" required>
                                <option value="">Select PickUp Option</option>
                                <option value="dropoff_package"
                                {{ isset($user) && $user->pick_option == 'dropoff_package' ? 'selected' : '' }}>
                                I want to drop off my package at my local shipping carrier</option>
                                

                                <option value="picked_from_my_location" {{isset($user)&& $user->pick_option =='picked_from_my_location' ? 'selected' : ''}}>I want the package to be picked up from my location</option>

                                <option value="split_charges" {{isset($user) && $user->pick_option == 'split_charges' ? 'selected' : ''}}>Always schedule a pick up for me but split the charge between me and my customer</option> 
                            </select>
                            
                        </div>
                    </div>

                    <div class="col-md-6">
                    <label class="form-label">I will pay up to</label>
                        <div class="form-group">
                        <input type="number" class="form-control" name="vendor_will_pay" placeholder="Amount per package" value="{{ old('title', isset($user) ? $user->vendor_will_pay : '') }}" min=0 required>
                        </div>
                    </div>
                </div>
                <hr>
                <label class="form-label">Handling Time</label>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Time </label>
                            <input type="text" class="form-control" name="handling_days" placeholder="Handling Time" value="{{ old('title', isset($user) ? $user->handling_days : '') }}" required>
                        </div>
                    </div>

                    @if(Auth::user()->roles->first()->title == 'Admin')
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Make it Default </label>
                            <input type="checkbox" id="is_default" name="is_default" value="1" {{ old('is_default', isset($user) ? $user->is_default : '') == '1' ? 'checked' : '' }}>
                        </div>
                    </div>
                    @endif
                </div>
                
                @if(isset($user->id))
                    <button class="btn buttons mt-3 " type="submit">Update</button>
                @else
                    <button class="btn buttons mt-3 " type="submit">Save</button>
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

<script>

    $(document).ready(function() {

          $('#dataTable').DataTable();

    });

    $(document).ready(function () {
        $('.summernote').summernote();
    });

</script>

@endsection

