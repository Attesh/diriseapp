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
                <li class="breadcrumb-item"><a href="">Offers</a></li>
            </ol>
        </div>
    <!-- PAGE-HEADER END -->

@endsection

@section('content')

    <!-- ROW-1 OPEN-->
    <div class="card">
        <form  method="post" action=" {{route('dashboard.offer.store')}}" enctype="multipart/form-data" class="form-valid">
            @csrf
            <div class="card-body">
                <div class="row">
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label" value="hidden">Select Product</label>
                            <select name="product_id" class="form-control select2 "
                                >
                                <option value=""> Select Product</option>
                                @foreach ($products as $item)
                                <option value="{{$item->id}}"
                                    {{isset($offer->product_id) && $offer->product_id == $item->id ? 'selected' : ''}}>
                                    {{$item->pname ?? '' }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group col-md-6">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control">
                            <option value="">Select Status</option>
                            <option value="1" {{ isset($offer->status) && $offer->status == '1' ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ isset($offer->status) && $offer->status == '0' ? 'selected' : '' }}>In-active</option>
                        </select>

                    </div>

                </div>
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">Banner Image</label>
                        <div class="form-group">
                            <input type="file" class="form-control @error('banner_img')
                            is-invalid
                            @enderror" name="banner_img" placeholder="Sponsor Logo" value="{{ old('banner_img', isset($offer) ? $offer->banner_img : '') }}">
                        </div>
                        <span class="text-danger">
                        @error('banner_img')
                            {{ $message }}
                        @enderror
                        </span>
                    </div>
                    @if(isset($offer->id))
                    <div class="col-md-6">
                        <div class="form-group">
                            <img src="{{asset('offer/' . $offer->banner_img)}}" alt="" height="100px" width="100px">
                        </div>
                    </div>
                    @endif
                </div>
        
                <div class="row form-group">
                    <label for="xy" class="form-label">Offer Description</label><br>
                    <textarea id=""  class="form-control ckeditor" name="description">{{ isset($offer) && isset($offer->description) ? $offer->description : '' }}</textarea>

                </div>
                
                @if(isset($offer->id))
                <input type="hidden" name="id" value="">
                <input type="hidden" name="id" value="{{ old('id', isset($offer) ? $offer->id : '') }}">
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
<script src="//cdn.ckeditor.com/4.14.0/standard/ckeditor.js"></script>
<script>

    $(document).ready(function() {
        $('.form-valid').validate();
          $('#dataTable').DataTable();

    });

</script>

@endsection

