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

                                    {{-- <li class="breadcrumb-item"><a href="{{ route('dashboard.product.index') }}">Role</a></li>--}}

                                    
                                    
                                    <div class="ptitle">
                                        <h1 class="page-title" style="color:black;">Vendor-promotion</h1>
                                        <ol class="breadcrumb">
                                            <li class="breadcrumb-item"><a href="">Vendor-promotion</a></li>
                                            @if(isset($goldData->id))
                                            <li class="breadcrumb-item active" aria-current="page">Edit</li>
                                            @else
                                                <li class="breadcrumb-item active" aria-current="page">Add</li>
                                            @endif
                                            
                                        </ol>
                                    </div>
                                    

                                </ol>

                            </div>

                        

                        <!-- PAGE-HEADER END -->

@endsection



@section('content')

                        <!-- ROW-1 OPEN-->

                                <div class="card">

                                
                                    <form  method="post" action=" {{route('dashboard.vender-promotion.store')}}" enctype="multipart/form-data">
                                    @csrf

                                    <div class="card-body">
{{-- {{$vendors}} --}}
                                            <div class="row">
                                                <input type="hidden" name="id" value="">
                                                <input type="hidden" name="id" value="{{ old('id', isset($user) ? $user->id : '') }}">
                                                <div class="col-md-12">
                                                <label class="form-label">Gold</label>
                                                <hr>
                                                </div>
                                                    <div class="col-md-12">
                                                    <input type="hidden" name="promotion_level[]" value="gold">
                                                        <div class="form-group">
                                                            <label class="form-label">Select Vendor</label>
                                                            <select name="vendor_id[]" class="form-control select2" id="pc" required>
                                                                <option value="">Select</option>
                                                                    @if(count($vendors)>0)
                                                                        @foreach($vendors as $val)
                                                                        @if(!empty($val->id))
                                                                            <option value="{{$val->id}}" {{isset($goldData) && ($goldData->vendor_id == $val->id) ? 'selected' : ''}}>{{$val->email }}</option>
                                                                            
                                                                            @endif
                                                                        @endforeach
                                                                    @endif
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label class="form-label">Promotion type</label>
                                                            <select name="promotion_type[]" class="form-control select2" id="pc" required>
                                                                <option >Select</option>
                                                                <option value="product" {{isset($goldData) && $goldData->promotion_type=='product' ? 'selected' : ''}}>Product</option>
                                                                <option value="store" {{isset($goldData) && $goldData->promotion_type=='store' ? 'selected' : ''}}>Store</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label class="form-label">Product/store id</label>
                                                            <input type="text" class="form-control" name="product_store_id[]" value="{{$goldData->product_store_id ?? ''}}">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label class="form-label mt-0">Image</label>
                                                        <div class="dropify-wrapper" style="height: 302px;border: 1px solid #cdcdcd;">
                                                            <div class="dropify-message">
                                                                <span class="file-icon">
                                                                    <p>Drag and drop a file here or click</p>
                                                                </span>
                                                                <p class="dropify-error">Ooops, something wrong appended.</p>
                                                            </div>
                                                            <div class="dropify-loader"></div>
                                                            <div class="dropify-errors-container">
                                                                <ul>
                                                                </ul>
                                                            </div>
                                                            
                                                            @if(isset($goldData->banner))
                                                            <input type="file" class="dropify" data-height="300" data-default-file="{{asset('vendor/image/'.$goldData->banner)}}" name="banner[]" value="">
                                                            @else
                                                            <input type="file" class="dropify" data-height="300" name="banner[]" value="">
                                                            @endif
                                                            
                                                            <button type="button" class="dropify-clear">Remove</button>
                                                            <div class="dropify-preview">
                                                                <span class="dropify-render">
                                                                </span>
                                                                <div class="dropify-infos">
                                                                    <div class="dropify-infos-inner">
                                                                        <p class="dropify-filename">
                                                                            <span class="dropify-filename-inner"></span>
                                                                        </p>
                                                                        <p class="dropify-infos-message">Drag and drop or click to replace</p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <div class="col-md-12 mt-4">
                                                <label class="form-label">Silver</label>
                                                <hr>
                                                </div>
                                                    <div class="col-md-12">
                                                    <input type="hidden" name="promotion_level[]" value="silver">
                                                        <div class="form-group">
                                                            <label class="form-label">Select Vendor</label>
                                                            <select name="vendor_id[]" class="form-control select2" id="pc" required>
                                                                <option value="">Select</option>
                                                                    @if(count($vendors)>0)
                                                                        @foreach($vendors as $val)
                                                                        @if(!empty($val->id))
                                                                            <option value="{{$val->id}}" {{isset($silverData) && ($silverData->vendor_id == $val->id) ? 'selected' : ''}}>{{$val->email}}</option>
                                                                            @endif
                                                                        @endforeach
                                                                    @endif
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label class="form-label">Promotion type</label>
                                                            <select name="promotion_type[]" class="form-control select2" id="pc" required>
                                                                <option >Select</option>
                                                                <option value="product" {{isset($silverData) && $silverData->promotion_type=='product' ? 'selected' : ''}}>Product</option>
                                                                <option value="store" {{isset($silverData) && $silverData->promotion_type=='store' ? 'selected' : ''}}>Store</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label class="form-label">Product/store id</label>
                                                            <input type="text" class="form-control" name="product_store_id[]" value="{{$silverData->product_store_id ?? ''}}">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label class="form-label mt-0">Image</label>
                                                        <div class="dropify-wrapper" style="height: 302px;border: 1px solid #cdcdcd;">
                                                            <div class="dropify-message">
                                                                <span class="file-icon">
                                                                    <p>Drag and drop a file here or click</p>
                                                                </span>
                                                                <p class="dropify-error">Ooops, something wrong appended.</p>
                                                            </div>
                                                            <div class="dropify-loader"></div>
                                                            <div class="dropify-errors-container">
                                                                <ul>
                                                                </ul>
                                                            </div>
                                                            
                                                            @if(isset($silverData->banner))
                                                            <input type="file" class="dropify" data-height="300" data-default-file="{{asset('vendor/image/'.$silverData->banner)}}" name="banner[]" value="">
                                                            @else
                                                            <input type="file" class="dropify" data-height="300" name="banner[]" value="">
                                                            @endif
                                                            
                                                            <button type="button" class="dropify-clear">Remove</button>
                                                            <div class="dropify-preview">
                                                                <span class="dropify-render">
                                                                </span>
                                                                <div class="dropify-infos">
                                                                    <div class="dropify-infos-inner">
                                                                        <p class="dropify-filename">
                                                                            <span class="dropify-filename-inner"></span>
                                                                        </p>
                                                                        <p class="dropify-infos-message">Drag and drop or click to replace</p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <div class="col-md-12 mt-4">
                                                <label class="form-label">Bronze</label>
                                                <hr>
                                                </div>
                                                    <div class="col-md-12">
                                                    <input type="hidden" name="promotion_level[]" value="bronze">
                                                        <div class="form-group">
                                                            <label class="form-label">Select Vendor</label>
                                                            <select name="vendor_id[]" class="form-control select2" id="pc" required>
                                                                <option value="">Select</option>
                                                                    @if(count($vendors)>0)
                                                                        @foreach($vendors as $val)
                                                                        @if(!empty($val->id))
                                                                            <option value="{{$val->id}}" {{isset($bronzeData) && ($bronzeData->vendor_id == $val->id) ? 'selected' : ''}}>{{$val->email}}</option>
                                                                            @endif
                                                                        @endforeach
                                                                    @endif
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label class="form-label">Promotion type</label>
                                                            <select name="promotion_type[]" class="form-control select2" id="pc" required>
                                                                <option >Select</option>
                                                                <option value="product" {{isset($bronzeData) && $bronzeData->promotion_type=='product' ? 'selected' : ''}}>Product</option>
                                                                <option value="store" {{isset($bronzeData) && $bronzeData->promotion_type=='store' ? 'selected' : ''}}>Store</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label class="form-label">Product/store id</label>
                                                            <input type="text" class="form-control" name="product_store_id[]" value="{{$bronzeData->product_store_id??''}}">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label class="form-label mt-0">Image</label>
                                                        <div class="dropify-wrapper" style="height: 302px;border: 1px solid #cdcdcd;">
                                                            <div class="dropify-message">
                                                                <span class="file-icon">
                                                                    <p>Drag and drop a file here or click</p>
                                                                </span>
                                                                <p class="dropify-error">Ooops, something wrong appended.</p>
                                                            </div>
                                                            <div class="dropify-loader"></div>
                                                            <div class="dropify-errors-container">
                                                                <ul>
                                                                </ul>
                                                            </div>
                                                            
                                                            @if(isset($bronzeData->banner))
                                                            <input type="file" class="dropify" data-height="300" data-default-file="{{asset('vendor/image/'.$bronzeData->banner)}}" name="banner[]" value="">
                                                            @else
                                                            <input type="file" class="dropify" data-height="300" name="banner[]" value="">
                                                            @endif
                                                            
                                                            <button type="button" class="dropify-clear">Remove</button>
                                                            <div class="dropify-preview">
                                                                <span class="dropify-render">
                                                                </span>
                                                                <div class="dropify-infos">
                                                                    <div class="dropify-infos-inner">
                                                                        <p class="dropify-filename">
                                                                            <span class="dropify-filename-inner"></span>
                                                                        </p>
                                                                        <p class="dropify-infos-message">Drag and drop or click to replace</p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                               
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

</script>

@endsection

