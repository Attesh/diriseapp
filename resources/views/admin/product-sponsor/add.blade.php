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
            <div class="ptitle">
                <h1 class="page-title" style="color:black;">Product-Sponsor</h1>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="">Product-Sponsor</a></li>
                    @if(isset($user->id))
                    <li class="breadcrumb-item active" aria-current="page">Edit</li>
                    @else
                        <li class="breadcrumb-item active" aria-current="page">Add</li>
                    @endif
                    
                </ol>
            </div>
                                    
    <!-- PAGE-HEADER END -->

@endsection

@section('content')

    <!-- ROW-1 OPEN-->
    <div class="card">
        <form  method="post" action=" {{route('dashboard.product-sponsor.store')}}" enctype="multipart/form-data" class="form-valid">
            @csrf
            <div class="card-body">
                <div class="row">
                    <input type="hidden" name="id" value="">
                    <input type="hidden" name="id" value="{{ old('id', isset($user) ? $user->id : '') }}">


                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Name</label>
                            <input type="text" class="form-control @error('sponsor_name')
                              is-invalid
                             @enderror" name="sponsor_name" placeholder="Name" value="{{ old('sponsor_name', isset($user) ? $user->sponsor_name : '') }}" required>
                        </div>
                        <span class="text-danger">
                        @error('sponsor_name')
                            {{ $message }}
                        @enderror
                        </span>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Sponsor Type</label>
                            <input type="text" class="form-control @error('sponsor_type')
                             is-invalid
                             @enderror" name="sponsor_type" placeholder="Sponsor Type" value="{{ old('sponsor_type', isset($user) ? $user->sponsor_type : '') }}" required>
                        </div>
                        <span class="text-danger">
                        @error('sponsor_type')
                            {{ $message }}
                        @enderror
                        </span>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">Sponsor Logo</label>
                        <div class="form-group">
                        <input type="file" class="form-control @error('sponsor_logo')
                             is-invalid
                             @enderror" name="sponsor_logo" placeholder="Sponsor Logo" value="{{ old('sponsor_logo', isset($user) ? $user->sponsor_logo : '') }}">
                        </div>
                        <span class="text-danger">
                        @error('sponsor_logo')
                            {{ $message }}
                        @enderror
                        </span>
                    </div>
                    @if(isset($user->id))
                    <div class="col-md-6">
                        <div class="form-group">
                            <img src="{{asset($user->sponsor_logo)}}" alt="" height="100px" width="100px">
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
<script src="{{ URL::asset('assets/js/jquery.validate.min.js') }}"></script>

<script>

    $(document).ready(function() {
        $('.form-valid').validate();
          $('#dataTable').DataTable();

    });

</script>

@endsection

