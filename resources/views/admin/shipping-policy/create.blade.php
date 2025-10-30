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
                <li class="breadcrumb-item"><a href="">Shipping-Policy</a></li>
            </ol>
        </div>
    <!-- PAGE-HEADER END -->

@endsection

@section('content')

    <!-- ROW-1 OPEN-->
    <div class="card">
        <form  method="post" action=" {{route('dashboard.shipping-policy.store')}}" enctype="multipart/form-data">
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
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Description</label>
                            <input type="text" class="form-control" name="description" placeholder="Description" value="{{ old('description', isset($user) ? $user->description : '') }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Shipping Discount </label>
                            <select name="shipping_charges" class="form-control select2 pro_type" required>
                                <option value="">Select shipping charges</option>
                                <option value="free_shipping"
                                {{ isset($user) && $user->shipping_charges == 'free_shipping' ? 'selected' : '' }}>
                                I want to offer free shipping</option>
                                <option value="pay_partial" {{isset($user)&& $user->shipping_charges =='pay_partial' ? 'selected' : ''}}>Pay partial of the shipping </option>
                                <option value="charge_my_customer" {{isset($user) && $user->shipping_charges == 'charge_my_customer' ? 'selected' : ''}}>Charge my customer for shipping </option> 
                            </select>
                            
                        </div>
                    </div>
                </div>
                <div class="freeShipping" style="display:none;">
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">Free For</label>
                            <div class="form-group">
                                <input type="number" class="form-control" name="" placeholder="Free For" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Select Zone</label>
                            <div class="form-group">
                                <select name="shipping_zone" class="form-control select2 pro_type" style="width: 100%;">
                                    <option value="zone_1"{{ isset($user) && $user->shipping_zone == 'zone_1' ? 'selected' : '' }}>
                                            Zone 1
                                        </option>
                                        <option value="zone_2" {{isset($user)&& $user->shipping_zone =='zone_2' ? 'selected' : ''}}>
                                            Zone 2
                                        </option>
                                        <option value="zone_3" {{isset($user) && $user->shipping_zone == 'zone_3' ? 'selected' : ''}}>
                                            Zone 3
                                        </option> 
                                        <option value="zone_4" {{isset($user) && $user->shipping_zone == 'zone_4' ? 'selected' : ''}}>
                                            Zone 4
                                        </option> 
                                </select>
                            </div>
                        </div>
                       
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">Above Shipping </label>
                            <div class="form-group">
                            <input type="number" class="form-control" name="" placeholder="Until Shipping Is Above" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Price Limit</label>
                            <div class="form-group">
                            <input type="number" class="form-control" name="price_limit" placeholder="Price Limit" value=" {{ old('price_limit', isset($user) ? $user->price_limit : '') }}" >
                            </div>
                        </div>
                    </div>
                </div>

                
                <div class="payPartial" style="display:none;">
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">Vendor Pay</label>
                            <div class="form-group">
                            <input type="number" class="form-control" name="" placeholder="Vendor Pay" >
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Up To</label>
                            <div class="form-group">
                                <input type="number" class="form-control" name="" placeholder="Up To" value="" >
                            </div>
                        </div>
                    </div>  

                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">Then</label>
                            <div class="form-group">
                            <input type="number" class="form-control" name="" placeholder="Then" >
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Up To</label>
                            <div class="form-group">
                                <input type="number" class="form-control" name="" placeholder="Up To" value="" >
                            </div>
                        </div>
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

<script>

    $(document).ready(function() {

          $('#dataTable').DataTable();

   
    $('select[name="shipping_charges"]').change(function() {
        var selectedValue = $(this).val();
        if (selectedValue === 'free_shipping') {
            $('.freeShipping').show();
        } else {
            $('.freeShipping').hide();
        } 
        if (selectedValue === 'pay_partial'){
            $('.payPartial').show();
        } else {
            $('.payPartial').hide();
        } 
    });
});


</script>


@endsection

