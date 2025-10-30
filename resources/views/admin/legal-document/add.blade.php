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
                <li class="breadcrumb-item"><a href="">Legal-Documents</a></li>
            </ol>
        </div>
    <!-- PAGE-HEADER END -->

@endsection

@section('content')

    <!-- ROW-1 OPEN-->
    <div class="card">
        <form  method="post" action=" {{route('dashboard.legal-document.store')}}" enctype="multipart/form-data" class="form-valid">
            @csrf
            <div class="card-body">
                <div class="row">
                    <input type="hidden" name="id" value="">
                    <input type="hidden" name="id" value="{{ old('id', isset($user) ? $user->id : '') }}">


                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Title</label>
                            <input type="text" class="form-control @error('title')
                              is-invalid
                             @enderror" name="title" placeholder="Name" value="{{ old('title', isset($user) ? $user->title : '') }}" required>
                        </div>
                        <span class="text-danger">
                        @error('title')
                            {{ $message }}
                        @enderror
                        </span>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Description</label>
                            <input type="text" class="form-control @error('description')
                             is-invalid
                             @enderror" name="description" placeholder="description" value="{{ old('description', isset($user) ? $user->description : '') }}" required>
                        </div>
                        <span class="text-danger">
                        @error('description')
                            {{ $message }}
                        @enderror
                        </span>
                    </div>
                </div>

                <div class="row">
                <div class="col-md-6">
                    <label class="form-label">Upload docx</label>
                    <div class="form-group">
                        <input type="file" class="form-control @error('file') is-invalid @enderror" name="file" placeholder="upload docx">
                    </div>
                    @if(isset($user) && $user->file)
                        <span class="">Current Document: {{ $user->file }}</span>
                    @endif
                    <span class="text-danger">
                        @error('file')
                            {{ $message }}
                        @enderror
                    </span>
                </div>

                    <!-- @if(isset($user->id))
                    <div class="col-md-6">
                        <div class="form-group">
                            <img src="{{asset($user->file)}}" alt="" height="100px" width="100px">
                        </div>
                    </div>
                    @endif  -->
                    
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

