@extends('layouts.vertical-menu.master')

@section('css')

<style>
.note-placeholder {
    display: none !important;
}

.sub_cat,
.sub_sub_cat {
    display: none;
}

label.switch.checkbox-margin {
    margin-top: 40px;
}

.checkbox-margin {
    margin-top: 33px;
}

.col-md-2.kkk {
    margin-top: 32px;
}

.btn-clr {
    color: #ffff;
}

button.btn.btn-success.create-sloat {
    margin-top: 34px;
}


.select2-container {
    display: block !important;
}


.form-check-input {
    border: 5px solid;
    border-radius: 50%;
    margin-right: 5px;

}


.form-check-input:checked {
    border-color: #007bff;
}

.parc {
    float: left;
    margin-bottom: 10px;
    margin-right: 8px;
}

.parc .pip {
    position: relative;
}

.parc .pip .btn {
    position: absolute;
    z-index: 9999999;
    background: #fefefe;
    color: #000;
    padding: 0;
    min-width: 25px;
    right: 5px;
    top: -35px;
    box-shadow: 0px 0px 2px 1px #4c4c4c;
}

        #error-message {
            display: none;
            color: red;
            margin-top: 10px;
        }
    </style>


<link href="{{ URL::asset('assets/plugins/ion.rangeSlider/css/ion.rangeSlider.css')}}" rel="stylesheet">

<link href="{{ URL::asset('assets/plugins/ion.rangeSlider/css/ion.rangeSlider.skinSimple.css')}}" rel="stylesheet">

<!-- <link href="{{ URL::asset('assets/plugins/bootstrap-daterangepicker/daterangepicker.css')}}" rel="stylesheet" /> -->

<link href="{{ URL::asset('assets/plugins/date-picker/spectrum.css')}}" rel="stylesheet" />

<link href="{{ URL::asset('assets/plugins/fileuploads/css/fileupload.css')}}" rel="stylesheet" />

<link href="{{ URL::asset('assets/plugins/multipleselect/multiple-select.css')}}" rel="stylesheet" />

<link href="{{ URL::asset('assets/plugins/select2/select2.min.css')}}" rel="stylesheet" />

<link href="{{ URL::asset('assets/plugins/time-picker/jquery.timepicker.css')}}" rel="stylesheet" />

<link href="{{ URL::asset('assets/plugins/summernote/summernote-bs4.css')}}" rel="stylesheet">

<link href="{{ URL::asset('assets/plugins/wysiwyag/richtext.css')}}" rel="stylesheet">

@endsection

@section('page-header')

<!-- PAGE-HEADER -->

<div>
    <h1 class="page-title">{{$title}}</h1>
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="{{ route('dashboard.product.index') }}">Product</a>
        </li>
        @if(isset($product->id))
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

    <div class="card-body">
        <form method="POST" action="{{ route('dashboard.product.store') }}" enctype="multipart/form-data"
            id="productId">
            @csrf
            <input type="hidden" name="id" value="{{ isset($product) ? $product->id : '' }}">
            <input type="hidden" name="product_id" value="{{ $product->id ?? '' }}">

            @if(Auth::user()->roles->first()->title == "Admin")
            <div class="col-md-12">
                <div class="form-group">
                    <label class="form-label">Select Vendor</label>
                    <select name="vendorid" class="form-control select2">
                        <option value="0">Select</option>
                        @if(count($all_vendors) > 0)
                        @foreach($all_vendors as $val)
                        <option value="{{$val->id}}"
                            {{isset($product) && ($product->vendor_id == $val->id) ? 'selected' : ''}}>
                            {{$val->first_name ?? $val->email}} </option>
                        @endforeach
                        @endif
                    </select>
                </div>
            </div>
            @endif




            <!-- <div class="bannerImage" id="bannerImage"> -->

            <div class="col-md-12 bannerImage">
    <label class="form-label mt-0">Featured Image</label>
    <div class="dropify-wrapper featureImage" style="height: 302px;border: 1px solid #cdcdcd;">
        <div class="dropify-message">
            <span class="file-icon">
                <p>Drag and drop a file here or click</p>
            </span>
            <p class="dropify-error">Ooops, something wrong appended.</p>
        </div>
        <div class="dropify-loader"></div>
        <div class="dropify-errors-container">
            <ul></ul>
        </div>
        @if(isset($product->featured_image))
        <input type="file" class="dropify" data-height="300" 
               data-default-file="{{asset('products/feature/'.$product->featured_image)}}" 
               name="featured_image" accept="image/jpeg,image/png,image/jpg,image/heic">
        @else
        <input type="file" class="dropify" data-height="300" name="featured_image" accept="image/jpeg,image/png,image/jpg,image/heic">
        @endif
        <button type="button" class="dropify-clear">Remove</button>
        <div class="dropify-preview">
            <span class="dropify-render"></span>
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
    <b><span id="featureImage"></span></b>
</div>

<div class="col-md-12 mt-2 bannerImage">
    @if(isset($product->gallery_image))
    @php $value = json_decode($product->gallery_image); @endphp
    @if(!empty($value))
    @foreach($value as $multidata)
    <div class="parc">
        <span class="pip" data-title="{{$multidata}}">
            <img src="{{ url('products/gallery').'/'.$multidata ?? ''}}" alt="" width="100" height="100">
            <a class="btn"><i class="pe-7s-trash remove" onclick="removeImage('{{$multidata}}')"></i></a>
        </span>
    </div>
    @endforeach
    @endif
    <input type="hidden" name="gallery_image1" id="gallery_img" value="{{$product->gallery_image}}">
    @endif
</div>

<div class="col-md-12 bannerImage" id="bannerImg">
    <label class="form-label mt-0">Gallery </label>
    <div class="dropify-wrapper gallery" style="height: 302px;border: 1px solid #cdcdcd;">
        <div class="dropify-message">
            <span class="file-icon">
                <p>Drag and drop a file here or click</p>
            </span>
            <p class="dropify-error">Ooops, something wrong appended.</p>
        </div>
        <div class="dropify-loader"></div>
        <div class="dropify-errors-container">
            <ul></ul>
        </div>
        @if(isset($product->image))
        <input type="file" class="dropify" data-height="300" 
               data-default-file="{{asset('products/feature/'.$product->image)}}" 
               name="gallery_image[]" accept="image/jpeg,image/png,image/jpg">
        @else
        <input type="file" class="dropify" data-height="300" name="gallery_image[]" accept="image/jpeg,image/png,image/jpg">
        @endif
        <button type="button" class="dropify-clear">Remove</button>
        <div class="dropify-preview">
            <span class="dropify-render"></span>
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
    <b><span id="bannerImage"></span></b>

    <a class="btn btn-primary mt-3 nextButton align-right float-right" value="images">Next</a>
</div>

        <div class="itemTypeSection " style="display: none;">
                <div class="form-group itemType" >
                    <label class="form-label">Item Type</label><br>
                    
                    <div class="form-check form-check-inline border border-primary  w-15 py-5">
                        <input class="form-check-input item_type" type="radio" name="item_type" value="giveaway" {{isset($product) && ($product->item_type == "giveaway") ? 'checked' : ''}}>
                        <label class="form-check-label" for="giveawayRadio"><b>Giveaway</b></label>
                        <br/>
                    </div>
                    <div class="form-check form-check-inline border border-primary w-15 py-5 item_type">
                        <input class="form-check-input item_type" type="radio" name="item_type" value="product" {{isset($product) && ($product->item_type == "product") ? 'checked' : ''}}>
                        <label class="form-check-label" for="productRadio">Product</label>
                    </div>
                    <div class="form-check form-check-inline border border-primary w-15 py-5 item_type">
                        <input class="form-check-input item_type" type="radio" name="item_type" value="job" {{isset($product) && ($product->item_type == "job") ? 'checked' : ''}}>
                        <label class="form-check-label" for="jobRadio">Job</label>
                    </div>
                    <div class="form-check form-check-inline border border-primary w-15 py-5 item_type">
                        <input class="form-check-input item_type" type="radio" name="item_type" value="service" {{isset($product) && ($product->item_type == "service") ? 'checked' : ''}}>
                        <label class="form-check-label" for="serviceRadio">Service</label>
                    </div>
                    <div class="form-check form-check-inline border border-primary w-18 py-5 item_type">
                        <input class="form-check-input item_type" type="radio" name="item_type" value="virtual_product" {{isset($product) && ($product->item_type == "virtual_product") ? 'checked' : ''}}>
                        <label class="form-check-label" for="virtualProductRadio">Virtual Product</label>
                    </div>
                
                    <b><span id="itemType" ></span></b>
                </div>
                <a class="btn btn-primary mt-3 nextButton align-right float-right" value="item_type">Next</a>
                <a class="btn btn-primary mt-3 prevButton align-left float-left" value="item_type">Previous</a>
            </div>





            <div class="col-md-12 giveawayForm" style="display: none;">
                <div class="form-group  address">
                    <label class="form-label">Giveaway Product</label>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Item Condition</label>
                                <select name="giveaway_item_condition" class="form-control  pro_type ">
                                    <option value="">Select item condition</option>
                                    <option value="working"
                                        {{ isset($product) && $product->giveaway_item_condition == 'working' ? 'selected' : '' }}>
                                        working</option>
                                    <option value="not_working"
                                        {{ isset($product) && $product->giveaway_item_condition == 'not_working' ? 'selected' : '' }}>
                                        not working</option>
                                    <option value="scrab"
                                        {{ isset($product) && $product->giveaway_item_condition == 'scrab' ? 'selected' : '' }}>
                                        Scrab</option>
                                </select>
                            </div>
                            <b><span id="delivery"></span></b>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="productname" class="form-label">Product Name</label>
                                <input type="text" class="form-control productname" name="giveway_product_name"
                                    placeholder="Name" value="{{(isset($product) && $product->item_type=='giveaway') ? $product->pname : '' }}">
                            </div>
                            <b><span id="nameError"></span></b>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <input type="hidden" name="vcat" id="vcat" value="{{isset($product)?$venor_cat_id:''}}">
                                <label class="form-label">Category</label>
                                <select name="category_id" class="form-control select2 pro_type" id="category">
                                    <option value="">Select Category</option>
                                    @foreach($vendor_cats as $category)
                                    <option value="{{$category->id}}"
                                        {{ isset($product) && $venor_cat_id == $category->id ? 'selected' : '' }}>
                                        {{$category->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <b><span id="categoryError"></span></b>
                        </div>

                    </div>
                    <div class="row" id="subcategory">
                        <input type="hidden" name="subcat" id="parentcat"
                            value="{{isset($product) ? $product->cat_id : ''}}">
                        <!-- <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Sub Category</label> 
                                        <select name="cat_id_2" class="form-control select2 pro_type" id="subcategory">
                                        </select>
                                    </div>
                                </div> -->
                    </div>

                </div>
                <a class="btn btn-primary mt-3 nextButton align-right float-right" id="pickup" value="pickup">Next</a>
                <a class="btn btn-primary mt-3 prevButton align-left float-left" value="pickup">Previous</a>
                <!-- <button class="btn btn-primary mt-3 nextButton align-right float-right" value="pickup">Next</a> -->
            </div>

            {{-- <div class="pickup col-md-12 " style="display: none;">
                <div class="form-group  address">
                    <label class="form-label">Pick up Address</label>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Country</label>
                                <select class="country-dropdown form-control @error('country') is-invalid @enderror" name="country" >
                                    <option value="" >Select Country</option>
                                    @foreach($countries as $id => $country)
                                        <option value="{{ $id }}">{{ $country }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">State</label>
                                <select class="state-dropdown form-control @error('state') is-invalid @enderror" name="state" >
                                    <option value="">Select State</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">City</label>
                                <select class="city-dropdown form-control @error('city') is-invalid @enderror" name="city" >
                                    <option value="">Select City</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Town </label>
                                <input type="text" class="form-control town" name="town" placeholder="Town"
                                    value="{{isset($address) ? $address->town : '' }}">
                            </div>
                            <b><span id="town"></span></b>
                        </div>
                    
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Street</label>
                                <input type="text" class="form-control street" name="street" placeholder="Street"
                                    value="{{isset($address) ? $address->address : '' }}">
                            </div>
                            <b><span id="street"></span></b>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Zip Code</label>
                                <input type="text" class="form-control zip_code" name="zip_code" placeholder="Zip Code"
                                    value="{{isset($address) ? $address->zip_code : '' }}">
                            </div>
                            <b><span id="zip_code"></span></b>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Special Instruction</label>
                                <input type="text" class="form-control special_instruction" name="special_instruction"
                                    placeholder="Special instruction"
                                    value="{{isset($address) ? $address->instruction : '' }}">
                            </div>
                            <!-- <b><span id="special_instruction"></span></b> -->
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Delivery Size</label>
                                <select name="delivery_size" class="form-control  pro_type delivery">
                                    <option value="">Select Delivery Size</option>
                                    <option value="small_car"
                                        {{ isset($product) && $product->delivery_size == 'small_car' ? 'selected' : '' }}>
                                        Fits in small car</option>
                                    <option value="need_truck"
                                        {{ isset($product) && $product->delivery_size == 'need_truck' ? 'selected' : '' }}>
                                        Need Truck</option>
                                    <option value="freight_cargo"
                                        {{ isset($product) && $product->delivery_size == 'freight_cargo' ? 'selected' : '' }}>
                                        Freight & Cargo</option>
                                </select>
                            </div>
                            <b><span id="delivery"></span></b>
                        </div>
                    </div>
                </div>
                
                <a class="btn btn-primary mt-3 nextButton align-right float-right" value="dimension">Next</a>
                <a class="btn btn-primary mt-3 prevButton align-left float-left" value="dimension">Previous</a>
            </div> --}}

            <div class="dimension col-md-12" style="display: none;">
                <label class="form-label">
                    <h4>International Shiping Details</h4>
                </label>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Material</label>
                            <select name="material" class="form-control select2 pro_type" id="">

                                <option value="">Select Material</option>
                                <option value="plastic"
                                    {{ isset($internationalShipping) && $internationalShipping->material == 'plastic' ? 'selected' : '' }}>
                                    Plastic</option>
                                <option value="glass"
                                    {{ isset($internationalShipping) && $internationalShipping->material == 'glass' ? 'selected' : '' }}>
                                    Glass</option>
                                <option value="iron"
                                    {{ isset($internationalShipping) && $internationalShipping->material == 'iron' ? 'selected' : '' }}>
                                    Iron</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Type of Packaging </label>
                            <select name="type_of_packages" class="form-control select2 pro_type" id="">
                                <option value="">Types of Packaging</option>
                                <option value="your_packaging"
                                    {{ isset($internationalShipping) && $internationalShipping->type_of_packages == 'your_packaging' ? 'selected' : '' }}>
                                    Your Packaging</option>

                                <option value="custom_packaging"
                                    {{isset($internationalShipping) && $internationalShipping->type_of_packages == 'custom_packaging' ? 'selected' : ''}}>
                                    Custom Packaging</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Weight Unit</label>
                            <select name="weight_unit" class="form-control select2 pro_type">
                                <option value="">Select Weight Unit</option>
                                <option value="cm/kg"
                                    {{ isset($internationalShipping) && $internationalShipping->weight_unit == 'cm/kg' ? 'selected' : '' }}>
                                    cm/kg</option>
                                <option value="lb/inch"
                                    {{ isset($internationalShipping) && $internationalShipping->weight_unit == 'lb/inch' ? 'selected' : '' }}>
                                    lb/inch</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Weight of Item</label>
                            <input type="number" class="form-control " name="weight" placeholder="Weight of Item" min="0"
                                value="{{isset($internationalShipping) ? $internationalShipping->weight : '' }}">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Box Length</label>
                            <input type="number" class="form-control " name="giveaway_box_length" placeholder="Box Length"
                                value="{{isset($internationalShipping) ? $internationalShipping->box_length : '' }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Box Width</label>
                            <input type="number" class="form-control " name="giveaway_box_width" placeholder="Box Width" min="0"
                                value="{{isset($internationalShipping) ? $internationalShipping->box_width : '' }}">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Box Height</label>
                            <input type="number" class="form-control " name="giveaway_box_height" placeholder="Box Height"
                                value="{{isset($internationalShipping) ? $internationalShipping->box_height : '' }}">
                        </div>
                    </div>
                </div>
                <a class="btn btn-primary mt-3 nextButton align-right float-right" value="optional">Next</a>
                <a class="btn btn-primary mt-3 prevButton align-left float-left" value="optional">Previous</a>
            </div>

            <div class="optional col-md-12" style="display: none;">
                <label class="form-label">Optional</label>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Product Number</label>
                            <input type="text" class="form-control" name="product_number" placeholder="Product Number"
                                value="{{(isset($product) && $product->item_type=='giveaway') ? $product->product_number : '' }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Serial Number</label>
                            <input type="text" class="form-control" name="serial_number" placeholder="Serial Number"
                                value="{{(isset($product) && $product->item_type=='giveaway') ? $product->serial_number : '' }}">
                        </div>
                    </div>
                </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label" value="hidden">Meta Title</label>
                                <input type="text" class="form-control" name="meta_title" placeholder="Meta Title"
                                    value="{{(isset($product) && $product->item_type=='giveaway') ? $product->meta_title : ''}}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="service name" class="form-label">Meta Description</label>
                                <input type="text" class="form-control" name="meta_description"
                                    placeholder="Meta Description"
                                    value="{{(isset($product) && $product->item_type=='giveaway') ? $product->meta_description : ''}}">
                            </div>
                        </div>
                    </div>
                <div class="row">
                    <div class="form-group col-md-12">
                        <label for="Description" class="form-label">Long Description</label>
                        <textarea id=""  class="form-control ckeditor" name="long_description">{{(isset($product) && $product->item_type=='giveaway') ? $product->long_description : '' }}</textarea>
                    </div>
                </div>
                
                <div>
                    <a class="btn btn-primary mt-3 mr-3 prevButton align-left float-left" value="finalDiv">Previous</a>
                </div>

            </div>


            <!-- <div id="product_section" style="display:none;">
                <h1>product_section</h1>
            </div> -->

            <div id="job_section" style="display:none;">
                <label class="form-label">Job</label>
                <div class="row	">
                    <div class="col-md-6">
                        <div class="form-group ">
                            <label class="form-label ">Select Job Offer/Seeker </label>
                            <select name="jobseeking_or_offering" class="form-control  pro_type jobseeking_or_offering"
                                id="">
                                <option value="">Job offer/seeker</option>
                                <option value="job_seeking"
                                    {{ isset($product) && $product->jobseeking_or_offering == 'job_seeking' ? 'selected' : '' }}>
                                    Job Seeking</option>
                                <option value="job_hiring"
                                    {{isset($product) && $product->jobseeking_or_offering =='job_hiring' ? 'selected' : ''}}>
                                    Job Offering</option>
                            </select>
                        </div>
                        <b><span id="jobseeking_or_offering"></span></b>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Category</label>
                            <select name="job_cat" class="form-control select2 pro_type jobCategory" id="categories">
                                <option value="">Select Job Category</option>
                                @foreach($job_category as $category)
                                <option value="{{$category->id}}"
                                    {{ isset($product) && $product->job_cat == $category->id ? 'selected' : '' }}>
                                    {{$category->title}}</option>
                                @endforeach
                            </select>
                        </div>
                        <b><span id="jobCategory"></span></b>
                    </div>

                </div>
                    <div class="row" id="">
                        <input type="hidden" name="jobsubCat" id="" value="{{isset($product) ? $product->job_cat : ''}}">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Sub Category</label> 
                                    <select name="cat_id_2" class="form-control select2 pro_type" id="jobSubcategory">
                                    </select>
                                </div>
                            </div>
                    </div>
                <a class="btn btn-primary mt-3 nextButton align-right float-right" value="job">Next</a>
                <a class="btn btn-primary mt-3 prevButton align-left float-left" value="job">Previous</a>
            </div>


            <div class="job_seeking" style="display:none;">
                <label class="form-label">
                    <h4>Job Details</h4>
                </label>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Job Country</label>
                            <input type="text" class="form-control" name="job_country_id" placeholder="Job Country"
                                value="{{isset($product) ? $product->job_country_id : ''}}" disabled>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Job State</label>
                            <input type="text" class="form-control" name="job_state_id" placeholder="Job State"
                                value="{{isset($product) ? $product->job_state_id : ''}}" disabled>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Job City</label>
                            <input type="text" class="form-control" name="job_city_id" placeholder="Job City"
                                value="{{isset($product) ? $product->job_city_id : ''}}" disabled>
                        </div>
                    </div>
            </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Job Type</label>
                            <select name="job_type" class="form-control select2 pro_type jobType" id="">
                                <option value="">Select Job Type</option>
                                <option value="full time"
                                    {{ isset($product) && $product->job_type == 'full time' ? 'selected' : '' }}>Full
                                    Time</option>
                                <option value="part time"
                                    {{ isset($product) && $product->job_type == 'part time' ? 'selected' : '' }}>Part
                                    Time</option>
                                <option value="Freelancing"
                                    {{ isset($product) && $product->job_type == 'Freelancing'? 'selected' : '' }}>
                                    Freelancing</option>

                            </select>
                        </div>
                        <b> <span id="jobType"></span></b>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Job Model</label>
                            <select name="job_model" class="form-control select2 pro_type jobModel" id="">
                                <option value="">Select Job Model</option>
                                <option value="remote"
                                    {{isset($product) && $product->job_model =='remote' ? 'selected' : ''}}>Remote
                                </option>
                                <option value="hybrid"
                                    {{isset($product) && $product->job_model == 'hybrid' ? 'selected' : ''}}>Hybrid
                                </option>
                                <option value="office"
                                    {{isset($product) && $product->job_model == 'office' ? 'selected' : ''}}> Office
                                </option>
                            </select>
                        </div>
                        <b> <span id="jobModel"></span></b>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label"> About Yourself</label>
                            <input type="text" class="form-control AboutYourself" name="about_yourself"
                                placeholder="Tell us about yourself"
                                value="{{isset($product) ? $product->about_yourself : ''}}">
                        </div>
                        <b> <span id="AboutYourself"></span></b>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label"> Experience Period</label>
                            <input type="text" class="form-control " name="job_experience"
                                placeholder="Experience Period"
                                value="{{isset($product) ? $product->experience : ''}}">
                        </div>
                        </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Asking Salary</label>
                            <input type="text" class="form-control salary" name="salary" placeholder="Asking Salary"
                                value="{{isset($product) ? $product->salary : ''}}">
                        </div>
                        <b> <span id="salary"></span></b>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Upload CV</label>
                            <input type="file" class="form-control uploadCv" name="upload_cv" placeholder="Upload CV"
                                value="">
                        </div>
                        <b> <span id="uploadCv"></span></b>
                        <!-- <div class="form-group">
                                    <label class="form-label">Upload CV</label>
                                    <input type="file" class="form-control" name="upload_cv" placeholder="Upload CV">
                                    @if(isset($product) && $product->upload_cv)
                                        <p>Selected CV: {{ $product->upload_cv }}</p>
                                    @endif
                                </div> -->

                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label"> linkdIn</label>
                            <input type="url" class="form-control linkdIn" name="linkdin_url"
                                placeholder="Add your linkdIn profile link"
                                value="{{isset($product) ? $product->linkdin_url : '' }}">
                        </div>
                        <b> <span id="linkdIn"></span></b>
                    </div>
                </div>
                <!-- <a class="btn btn-primary mt-3 nextButton align-right float-right" value="seeking">Next</a> -->
                <a class="btn btn-primary mt-3 prevButton align-left float-left mr-3" value="seeking">Previous</a>
            </div>
            <div class=" job_hiring" style="display:none;">
                <label class="form-label"><h4>Job Hiring</h4></label>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Job Country</label>
                            <input type="text" class="form-control" name="job_country_id" placeholder="Job Country"
                                value="{{isset($product) ? $product->job_country_id : ''}}" disabled>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Job State</label>
                            <input type="text" class="form-control" name="job_state_id" placeholder="Job State"
                                value="{{isset($product) ? $product->job_state_id : ''}}" disabled>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Job City</label>
                            <input type="text" class="form-control" name="job_city_id" placeholder="Job City"
                                value="{{isset($product) ? $product->job_city_id : ''}}" disabled>
                        </div>
                    </div>
                </div>  

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Choose location </label>
                            <select name="job_model_hiring" class="form-control select2 pro_type" id="">
                                <option value="">Select Job Model</option>
                                <option value="remote"
                                    {{isset($product) && $product->job_model =='remote' ? 'selected' : ''}}>Remote
                                </option>
                                <option value="hybrid"
                                    {{isset($product) && $product->job_model == 'hybrid' ? 'selected' : ''}}>Hybrid
                                </option>
                                <option value="office"
                                    {{isset($product) && $product->job_model == 'office' ? 'selected' : ''}}> Office
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Describe Role</label>
                            <input type="text" class="form-control" name="describe_job_role"
                                placeholder="Describe the Role"
                                value="{{isset($product) ? $product->describe_job_role : ''}}">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Experience Period</label>
                            <input type="text" class="form-control" name="experience" placeholder="Experience Period"
                                value="{{isset($product) ? $product->experience : ''}}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Hours Per Week</label>
                            <input type="number" class="form-control" name="job_hours" min="1"
                                placeholder="Hours Per Week" value="{{isset($product) ? $product->job_hours : ''}}">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Salary Range</label>
                            <input type="text" class="form-control" name="hiring_salary" placeholder="Salary Range"
                                value="{{isset($product) ? $product->salary : ''}}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">LinkedIn </label>
                            <input type="url" class="form-control" name="hiring_linkdin_url"
                                placeholder="Add your linkedIn profile link"
                                value="{{isset($product) ? $product->linkdin_url : '' }}">
                        </div>
                    </div>
                </div>
                <a class="btn btn-primary mt-3 mr-3 prevButton align-left float-left mr-3" value="joboffer">Previous</a>
            </div>

            <!-- //service type start -->
            <div class="col-md-12 mt-3 " id="serviceType" style="display: none;">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="service name" class="form-label">Service Name </label>
                            <input type="text" class="form-control serviceName " name="service_product_name" placeholder="Service Name"
                                value="{{(isset($product) && $product->item_type=='service') ? $product->pname : ''}}">
                        </div>
                        <b> <span id="serviceName"></span></b>
                    </div>
                    <!-- <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Price</label>
                            <input type="number" min="1" class="form-control price" name="service_price" placeholder="Price"
                                value="{{isset($product) ? $product->p_price : ''}}">
                        </div>
                        <b> <span id="price"></span></b>
                    </div> -->
                </div>

                <div class="row">
                    <!-- <div class="col-md-6 ">
                        <div class="form-group">
                            <label for="service name" class="form-label ">Sale Price </label>
                            <input type="number" class="form-control salePrice" name="s_price" min="0"
                                placeholder="After Sale Price"
                                value="{{(isset($product) && $product->item_type=='service') ? $product->s_price : ''}}">
                        </div>
                        <b><span id="salePrice"></span></b>
                    </div> -->

                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="service name" class="form-label">On Sale</label>
                            <select name="is_onsale" class="form-control select2 is_onsale" id="is_onsale">
                                <option value="">Yes/No</option>
                                <option value="1" {{isset($product) && ($product->is_onsale == "1") ? 'selected' : ''}}>
                                    Yes
                                </option>
                                <option value="0" {{isset($product) && ($product->is_onsale =="0")}}>No</option>
                            </select>
                        </div>
                        <b><span id="is_onSale"></span></b>
                    </div>
                </div>

                <div class="row " id="discount_type_container" style="display: none;">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="discount_type" class="form-label">Select Discount Type</label>
                            <select name="discount_type" id="discount_type" class="form-control discounType select2">
                                <option value="">Select Discount Type</option>
                                <option value="discount_percent"
                                    {{ isset($product) && ($product->discount_type == "discount_percent") ? 'selected' : '' }}>
                                    Discount Percent</option>
                                <option value="fixed_discount_price"
                                    {{ isset($product) && ($product->discount_type == "fixed_discount_price") ? 'selected' : '' }}>
                                    Discount Fix Price</option>
                            </select>
                        </div>
                        <!-- <b><span id="discounType"></span></b> -->
                    </div>

                    <div class="col-md-6" style="display: none;" id="discountPercent">
                        <div class="form-group">
                            <label class="form-label">Discount Percent</label>
                            <input type="number" class="form-control" name="discount_percent" min="0"
                                placeholder="Discount Percent"
                                value="{{ isset($product) ? $product->discount_percent : '' }}">
                        </div>
                    </div>

                    <div class="col-md-6" style="display: none;" id="fixedDiscountPrice">
                        <div class="form-group">
                            <label class="form-label">Fixed Discount Price</label>
                            <input type="number" class="form-control" name="fixed_discount_price" min="0"
                                placeholder="Fixed Discount Price"
                                value="{{ isset($product) ? $product->fixed_discount_price : '' }}">
                        </div>
                    </div>
                </div>
                <a class="btn btn-primary mt-3 nextButton align-right float-right" value="serviceType">Next</a>
                <a class="btn btn-primary mt-3 prevButton align-left float-left" value="serviceType">Previous</a>
            </div>

            <div class="serviceDesc" style="display:none;">
                <label for="service" class="form-label">
                    <h4>Tell Us</h4>
                </label>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group ">
                            <label class="form-label">Short Description</label>
                            <input type="text" class="form-control shortDescription" name="short_description"
                                placeholder="Short Description"
                                value="{{(isset($product) && $product->item_type=='service') ? $product->short_description : ''}}">
                        </div>
                        <b><span id="shortDescription"></span></b>
                    </div>
                    <div class="col-md-6 ">
                        <div class="form-group ">
                            <label for="Stock" class="form-label">Stock Quantity </label>
                            <input type="number" class="form-control stockQty" name="service_in_stock" min="0"
                                placeholder="Stock quantity" value="{{(isset($product) && $product->item_type=='service') ? $product->in_stock : ''}}">
                        </div>
                        <b><span id="stockQty"></span></b>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 ">
                        <div class="form-group ">
                            <label class="form-label">Set Stock Alert</label>
                            <input type="number" class="form-control stockAlert" name="service_stock_alert" min="0"
                                placeholder="Stock Alert" value="{{(isset($product) && $product->item_type=='service')? $product->stock_alert : ''}}">
                        </div>
                        <b><span id="stockAlert"></span></b>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group ">
                            <label for="seo" class="form-label ">Seo Tags</label>
                            <input type="text" class="form-control seoTag" name="service_seo_tags" placeholder="Seo tags"
                                value="{{(isset($product) && $product->item_type=='service') ? $product->seo_tags : ''}}">
                        </div>
                        <b><span id="seoTag"></span></b>
                    </div>
                </div>
                <a class="btn btn-primary mt-3 nextButton align-right float-right" value="serviceDesc">Next</a>
                <a class="btn btn-primary mt-3 prevButton align-left float-left" value="serviceDesc">Previous</a>
            </div>

            <div class="returnPolicy" style="display:none;">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label" value="hidden">Return Policy</label>
                            <select name="service_return_policy_desc" class="form-control select2 return_policy_desc"
                                id="return_policy_desc">
                                <option value=""> Select Return Policy</option>
                                @foreach ($return_policy as $item)
                                <option value="{{$item->id}}"
                                    {{isset($product->return_policy_desc) && $product->return_policy_desc == $item->id ? 'selected' : ''}}>
                                    {{$item->title ?? '' }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label" value="hidden">No Needed - Online Product
                            <input type="checkbox" class=""></label>
                          
                        </div>
                    </div>  
                   
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label" value="hidden">Choose Address</label>
                            <select name="service_return_policy_desc" class="form-control select2 return_policy_desc"
                                id="return_policy_desc">
                                <option value=""> Select Address</option>
                                @foreach ($return_policy as $item)
                                <option value="{{$item->id}}"
                                    {{isset($product->return_policy_desc) && $product->return_policy_desc == $item->id ? 'selected' : ''}}>
                                    {{$item->title ?? '' }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <label class="form-label">
                    <h4>International Shiping Details</h4>
                </label>
                <input type="hidden" name="product_id" value="{{ $product->id ?? '' }}">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Material</label>
                            <select name="service_material" class="form-control select2 pro_type" id="">

                                <option value="">Select Material</option>
                                <option value="plastic"
                                    {{ isset($internationalShipping) && $internationalShipping->material == 'plastic' ? 'selected' : '' }}>
                                    Plastic</option>
                                <option value="glass"
                                    {{ isset($internationalShipping) && $internationalShipping->material == 'glass' ? 'selected' : '' }}>
                                    Glass</option>
                                <option value="iron"
                                    {{ isset($internationalShipping) && $internationalShipping->material == 'iron' ? 'selected' : '' }}>
                                    Iron</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Type of Packaging </label>
                            <select name="service_type_of_packages" class="form-control select2 pro_type" id="">
                                <option value="">Types of Packaging</option>
                                <option value="your_packaging"
                                    {{ isset($internationalShipping) && $internationalShipping->type_of_packages == 'your_packaging' ? 'selected' : '' }}>
                                    Your Packaging</option>

                                <option value="custom_packaging"
                                    {{isset($internationalShipping) && $internationalShipping->type_of_packages == 'custom_packaging' ? 'selected' : ''}}>
                                    Custom Packaging</option>
                            </select>
                        </div>
                    </div>
                    <!-- <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Unit of measure</label>
                                        <select name="units" class="form-control  pro_type units">
                                            <option value="">Select Unit</option>
                                            <option value="CM" {{isset($internationalShipping) && $internationalShipping->units == 'CM' ? 'selected' : ''}}>
                                                Centimeters
                                            </option>
                                            <option value="IN" {{isset($internationalShipping) && $internationalShipping->units == 'IN' ? 'selected' : ''}}>
                                                Inches
                                            </option>
                                        </select>
                                    </div>
                                    <b><span id="units" ></span></b>
                                </div> -->
                </div>
                <div class="row">
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Weight Unit</label>
                            <select name="service_weight_unit" class="form-control select2 pro_type">
                                <option value="">Select Weight Unit</option>
                                <option value="cm/kg"
                                    {{ isset($internationalShipping) && $internationalShipping->weight_unit == 'cm/kg' ? 'selected' : '' }}>
                                    cm/kg</option>
                                <option value="lb/inch"
                                    {{ isset($internationalShipping) && $internationalShipping->weight_unit == 'lb/inch' ? 'selected' : '' }}>
                                    lb/inch</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Weight of Item</label>
                            <input type="number" class="form-control " name="service_weight" min="0"
                                placeholder="Weight of Item"
                                value="{{isset($internationalShipping) ? $internationalShipping->weight : '' }}">
                        </div>
                    </div>
                </div>
                <div class="row">
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Box Length</label>
                            <input type="number" class="form-control " name="service_box_length" min="0"
                                placeholder="Box Length"
                                value="{{isset($internationalShipping) ? $internationalShipping->box_length : '' }}">
                        </div>
                        <!-- <b><span id="box_length" ></span></b> -->
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Box Width</label>
                            <input type="number" class="form-control box_width" name="service_box_width" placeholder="Box Width"
                                value="{{isset($internationalShipping) ? $internationalShipping->box_width : '' }}">
                        </div>
                        <!-- <b><span id="box_width" ></span></b> -->
                    </div>
                </div>

                <div class="row">
                   
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Box Height</label>
                            <input type="number" class="form-control " name="service_box_height"
                                placeholder="Box Height"
                                value="{{isset($internationalShipping) ? $internationalShipping->box_height : '' }}">
                        </div>
                        <!-- <b><span id="box_height" ></span></b> -->
                    </div>
                </div>
                <a class="btn btn-primary mt-3 nextButton align-right float-right" value="returnPolicy">Next</a>
                <a class="btn btn-primary prevButton align-left float-left" value="returnPolicy">Previous</a>
            </div>

            <div class="optionalDesc" style="display:none;">
                <label class="form-label">
                    <h4>Optional Description</h4>
                </label>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label" value="hidden">Meta Title</label>
                            <input type="text" class="form-control" name="service_meta_title" placeholder="Meta Title"
                                value="{{(isset($product) && $product->item_type=='service') ? $product->meta_title : ''}}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="service name" class="form-label">Meta Description</label>
                            <input type="text" class="form-control" name="service_meta_description"
                                placeholder="Meta Description"
                                value="{{(isset($product) && $product->item_type=='service') ? $product->meta_description : ''}}">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label" value="hidden">Meta Tags</label>
                            <input type="text" class="form-control" name="service_meta_tags" placeholder="Meta Tags"
                                value="{{(isset($product) && $product->item_type=='service') ? $product->meta_tags : ''}}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="service name" class="form-label">Pick up Address Location</label>
                            <input type="text" class="form-control" name="pickup_location" placeholder="Add address"
                                value="{{(isset($product) && $product->item_type=='service') ? $product->location : ''}}">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">

                        <div class="form-group">
                            <label class="form-label">Tax Apply</label>
                            <select class="form-control select2" name="tax_apply" id="tax_apply">
                                <option value="exclude"
                                    {{isset($product) && ($product->tax_apply == "exclude") ? 'selected' : ''}}>Without
                                    Tax</option>

                                <option value="include"
                                    {{isset($product) && ($product->tax_apply == "include") ? 'selected' : ''}}>
                                    Including Tax</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6 tax-type">
                        <div class="form-group">
                            <label class="form-label">Tax(in %)</label>
                            <select class="form-control select2" name="tax">
                                <option value="">Select Tax type</option>
                                @if(count($tax)>0)
                                @foreach($tax as $key => $tax)
                                <option value="{{$tax->id}}" {{isset($product) && ($product->tax_type == $tax->id)}}>
                                    {{$tax->title}}</option>
                                @endforeach
                                @endif
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="form-group col-md-12">
                        <label for="xy" class="form-label">Long Description</label>
                        <textarea id=""  class="form-control ckeditor" name="service_long_description"  >{{(isset($product) && $product->item_type=='service') ? $product->long_description : ''}}</textarea>
                    </div>
                </div>
               
                <a class="btn btn-primary mt-3 nextButton align-right float-right" value="optionalDesc">Next</a>
                <a class="btn btn-primary mt-3 prevButton align-left float-left" value="optionalDesc">Previous</a>
            </div>

            <div class="serviceOptional" style="display:none;">
                <label class="form-label">
                    <h4>Optional<h4>
                </label>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Product Number</label>
                            <input type="text" class="form-control" name="service_product_number" placeholder="Product Number"
                                value="{{(isset($product) && $product->item_type=='service') ? $product->product_number : '' }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Serial Number</label>
                            <input type="text" class="form-control" name="service_serial_number" placeholder="Serial Number"
                                value="{{(isset($product) && $product->item_type=='service') ? $product->serial_number : '' }}">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Product Code</label>
                            <input type="text" class="form-control" name="product_code" placeholder="Product Code"
                                value="{{(isset($product) && $product->item_type=='service') ? $product->product_code : '' }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Promotion Code</label>
                            <input type="text" class="form-control" name="promotion_code" placeholder="Promotion Code"
                                value="{{(isset($product) && $product->item_type=='service') ? $product->promotion_code : '' }}">
                        </div>
                    </div>
                </div>
                <a class="btn btn-primary mt-5 mr-3 prevButton align-left float-left"
                    value="serviceOptional">Previous</a>
            </div>

            <!-- service end -->

            <!-- virtual Product start -->
            <div id="productInfo" style="display:none;">
                <label class="form-label">
                    <h4>Product Information</h4>
                </label>
                <div class="row">
                    <div class="col-md-6">  
                        <div class="form-group">
                            <label for="productname" class="form-label">Product Name</label>
                            <input type="text" class="form-control vName" name="virtual_product_name" placeholder="Name"
                                value="{{(isset($product) && $product->item_type=='virtual_product') ? $product->pname : '' }}">
                        </div>
                        <span id="vName"></span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">{{$user->VenCategory->pluck('name')[0] ?? ''}}</label>
                        @foreach ($categoryies as $key => $item)
                        <div class="form-group">
                            <label class="form-label">{{$item->title}}</label>
                            <select name="cat_id[]" class="form-control select2 pc_1 Vcat" id="subpc" multiple>
                                @if (isset($subcategories[$item['id']]))
                                @foreach ($subcategories[$item['id']] as $val)
                                <option value="{{$val->id}}"
                                    {{isset($product) && in_array($val->id, explode(',', $product->cat_id)) ? 'selected' : ''}}
                                    id="">{{$val->title}}</option>
                                @endforeach
                                @endif
                            </select>
                        </div>
                        @endforeach
                    </div>
                    <b><span id="Vcat"></span></b>
                </div>

                
                <a class="btn btn-primary mt-3 nextButton align-right float-right" value="productInfo">Next</a>
                <a class="btn btn-primary mt-3 prevButton align-left float-left" value="productInfo">Previous</a>
            </div>


            <div id="productPrice" style="display: none;">
                <label class="form-label">
                    <h4>Product Price</h4>
                </label>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Price</label>
                            <input type="text" class="form-control vPrice" name="product_price" placeholder="Price"
                                value="{{(isset($product) && $product->item_type=='virtual_product')  ? $product->p_price : ''}}">
                        </div>
                        <b> <span id="vPrice"></span></b>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="service name" class="form-label">On Sale</label>
                            <select name="is_onsale" class="form-control is_insale">
                                <option value="">Yes/No</option>
                                <option value="1" {{isset($product) && ($product->is_onsale == "1") ? 'selected' : ''}}>
                                    Yes
                                </option>
                                <option value="0" {{isset($product) && ($product->is_onsale == "0") ? 'selected' : ''}}>
                                    No
                                </option>
                            </select>
                        </div>
                        <b><span id="is_insale"></span></b>
                    </div>
                    <!-- <div class="col-md-6 ">
                        <div class="form-group">
                            <label for="service name" class="form-label ">Sale Price </label>
                            <input type="number" class="form-control vSalePrice" name="s_price" min="0"
                                placeholder="After Sale Price" value="{{(isset($product) && $product->item_type=='virtual_product')  ? $product->s_price : ''}}">
                        </div>
                        <b><span id="vSalePrice"></span></b>
                    </div> -->
                </div>
              

                <div class="discount-options" style="display: none;">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="discount_type" class="form-label">Select Discount Type</label>
                                <select name="discount_type" class="form-control discount-type">
                                    <option value="">Select Discount Type</option>
                                    <option value="discount_percent"
                                        {{ isset($product) && ($product->discount_type == "discount_percent") ? 'selected' : '' }}>
                                        Discount Percent
                                    </option>
                                    <option value="fixed_discount_price"
                                        {{ isset($product) && ($product->discount_type == "fixed_discount_price") ? 'selected' : '' }}>
                                        Fixed Discount Price
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6 discount-percent" style="display: none;">
                            <div class="form-group">
                                <label class="form-label">Discount Percent</label>
                                <input type="number" class="form-control" name="virtual_discount_percent" placeholder="Discount Percent" min="0"
                                    value="{{(isset($product) && $product->item_type=='virtual_product')  ? $product->discount_percent : '' }}">
                            </div>
                        </div>
                        <div class="col-md-6 fixed-discount-price" style="display: none;">
                            <div class="form-group">
                                <label class="form-label">Fixed Discount Price</label>
                                <input type="number" class="form-control" name="virtual_fixed_discount_price" min="0"
                                    placeholder="Fixed Discount Price"
                                    value="{{(isset($product) && $product->item_type=='virtual_product')  ? $product->fixed_discount_price : '' }}">
                            </div>
                        </div>
                    </div>
                </div>
 
                <a class="btn btn-primary mt-3 nextButton align-right float-right" value="productPrice">Next</a>
                <a class="btn btn-primary mt-3 prevButton align-left float-left" value="productPrice">Previous</a>
            </div>

            <div id="virtualFile" style="display:none;">
                <label class="form-label">
                    <h4>Virtual Product File</h4>
                </label>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Virtual Product Type</label>
                            <select name="virtual_product_type" class="form-control virtualProductType "
                                id="virtual_product_type">
                                <option value=""> Select Virtual Product Type </option>
                                <option value="Audio"
                                    {{isset($product) && ($product->virtual_product_type == "Audio") ? 'selected' : ''}}>
                                    Audio</option>
                                <option value="Video"
                                    {{isset($product) && ($product->virtual_product_type == "Video") ? 'selected' : ''}}>
                                    Video</option>
                                <option value="Image"
                                    {{isset($product) && ($product->virtual_product_type == "Image") ? 'selected' : ''}}>
                                    Image </option>
                                <option value="PDF"
                                    {{isset($product) && ($product->virtual_product_type == "PDF") ? 'selected' : ''}}>
                                    PDF </option>
                                <option value="Others"
                                    {{isset($product) && ($product->virtual_product_type == "Others") ? 'selected' : ''}}>
                                    Others</option>
                            </select>
                        </div>
                        <b><span id="virtualProductType"></span></b>
                    </div>

                    <div class="col-md-6 form-group">
                        <label class="form-label">Language</label>
                        <input type="text" name="virtual_product_file_language"
                            value="{{isset($product) && $product->virtual_product_file_language  ? 'selected' : ''}}"
                            class="form-control vLanguage">

                        <b><span id="vLanguage"></span></b>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 ">
                        <div class="form-group">
                            <label class="form-label">Select File:</label>
                            <input type="file" name="virtual_product_file" class="form-control vFile" value="" />
                        </div>
                        <b><span id="vFile"></span></b>
                    </div>
                </div>
                <a class="btn btn-primary mt-3 nextButton align-right float-right" value="virtualFile">Next</a>
                <a class="btn btn-primary mt-3 prevButton align-left float-left" value="virtualFile">Previous</a>
            </div>

            <div class="virualDesc" style="display:none;">
                <label class="form-label">
                    <h4>Optional Description</h4>
                </label>
                <div class="row">
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="service name" class="form-label">Meta Description</label>
                            <input type="text" class="form-control" name="virtual_meta_description"
                                placeholder="Long Description"
                                value="{{(isset($product) && $product->item_type=='virtual_product')  ? $product->meta_description : ''}}">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label" value="hidden">Meta Title</label>
                            <input type="text" class="form-control" name="virtual_meta_title" placeholder="Meta Title"
                                value="{{(isset($product) && $product->item_type=='virtual_product')  ? $product->meta_title : ''}}">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label" value="hidden">Meta Tags</label>
                            <input type="text" class="form-control" name="virtual_meta_tags" placeholder="Meta Tags"
                                value="{{(isset($product) && $product->item_type=='virtual_product') ? $product->meta_tags : ''}}">
                        </div>
                    </div>
                </div>

                    <div class="row">
                    <div class="form-group col-md-12">
                        <label for="xy" class="form-label">Long Description</label>
                        <textarea id=""  class="form-control ckeditor" name="virtual_long_description"  >{{(isset($product) && $product->item_type=='virtual_product') ? $product->long_description : ''}}</textarea>
                    </div>
                </div>
                <a class="btn btn-primary mt-3 nextButton align-right float-right" value="virualDesc">Next</a>
                <a class="btn btn-primary mt-3 prevButton align-left float-left" value="virualDesc">Previous</a>
            </div>

            <div class="virtualClassification " style="display: none;">
                <label class="form-label mb-3">
                    <h4>Optional Classification
                </label>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Serial Number</label>
                            <input type="text" class="form-control" name="virtual_serial_number" placeholder="Serial Number"
                                value="{{(isset($product) && $product->item_type=='virtual_product')  ? $product->serial_number : '' }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Product Number</label>
                            <input type="text" class="form-control" name="virtual_product_number" placeholder="Product Number"
                                value="{{(isset($product) && $product->item_type=='virtual_product')  ? $product->product_number : '' }}">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Product Code</label>
                            <input type="text" class="form-control" name="virtual_product_code" placeholder="Product Code"
                                value="{{(isset($product) && $product->item_type=='virtual_product')  ? $product->product_code : '' }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Promotion Code</label>
                            <input type="text" class="form-control" name="virtual_promotion_code" placeholder="Promotion Code"
                                value="{{(isset($product) && $product->item_type=='virtual_product')  ? $product->promotion_code : '' }}">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="form-group col-md-12">
                        <label for="xy" class="form-label">Package Details</label>
                        <textarea class="form-control ckeditor" name="virtual_packge_detail" >{{(isset($product) && $product->item_type=='virtual_product') ? $product->package_detail : ''}}</textarea>
                    </div>
                </div>
                <!-- <div class="row form-group">
                    <label for="xy" class="form-label">Package Details</label><br>
                    <textarea id="summernote" name="virtual_packge_detail">{{(isset($product) && $product->item_type=='virtual_product') ? $product->package_detail: ''  }}</textarea>
                </div> -->
                <a class="btn btn-primary mr-3 mt-5 prevButton align-left float-left" value="virtualClassification">Previous</a>
            </div>


            <!-- product item type start-->

            <div id="pInfo" style="display:none;">
                <label class="form-label">
                    <h4>Product Information</h4>
                </label>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="productname" class="form-label">Product Name</label>
                            <input type="text" class="form-control prodctName" name="pname" placeholder="Name"
                                value="{{(isset($product) && $product->item_type=='product') ? $product->pname : '' }}">
                        </div>
                        <span id="prodctName"></span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">{{$user->VenCategory->pluck('name')[0] ?? ''}}</label>
                        @foreach ($categoryies as $key => $item)
                        <div class="form-group">
                            <label class="form-label">{{$item->title}}</label>
                            <select name="cat_id[]" class="form-control select2 pc_1 Vcat" id="subpc" multiple>
                                @if (isset($subcategories[$item['id']]))
                                @foreach ($subcategories[$item['id']] as $val)
                                <option value="{{$val->id}}"
                                    {{isset($product) && in_array($val->id, explode(',', $product->cat_id)) ? 'selected' : ''}}
                                    id="">{{$val->title}}</option>
                                @endforeach
                                @endif
                            </select>
                        </div>
                        @endforeach
                    </div>
                    <b><span id="Vcat"></span></b>
                </div>
                <a class="btn btn-primary mt-3 nextButton align-right float-right" value="pInfo">Next</a>
                <a class="btn btn-primary mt-3 prevButton align-left float-left" value="pInfo">Previous</a>
            </div>

            <div id="pPrice" style="display: none;">
                <label class="form-label">
                    <h4>Product Price</h4>
                </label>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Price</label>
                            <input type="number" min="0" class="form-control prodctPrice" name="p_price" placeholder="Price"
                                value="{{(isset($product) && $product->item_type=='product') ? $product->p_price : ''}}">
                        </div>
                        <b> <span id="prodctPrice"></span></b>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="service name" class="form-label">On Sale</label>
                            <select name="is_onsale" class="form-control is_insale prodct_insale">
                                <option value="">Yes/No</option>
                                <option value="1" {{isset($product) && ($product->is_onsale == "1") ? 'selected' : ''}}>
                                    Yes
                                </option>
                                <option value="0" {{isset($product) && ($product->is_onsale == "0") ? 'selected' : ''}}>
                                    No
                                </option>
                            </select>
                        </div>
                        <b><span id="prodct_insale"></span></b>
                    </div>
                  
                </div>
                    <!-- <div class="col-md-6 ">
                        <div class="form-group">
                            <label for="service name" class="form-label ">Sale Price </label>
                            <input type="number" class="form-control prodctSalePrice" name="s_price" min="0"
                                placeholder="After Sale Price" value="{{(isset($product) && $product->item_type=='product') ? $product->s_price : ''}}">
                        </div>
                        <b><span id="prodctSalePrice"></span></b>
                    </div> -->
                <div class="discount-options" style="display: none;">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="discount_type" class="form-label">Select Discount Type</label>
                                <select name="discount_type" class="form-control discount-type">
                                    <option value="">Select Discount Type</option>
                                    <option value="discount_percent"
                                        {{ isset($product) && ($product->discount_type == "discount_percent") ? 'selected' : '' }}>
                                        Discount Percent
                                    </option>
                                    <option value="fixed_discount_price"
                                        {{ isset($product) && ($product->discount_type == "fixed_discount_price") ? 'selected' : '' }}>
                                        Fixed Discount Price
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6 discount-percent" style="display: none;">
                            <div class="form-group">
                                <label class="form-label">Discount Percent</label>
                                <input type="number" class="form-control" name="product_discount_percent" placeholder="Discount Percent" min="0"
                                    value="{{(isset($product) && $product->item_type=='virtual_product')  ? $product->discount_percent : '' }}">
                            </div>
                        </div>
                        <div class="col-md-6 fixed-discount-price" style="display: none;">
                            <div class="form-group">
                                <label class="form-label">Fixed Discount Price</label>
                                <input type="number" class="form-control" name="virtual_fixed_discount_price" min="0"
                                    placeholder="Fixed Discount Price"
                                    value="{{(isset($product) && $product->item_type=='virtual_product')  ? $product->fixed_discount_price : '' }}">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="service name" class="form-label">On Sale</label>
                            <select name="is_onsale" class="form-control prodct_insale">
                                <option value="">Yes/No</option>
                                <option value="1" {{isset($product) && ($product->is_onsale == "1") ? 'selected' : ''}}>
                                    Yes
                                </option>
                                <option value="0" {{isset($product) && ($product->is_onsale =="0")}}>No</option>
                            </select>
                        </div>
                        <b><span id="prodct_insale"></span></b>
                    </div>
                </div> -->
                <a class="btn btn-primary mt-3 nextButton align-right float-right" value="pPrice">Next</a>
                <a class="btn btn-primary mt-3 prevButton align-left float-left" value="pPrice">Previous</a>
            </div>

            <div class="productDesc" style="display:none;">
                <label for="service" class="form-label">
                    <h4>Tell Us</h4>
                </label>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group ">
                            <label class="form-label">Short Description</label>
                            <input type="text" class="form-control productshortDescription" name="product_short_description"
                                placeholder="Short Description"
                                value="{{(isset($product) && $product->item_type=='product') ? $product->short_description : ''}}">
                        </div>
                        <b><span id="productshortDescription"></span></b>
                    </div>

                    <div class="col-md-6 ">
                        <div class="form-group ">
                            <label for="service name" class="form-label">Stock Quantity </label>
                            <input type="number" class="form-control productStockQty" name="in_stock" min="0"
                                placeholder="Stock quantity" value="{{(isset($product) && $product->item_type=='product') ? $product->in_stock : ''}}">
                        </div>
                        <b><span id="productStockQty"></span></b>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 ">
                        <div class="form-group ">
                            <label class="form-label">Set Stock Alert</label>
                            <input type="number" class="form-control productStockAlert" name="stock_alert" min="0"
                                placeholder="Stock Alert" value="{{(isset($product) && $product->item_type=='product') ? $product->stock_alert : ''}}">
                        </div>
                        <b><span id="productStockAlert"></span></b>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group ">
                            <label for="seo" class="form-label ">Seo Tags</label>
                            <input type="text" class="form-control productSeoTag" name="seo_tags" placeholder="Seo tags"
                                value="{{(isset($product) && $product->item_type=='product') ? $product->seo_tags : ''}}">
                        </div>
                        <b><span id="productSeoTag"></span></b>
                    </div>
                </div>
                <a class="btn btn-primary mt-3 nextButton align-right float-right" value="productDesc">Next</a>
                <a class="btn btn-primary mt-3 prevButton align-left float-left" value="productDesc">Previous</a>
            </div>
            
            <div class="productReturnPolicy" style="display:none;">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label" value="hidden">Return Policy</label>
                            <select name="product_return_policy_desc" class="form-control select2 return_policy_desc"
                                id="return_policy_desc">
                                <option value=""> Select Return Policy</option>
                                @foreach ($return_policy as $item)
                                <option value="{{$item->id}}"
                                    {{isset($product->return_policy_desc) && $product->return_policy_desc == $item->id ? 'selected' : ''}}>
                                    {{$item->title ?? '' }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label" value="hidden">Pickup Policy</label>
                            <select name="pickup_policy" class="form-control select2    pickup_policy" id="pickup_policy">
                                <option value=""> Select pickup Policy</option>
                                @foreach ($pickUp_policy as $item)
                                <option value="{{$item->id}}"
                                    {{isset($product->pickup_policy) && $product->pickup_policy == $item->id ? 'selected' : ''}}>
                                    {{$item->title ?? '' }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Who Pay Shipping</label>
                            <select name="shipping_pay" class="form-control shippingPay">
                                <option value="">Who Pay Shipping</option>
                                <option value="customer_pay"{{isset($product) && $product->shipping_pay == 'customer_pay' ? 'selected' : ''}}>Customer Pay</option>
                                <option value="vendor_pay"{{isset($product) && $product->shipping_pay == 'vendor_pay' ? 'selected' : ''}}>Vendor Pay</option>
                            </select> 
                        </div>
                        <b><span id="shippingPay"></span></b> 
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Delivery Size</label>
                            <select name="product_delivery_size" class="form-control  pro_type deliverySize">
                                <option value="">Select Delivery Size</option>
                                <option value="small_car"
                                    {{ isset($product) && $product->delivery_size == 'small_car' ? 'selected' : '' }}>
                                    Fits in small car</option>
                                <option value="need_truck"
                                    {{ isset($product) && $product->delivery_size == 'need_truck' ? 'selected' : '' }}>
                                    Need Truck</option>
                                <option value="freight_cargo"
                                    {{ isset($product) && $product->delivery_size == 'freight_cargo' ? 'selected' : '' }}>
                                    Freight & Cargo</option>
                            </select>
                        </div>
                        <!-- <b><span id="deliverySize"></span></b> -->
                    </div>
                </div>
                <a class="btn btn-primary mt-3 nextButton align-right float-right" value="productReturnPolicy">Next</a>
                <a class="btn btn-primary mt-3 prevButton align-left float-left" value="productReturnPolicy">Previous</a>
            </div>
            <div class="productShippingPolicy" style="display:none;">
                <!-- <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label" value="hidden">Return Policy</label>
                            <select name="product_return_policy_desc" class="form-control select2 return_policy_desc"
                                id="return_policy_desc">
                                <option value=""> Select Return Policy</option>
                                @foreach ($return_policy as $item)
                                <option value="{{$item->id}}"
                                    {{isset($product->return_policy_desc) && $product->return_policy_desc == $item->id ? 'selected' : ''}}>
                                    {{$item->title ?? '' }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label" value="hidden">Pickup Policy</label>
                            <select name="pickup_policy" class="form-control select2 pickup_policy"
                                id="pickup_policy">
                                <option value=""> Select pickup Policy</option>
                                @foreach ($return_policy as $item)
                                <option value="{{$item->id}}"
                                    {{isset($product->pickup_policy) && $product->pickup_policy == $item->id ? 'selected' : ''}}>
                                    {{$item->title ?? '' }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div> -->

                <label class="form-label">
                    <h4>International Shiping Details</h4>
                </label>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Material</label>
                            <select name="product_material" class="form-control select2 pro_type" id="">

                                <option value="">Select Material</option>
                                <option value="plastic"
                                    {{ isset($internationalShipping) && $internationalShipping->material == 'plastic' ? 'selected' : '' }}>
                                    Plastic</option>
                                <option value="glass"
                                    {{ isset($internationalShipping) && $internationalShipping->material == 'glass' ? 'selected' : '' }}>
                                    Glass</option>
                                <option value="iron"
                                    {{ isset($internationalShipping) && $internationalShipping->material == 'iron' ? 'selected' : '' }}>
                                    Iron</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Type of Packaging </label>
                            <select name="product_type_of_packages" class="form-control select2 pro_type" id="">
                                <option value="">Types of Packaging</option>
                                <option value="your_packaging"
                                    {{ isset($internationalShipping) && $internationalShipping->type_of_packages == 'your_packaging' ? 'selected' : '' }}>
                                    Your Packaging</option>

                                <option value="custom_packaging"
                                    {{isset($internationalShipping) && $internationalShipping->type_of_packages == 'custom_packaging' ? 'selected' : ''}}>
                                    Custom Packaging</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                     <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Weight Unit</label>
                            <select name="product_weight_unit" class="form-control select2 pro_type">
                                <option value="">Select Weight Unit</option>
                                <option value="cm/kg"
                                    {{ isset($internationalShipping) && $internationalShipping->weight_unit == 'cm/kg' ? 'selected' : '' }}>
                                    cm/kg</option>
                                <option value="lb/inch"
                                    {{ isset($internationalShipping) && $internationalShipping->weight_unit == 'lb/inch' ? 'selected' : '' }}>
                                    lb/inch</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Weight of Item</label>
                            <input type="number" class="form-control " name="product_weight"
                                placeholder="Weight of Item" min="0"
                                value="{{isset($internationalShipping) ? $internationalShipping->weight : '' }}">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Box Length</label>
                            <input type="number" class="form-control " name="product_box_length"
                                placeholder="Box Length"
                                value="{{isset($internationalShipping) ? $internationalShipping->box_length : '' }}">
                        </div>
                        <!-- <b><span id="box_length" ></span></b> -->
                    </div>
                
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Box Width</label>
                            <input type="number" class="form-control box_width" name="product_box_width" placeholder="Box Width" min="0"
                                value="{{isset($internationalShipping) ? $internationalShipping->box_width : '' }}">
                        </div>
                        <!-- <b><span id="box_width" ></span></b> -->
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Box Height</label>
                            <input type="number" class="form-control box_height" name="product_box_height"
                                placeholder="Box Height"
                                value="{{isset($internationalShipping) ? $internationalShipping->box_height : '' }}">
                        </div>
                        <!-- <b><span id="box_height" ></span></b> -->
                    </div>
                </div>
                <a class="btn btn-primary mt-3 nextButton align-right float-right" value="productShippingPolicy">Next</a>
                <a class="btn btn-primary mt-3 prevButton align-left float-left"
                    value="productShippingPolicy">Previous</a>
            </div>

            <div class="productOptionalDesc" style="display:none;">
                <label class="form-label">
                    <h4>Optional Description</h4>
                </label>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label" value="hidden">Meta Tags</label>
                            <input type="text" class="form-control" name="product_meta_tags" placeholder="Meta Tags"
                                value="{{(isset($product) && $product->item_type=='product') ? $product->meta_tags : ''}}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label" value="hidden">Meta Title</label>
                            <input type="text" class="form-control" name="product_meta_title" placeholder="Meta Title"
                                value="{{(isset($product) && $product->item_type=='product') ? $product->meta_title : ''}}">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="service name" class="form-label">Meta Description</label>
                            <input type="text" class="form-control" name="product_meta_description"
                                placeholder="Meta Description"
                                value="{{(isset($product) && $product->item_type=='product') ? $product->meta_description : ''}}">
                        </div>
                    </div>
                </div>

                <div class="row ">
                    <div class="form-group col-md-12">
                        <label for="xy" class="form-label">Long Description</label>
                        <textarea id=""  class="form-control ckeditor" name="product_long_description"  >{{(isset($product) && $product->item_type=='product') ? $product->long_description : ''}}</textarea>
                    </div>
                </div>
                <!-- <div class="col-md-6">
                        <div class="form-group">
                            <label for="service name" class="form-label">Long Description</label>
                            <input type="text" class="form-control" name="product_long_description"
                                placeholder="Long Description"
                                value="{{isset($product) ? $product->long_description : ''}}">
                        </div>
                    </div> -->
                <a class="btn btn-primary mt-3 nextButton align-right float-right" value="productOptionalDesc">Next</a>
                <a class="btn btn-primary mt-3 prevButton align-left float-left"
                    value="productOptionalDesc">Previous</a>
            </div>

            <div class="productClassification col-md-12" style="display: none;">
                <label class="form-label mb-3">
                    <h4>Optional Classification
                </label>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Serial Number</label>
                            <input type="text" class="form-control" name="product_serial_number" placeholder="Serial Number"
                                value="{{(isset($product) && $product->item_type=='product') ? $product->serial_number : '' }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Product Number</label>
                            <input type="text" class="form-control" name="product_product_number" placeholder="Product Number"
                                value="{{(isset($product) && $product->item_type=='product') ? $product->product_number : '' }}">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Product Code</label>
                            <input type="text" class="form-control" name="product_product_code" placeholder="Product Code"
                                value="{{(isset($product) && $product->item_type=='product') ? $product->product_code : '' }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Promotion Code</label>
                            <input type="text" class="form-control" name="product_promotion_code" placeholder="Promotion Code"
                                value="{{(isset($product) && $product->item_type=='product') ? $product->promotion_code : '' }}">
                        </div>
                    </div>
                </div>
                <!-- <div class="row form-group">
                    <label for="xy" class="form-label">Package Details</label>
                    <textarea id=""  class="form-control ckeditor" name="packge_detail"></textarea>
                </div> -->
                   
                <div class="row">
                    <div class="form-group col-md-12">
                        <label for="xy" class="form-label">Package Details</label>
                        <textarea id=""  class="form-control ckeditor" name="package_detail"  >{{(isset($product) && $product->item_type=='product') ? $product->package_detail : ''}}</textarea>
                    </div>
                </div>
                <a class="btn btn-primary mt-3 mr-3 prevButton align-left float-left"
                    value="productClassification">Previous</a>
                <a class="btn btn-primary mt-3 nextButton align-right float-right"
                    value="productClassification">Next</a>
            </div>

            <div class="SelectProductType" style="display:none;">
                <div class="row">
                    <div class="form-group col-md-6">
                        <label class="form-label">Extra Information</label>
                        <select name="product_type" class="form-control select2 pro_type product_type ">
                            <option value="">Select Product Type</option>
                            <option value="single" {{ isset($product) && $product->product_type == 'single' ? 'selected' : '' }}>I am done</option>
                            <option value="variants"
                                {{ isset($product) && $product->product_type == 'variants' ? 'selected' : '' }}>
                                Variable</option>
                            <option value="booking"
                                {{ isset($product) && $product->product_type == 'booking' ? 'selected' : '' }}>
                                Bookable</option>

                        </select>
                        <b><span id="extraInformation" ></span></b>
                    </div>
                </div>
                <a class="btn btn-primary mt-3 mr-3 prevButton align-left float-left"
                    value="SelectProductType">Previous</a>
                <a class="btn btn-primary mt-3 nextButton align-right float-right product_type_next "
                    value="SelectProductType">Next</a>
            </div>
                           

<!-- <div class="BookableForm" style="display: none;">
   Bookable form HTML
</div>  -->



            <div class="VariantsForm" style="display:none;">
                <div class="col-md-6 pro-single varints_product @if(isset($product) && $product->product_type == 'variants') @else d-none @endif">
                    <label class="form-label">
                        <h4>Variable Product
                    </label>
                    <div class="form-group">
                        <label class="form-label">Select Attributes</label>
                        <select name="attribute" class="form-control select2" id="select-single-attr" multiple>
                            <option value="" hidden>Select Attributes</option>
                            @if(count($attrdata) > 0)
                            @foreach($attrdata as $key => $attr)
                            <option value="{{ $attr->id }}"
                                {{isset($product) && array_key_exists($attr->id,$product_attr) ? 'selected' : ''}}>
                                {{ $attr->name }}</option>
                            @endforeach
                            @endif
                        </select>
                    </div>
                    <button class="btn btn-success btn-sm" type="button" id="make_attr_value_selection">Make attribute
                        value selection
                    </button>
                </div>
                <div class="col-md-6 pro-variants">
                    <div class="form-group">
                        <label class="form-label">Select Attributes</label>
                        <select name="attribute" class="form-control select2" id="select-multi-attr" multiple>
                            <option value="" hidden>Select Attributes</option>
                            @if(count($attrdata) > 0)
                            @foreach($attrdata as $key => $attr)
                            <option value="{{ $attr->id }}"
                                {{isset($product) && array_key_exists($attr->id,$product_attr) ? 'selected' : ''}}>
                                {{ $attr->name }}</option>
                            @endforeach
                            @endif
                        </select>
                    </div>
                    <button class="btn btn-success btn-sm" type="button" id="make_attr_value_selection_multi">Make
                        attribute value selection
                    </button>
                </div>
                <div class="col-md-12">
                    <div class="row attrval">
                        @isset($product)
                        @foreach($product_attr as $key => $val)
                        <?php
                                $attr = App\Models\Attribute::where('id', '=', $key)->first();
                                $attrval = App\Models\AttributeValue::where('attr_id', '=', $key)->get();
                                ?>
                        @if($product->product_type == "single")
                        <div class="col-md-6">
                            <div class="form-group attrs">
                                <label class="form-label">{{$attr->name}}</label>
                                <select name="attrvalid[{{$attr->id}}][]" class="form-control select2" id="selectattr"
                                    multiple="">
                                    @if(count($attrval)>0)
                                    @foreach($attrval as $aval)
                                    <option value="{{$aval->id}}"
                                        {{isset($val) && in_array($aval->id,$val) ? 'selected' : ''}}>
                                        {{$aval->attr_value_name}}</option>
                                    @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>
                        @elseif($product->product_type == "variants")
                        <div class="col-md-6">
                            <div class="form-group attrs">
                                <label class="form-label">{{isset($attr->name)}}</label>
                                <select name="{{isset($attr->slug)}}[]" class="form-control select2" id="selectattr"
                                    multiple="">
                                    @if(count($attrval)>0)
                                    @foreach($attrval as $aval)
                                    <option value="{{$aval->id}}"
                                        {{isset($val) && in_array($aval->id,$val) ? 'selected' : ''}}>
                                        {{$aval->attr_value_name}}</option>
                                    @endforeach
                                    @endif
                                </select>
                            </div>

                        </div>
                        @endif
                        @endforeach
                        @endisset
                    </div>
                    <div class="row make-variation">
                        @isset($product)
                        @if($product->product_type == "variants")
                        <div class="col-md-3">
                            <button class="btn btn-success btn-sm mb-2" type="button" id="make_variantions">Make
                                Variantions</button>
                        </div>
                        @endif
                        @endisset
                    </div>
                </div>
                <!-- <div class="col-md-12 mt-2 mb-5 ">
                    <label class="form-label">Weight</label>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="col-md-12 form-group">
                                <label>Value</label>
                                <input type="number" name="weight" class="form-control" min="0"
                                    value="{{isset($product) ? $product->weight : '' }}" />
                            </div>
                        </div>
                        <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Weight Unit</label>
                            <select name="weight_unit" class="form-control select2 pro_type">
                                <option value="">Select Weight Unit</option>
                                <option value="cm/kg"
                                    {{ isset($internationalShipping) && $internationalShipping->weight_unit == 'cm/kg' ? 'selected' : '' }}>
                                    cm/kg</option>
                                <option value="lb/inch"
                                    {{ isset($internationalShipping) && $internationalShipping->weight_unit == 'lb/inch' ? 'selected' : '' }}>
                                    lb/inch</option>
                            </select>
                        </div>
                    </div>
                    </div>
                </div> -->

                <!-- <div class="col-md-12 mt-2 mb-5 ">
                    <label class="form-label">Preparation Time </label>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="col-md-12 form-group">
                                <label>Time</label>
                                <input type="number" name="time" class="form-control" min="0"
                                    value="{{isset($product) ? $product->time : '' }}" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="col-md-12 form-group">
                                <label>Time Period</label>
                                <select name="time_period" class="form-control select2 pro_type" id="time_period">
                                    <option value=""> Select Time Period</option>
                                    <option value="hours"
                                        {{isset($product) && ($product->time_period == "hours") ? 'selected' : ''}}>
                                        Hours</option>
                                    <option value="days"
                                        {{isset($product) && ($product->time_period == "days") ? 'selected' : ''}}>Days
                                    </option>
                                    <option value="months"
                                        {{isset($product) && ($product->time_period == "months") ? 'selected' : ''}}>
                                        Months</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div> -->

                @if(!isset($product))
                <div class="col-md-12 show_variantions" style="display: none;">
                    <div class="form-group">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th>SKU</th>
                                    <th>Price</th>
                                    <th>Number of products</th>
                                    <th>Image</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody class="variantions_combinations">

                            </tbody>
                        </table>
                    </div>
                </div>
                @else
                @if($product->product_type == 'variants')
                <div class="col-md-12 show_variantions">
                    <div class="form-group">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th>SKU</th>
                                    <th>Price</th>
                                    <th>Number of products</th>
                                    <th>Image</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody class="variantions_combinations">
                                @if(count($prodductVariants) > 0)
                                @foreach($prodductVariants as $key => $pval)
                                <tr id="variant_row_1">
                                    <!-- <td>1</td> -->
                                    <td>

                                        {{-- @foreach(json_decode($pval->variant_value) as $key_var => $val_var)variants --}}
                                        @foreach($pval->variants as $key_var => $val_var)
                                        <strong>{{$key_var}}:{{$val_var}}</strong>
                                        @endforeach
                                    </td>
                                    <td>
                                        <input type="text" class="form-control" value="{{$pval->variant_sku}}"
                                            name="variant_sku[{{$key}}][]">
                                    </td>
                                    <td>
                                        <input type="text" class="form-control" value="{{$pval->variant_price}}"
                                            name="variant_price[{{$key}}][]">
                                    </td>
                                    <td>
                                        <input type="text" class="form-control" value="{{$pval->variant_stock}}"
                                            name="variant_stock[{{$key}}][]">
                                    </td>
                                    <td>
                                        <img src="{{url('products/gallery')}}/{{json_decode($pval->variant_images)[0]}}"
                                            style="height:50px">
                                        <input type="hidden" name="prv_img[{{$key}}][]"
                                            value="{{($pval->variant_images)}}">
                                        <input type="file" class="form-control" value=""
                                            name="variant_images[{{$key}}][]">
                                        {{-- <input type="hidden" name="variant_id[{{$key}}][]" value="{{$key}}"> --}}
                                        <input type="hidden" name="variant_value[{{$key}}][]"
                                            value="{{json_decode(json_encode($pval->variant_value))}}">
                                    </td>
                                    <td>
                                        <button class="delete_variant fa fa-trash btn btn-danger btn-sm" data-row="1">
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif
                @endif
                <a class="btn btn-primary mt-3 mr-3 prevButton align-left float-left"
                    value="VariantsForm">Previous</a>
                <a class="btn btn-primary mt-3 nextButton align-right float-right product_type_next "
                    value="VariantsForm">Next</a>
            </div>

            <div class="bookabelForm" style="display:none;">
                <label class="form-label">Bookable Product Type</label>
                <div class="row">
                    <div class="form-group col-md-6">
                        <div class="form-check form-check-inline border border-primary  w-50 py-2">
                            <input class="form-check-input booking_product_type" type="radio" name="booking_product_type" value="appointment"
                                {{isset($product) && ($product->booking_product_type == "appointment") ? 'checked' : ''}}>
                            <label class="form-check-label" for="giveawayRadio"><b>Appointment</b></label>
                            <br />
                        </div>
                        <div class="form-check form-check-inline border border-primary w-50 py-2 ">
                            <input class="form-check-input booking_product_type" type="radio" name="booking_product_type" value="monthly_program"
                                {{isset($product) && ($product->booking_product_type == "monthly_program") ? 'checked' : ''}}>
                            <label class="form-check-label" for="productRadio">Monthly Program</label>
                        </div>
                        <div class="form-check form-check-inline border border-primary w-50 py-2 ">
                            <input class="form-check-input booking_product_type" type="radio" name="booking_product_type" value="academic_program"
                                {{isset($product) && ($product->booking_product_type == "academic_program") ? 'checked' : ''}}>
                            <label class="form-check-label" for="academic_program">Academic Program</label>
                        </div>
                        <div class="form-check form-check-inline border border-primary w-50 py-2 ">
                            <input class="form-check-input booking_product_type " type="radio" name="booking_product_type" value="tour_travel"
                                {{isset($product) && ($product->booking_product_type == "tour_travel") ? 'checked' : ''}}>
                            <label class="form-check-label" for="tour_travel">Tour Travel</label>
                        </div>
                        <div class="form-check form-check-inline border border-primary w-50 py-2 ">
                            <input class="form-check-input booking_product_type" type="radio" name="booking_product_type" value="webinar"
                                {{isset($product) && ($product->booking_product_type == "webinar") ? 'checked' : ''}}>
                            <label class="form-check-label" for="Webinar">Webinar</label>
                        </div>
                        <div class="form-check form-check-inline border border-primary w-50 py-2 ">
                            <input class="form-check-input booking_product_type" type="radio" name="booking_product_type" value="seminar"
                                {{isset($product) && ($product->booking_product_type == "seminar") ? 'checked' : ''}}>
                            <label class="form-check-label" for="seminar">seminar</label>
                        </div>

                        <b><span id="itemType"></span></b>
                    </div>
                </div>
                <a class="btn btn-primary mt-3 mr-3 prevButton align-left float-left" value="bookabelForm">Previous</a>
                <a class="btn btn-primary mt-3 nextButton align-right float-right " value="bookabelForm">Next</a>
            </div>

            <!-- appointment booking product -->

              
	<div class="col-md-12 mt-2 mb-5 booking-product " style="display:none;">
		<div class="row">
			<div class="col-md-12">
				<div class="row">
					<div class="col-md-6">
						<label class="form-label">Dates Range</label>
					</div>
					<!-- <div class="col-md-6">
						<button type="button" class="btn btn-sm btn-default btn btn-success float-right btn-clr" id="somebutton"><i class="fa fa-plus"></i></button>
					</div> -->
				</div>
			</div>
			<div class="col-md-12 append-avail-data">
				@if(isset($availability_product) && count($availability_product) > 0)
				@php
				$i = 1
				@endphp
				@foreach($availability_product as $avail_product)
				@if($i ==1)
				<?php $inew = ""; ?>
				@else
				<?php $inew = $i; ?>
				@endif
				<div class="row rowdelet row-{{$i}}" data-row-id="{{$i}}">
					<div class="col-md-2 checkbox-margin">
						<label class="switch">
							<input type="radio" id="check" name="availability_product[{{$i}}][group1]"  value="date" {{isset($avail_product->type) && ($avail_product->type == "date") ? 'checked' : ''}}>
							<span class="slider round"></span>
						</label>
						<label for="scales"> Single Date</label>
					</div>
					<div class="col-md-2 checkbox-margin">
						<label class="switch">
							<input type="radio" id="date-range" name="availability_product[{{$i}}][group1]" value="range" {{isset($avail_product->type) && ($avail_product->type == "range") ? 'checked' : ''}}>
							<span class="slider round"></span>
						</label>
						<label for="scales">Date Range</label>
					</div>
					<div class="col-md-4 date-range{{$i}}1" style=" <?php echo isset($avail_product->type) && ($avail_product->type == 'date') ? 'display: block;' : 'display: none;'; ?> ">
						<div class="form-group">
							<label for='name'>Date</label>
							<input type='date' class='form-control' name="availability_product[{{$i}}][single_date]" value="{{isset($avail_product->from_date) ? $avail_product->from_date : ''}}">
						</div>
					</div>
					<div class="col-md-4 date-range{{$i}}2" style=" <?php echo isset($avail_product->type) && ($avail_product->type == 'range') ? 'display: block;' : 'display: none;'; ?>">
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label for='name'>From date</label>
									<input type='date' class='form-control' name="availability_product[{{$i}}][from_date]" value="{{!empty($avail_product->from_date) ? $avail_product->from_date : ''}}">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label for='name'>To date</label>
									<input type='date' class='form-control' name="availability_product[{{$i}}][to_date]" value="{{!empty($avail_product->to_date) ? $avail_product->to_date : ''}}">
								</div>
							</div>
						</div>
					</div>
					<div class="col-md-2 date-range{{$i}}3">
						<div class="form-group">
							<label class="">Qty</label>
							<input type="number" name="availability_product[{{$i}}][qty]" value="{{!empty($avail_product->qty) ? $avail_product->qty : ''}}" class="form-control">
						</div>
					</div>
					<!-- <div class="col-md-2 date-range{{$i}}4">
						<div class="form-group sloat-data">
							<label class="">Select Time Sloat </label>
							<select class="form-control time-sloats select2" name="availability_product[{{$i}}][sloat][]" multiple>
								@if(count($ServiceTimeSloat) > 0)
								@foreach($ServiceTimeSloat as $val)
								<option value="{{$val->time_sloat}},{{$val->time_sloat_end}}" selected>{{$val->time_sloat}}-{{$val->time_sloat_end}}</option>
								@endforeach
								@endif
							</select>
						</div>
					</div> -->
					<!-- <div class="col-md-2 kkk">
						<div class="form-group">
							<button type="button" class="btn btn-sm btn-default btn btn-success btn-clr somebutton1" id=""><i class="fa fa-minus" onclick="removesec('{{$i}}')"></i></button>
						</div>
					</div> -->
				</div>
				@php
				$i++
				@endphp
				@endforeach
				@else
				<div class="row rowdelet row-1">
					<div class="col-md-1 checkbox-margin">
						<label class="switch">
							<input type="radio" id="check" name="availability_product[1][group1]" onclick='showmoreonclick(".date-range1",".date-range2",".date-range3",this)' value="date">
							<span class="slider round"></span>
						</label>
						<label for="scales"> Single Date</label>
					</div>
					<div class="col-md-1 checkbox-margin">
						<label class="switch">
							<input type="radio" id="date-range" name="availability_product[1][group1]" onclick='showmoreonclick(".date-range1",".date-range2",".date-range3",this)' value="range">
							<span class="slider round"></span>
						</label>
						<label for="scales">Date Range</label>
					</div>
					<div class="col-md-4 date-range1" style="display: none;">
						<div class="form-group">
							<label for='name'>Date</label>
							<input type='date' class='form-control' name="availability_product[1][single_date]">
						</div>
					</div>
					<div class="col-md-4 date-range2" style="display: none;">
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label for='name'>From date</label>
									<input type='date' class='form-control' name="availability_product[1][from_date]">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label for='name'>To date</label>
									<input type='date' class='form-control' name="availability_product[1][to_date]">
								</div>
							</div>
						</div>
					</div>
					<div class="col-md-2 date-range3" style="display: none;">
						<div class="form-group">
							<label class="">Qty</label>
							<input type="number" name="availability_product[1][qty]" value="" class="form-control">
						</div>
					</div>
					<!-- <div class="col-md-2 date-range4">
						<div class="form-group sloat-data">
							<label class="">Select Time Sloat</label>
							<select class="form-control time-sloats select2" name="availability_product[1][sloat][]" multiple>
							</select>
						</div>
					</div> -->
					<!-- <div class="col-md-2 kkk">
						<div class="form-group">
							<button type="button" class="btn btn-sm btn-default btn btn-success btn-clr somebutton1" id=""><i class="fa fa-minus"></i></button>
						</div>
					</div> -->
				</div>
				@endif
			</div>
		</div>

        <!-- //multiple -->
        <div class="row">
			<div class="col-md-12">
				<div class="row">
					<div class="col-md-6">
						<label class="form-label">Add Vacation</label>
					</div>
					<div class="col-md-6">
						<button type="button" class="btn btn-sm btn-default btn btn-success float-right btn-clr" id="somebutton"><i class="fa fa-plus"></i></button>
					</div>
				</div>
			</div>
			<div class="col-md-12 append-avail-data">
				@if(isset($availability_product) && count($availability_product) > 0)
				@php
				$i = 1
				@endphp
				@foreach($availability_product as $avail_product)
				@if($i ==1)
				<?php $inew = ""; ?>
				@else
				<?php $inew = $i; ?>
				@endif
				<div class="row rowdelet row-{{$i}}" data-row-id="{{$i}}">
					<div class="col-md-2 checkbox-margin">
						<label class="switch">
							<input type="radio" id="check" name="availability_product[{{$i}}][group1]" onclick='muktipleonclick(".date-range{{$inew}}1",".date-range{{$inew}}2",".date-range{{$inew}}3",this)' value="multipleDate" {{isset($avail_product->type) && ($avail_product->type == "multipleDate") ? 'checked' : ''}}>
							<span class="slider round"></span>
						</label>
						<label for="scales"> Single Date</label>
					</div>
					<div class="col-md-2 checkbox-margin">
						<label class="switch">
							<input type="radio" id="date-range" name="availability_product[{{$i}}][group1]" onclick='muktipleonclick(".date-range{{$inew}}1",".date-range{{$inew}}2",".date-range{{$inew}}3",this)' value="mulipleRange" {{isset($avail_product->type) && ($avail_product->type == "mulipleRange") ? 'checked' : ''}}>
							<span class="slider round"></span>
						</label>
						<label for="scales">Date Range</label>
					</div>
					<div class="col-md-4 date-range{{$i}}1" style=" <?php echo isset($avail_product->type) && ($avail_product->type == 'date') ? 'display: block;' : 'display: none;'; ?> ">
						<div class="form-group">
							<label for='name'>Date</label>
							<input type='date' class='form-control' name="availability_product[{{$i}}][single_date]" value="{{isset($avail_product->from_date) ? $avail_product->from_date : ''}}">
						</div>
					</div>
					<div class="col-md-4 date-range{{$i}}2" style=" <?php echo isset($avail_product->type) && ($avail_product->type == 'range') ? 'display: block;' : 'display: none;'; ?>">
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label for='name'>From date</label>
									<input type='date' class='form-control' name="availability_product[{{$i}}][from_date]" value="{{!empty($avail_product->from_date) ? $avail_product->from_date : ''}}">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label for='name'>To date</label>
									<input type='date' class='form-control' name="availability_product[{{$i}}][to_date]" value="{{!empty($avail_product->to_date) ? $avail_product->to_date : ''}}">
								</div>
							</div>
						</div>
					</div>
					<div class="col-md-2 date-range{{$i}}3">
						<div class="form-group">
							<label class="">Qty</label>
							<input type="number" name="availability_product[{{$i}}][qty]" value="{{!empty($avail_product->qty) ? $avail_product->qty : ''}}" class="form-control">
						</div>
					</div>
					<!-- <div class="col-md-2 date-range{{$i}}4">
						<div class="form-group sloat-data">
							<label class="">Select Time Sloat </label>
							<select class="form-control time-sloats select2" name="availability_product[{{$i}}][sloat][]" multiple>
								@if(count($ServiceTimeSloat) > 0)
								@foreach($ServiceTimeSloat as $val)
								<option value="{{$val->time_sloat}},{{$val->time_sloat_end}}" selected>{{$val->time_sloat}}-{{$val->time_sloat_end}}</option>
								@endforeach
								@endif
							</select>
						</div>
					</div> -->
					<div class="col-md-2 kkk">
						<div class="form-group">
							<button type="button" class="btn btn-sm btn-default btn btn-success btn-clr somebutton1" id=""><i class="fa fa-minus" onclick="removesec('{{$i}}')"></i></button>
						</div>
					</div>
				</div>
				@php
				$i++
				@endphp
				@endforeach
				@else
				<div class="row rowdelet row-1">
					<div class="col-md-1 ">
						<label class="switch">
							<input type="radio" id="check" name="availability_product[1][group1]" onclick='muktipleonclick(".date-range1",".date-range2",".date-range3",this)' value="date">
							<span class="slider round"></span>
						</label>
						<label for="scales"> Single Date</label>
					</div>
					<div class="col-md-1 ">
						<label class="switch">
							<input type="radio" id="date-range" name="availability_product[1][group1]" onclick='muktipleonclick(".date-range1",".date-range2",".date-range3",this)' value="range">
							<span class="slider round"></span>
						</label>
						<label for="scales">Date Range</label>
					</div>
					<div class="col-md-4 date-range1" style="display: none;">
						<div class="form-group">
							<label for='name'>Date</label>
							<input type='date' class='form-control' name="availability_product[1][single_date]">
						</div>
					</div>
					<div class="col-md-4 date-range2" style="display: none;">
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label for='name'>From date</label>
									<input type='date' class='form-control' name="availability_product[1][from_date]">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label for='name'>To date</label>
									<input type='date' class='form-control' name="availability_product[1][to_date]">
								</div>
							</div>
						</div>
					</div>
					<div class="col-md-2 date-range3" style="display: none;">
						<div class="form-group">
							<label class="">Qty</label>
							<input type="number" name="availability_product[1][qty]" value="" class="form-control">
						</div>
					</div>
					<!-- <div class="col-md-2 date-range4">
						<div class="form-group sloat-data">
							<label class="">Select Time Sloat</label>
							<select class="form-control time-sloats select2" name="availability_product[1][sloat][]" multiple>
							</select>
						</div>
					</div> -->
					<div class="col-md-2 kkk">
						<div class="form-group">
							<button type="button" class="btn btn-sm btn-default btn btn-success btn-clr somebutton1" id=""><i class="fa fa-minus"></i></button>
						</div>
					</div>
				</div>
				@endif
			</div>
		</div>
                <a class="btn btn-primary mt-3 mr-3 prevButton align-left float-left" value="booking-product">Previous</a>
                <a class="btn btn-primary mt-3 nextButton align-right float-right " value="booking-product">Next</a>
                <a class="btn btn-danger mt-3 mr-3 skipButton align-right float-right " value="booking-product">Skip</a>
	</div>
                <div class="bookabeltime" style="display:none;">
                    <label class="form-check-label text-muted"><h4>Store Timing</h4></label>
                    <div class="row">
                        <div class="form-group col-md-3">
                            <label class="form-check-label text-muted">Store Timing</label>
                        </div>
                        <div class="form-group col-md-2 text-muted">Open Time</div>
                        <div class="form-group col-md-2 text-muted">Closing Time</div>
                        <div class="form-group col-md-2 text-muted">Start Break Time</div>
                        <div class="form-group col-md-2 text-muted">End Break Time</div>
                    </div> 
                    <div class="form-group">
                        {{-- @if(count($vendor_availability)>0)
                            @foreach($vendor_availability as $value)
                                <input type="hidden" name="vendor_available_id[]" value="{{ $value->id }}">

                                <div class="row">
                                    <div class="form-group col-md-3">
                                        <div class="form-check">
                                            <label class="form-check-label text-muted">
                                                <input class="form-check-input" type="checkbox" name="weekday[{{$value->week_day}}]"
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
                        @else --}}
                            @for($i=1; $i<=7; $i++) 
                                <div class="row">
                                    <div class="form-group col-md-3">
                                        <div class="form-check">
                                            <label class="form-check-label text-muted">
                                                <input class="form-check-input" type="checkbox" name="weekday[{{$i}}]"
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
                                        <input type="time" name="end_break_time[{{$i}}]" class="form-control" value="17:00">
                                    </div>
                                </div>
                            @endfor
                        {{-- @endif --}}
                        <a class="btn btn-primary mt-3 nextButton align-right float-right" value="bookabeltime">Next</a>
                        <a class="btn btn-primary mt-3 mr-3 prevButton align-left float-left" value="bookabeltime">Previous</a>
                    </div>
                </div>


                    <div class="bookableduration" style="display:none;">
                            <label class="form-label">Service Time</label>
                            <div class="row">
                                <div class="col-md-3">
                                    <label class="form-label">Start Time</label>
                                    <input type="time" name="service_start_time" value="{{isset($product) ? $product->service_start_time : '' }}" class='form-control' id="service-start">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">End Time</label>
                                    <input type="time" name="service_end_time" value="{{isset($product) ? $product->service_end_time : '' }}" class='form-control' id="service-end">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Service Duration (minutes)</label>
                                    <input type="number" name="service_duration" value="{{isset($product) ? $product->service_duration : '' }}" class='form-control' id="interval">
                                </div>
                                <div class="col-md-2">
                                    <button type="button" class="btn btn-success create-sloat">Create Slot</button>
                                </div>
                            </div>
                    <a class="btn btn-primary mt-3 mr-3 prevButton align-left float-left" value="bookableduration">Previous</a>
                    <a class="btn btn-primary mt-3 nextButton align-right float-right" value="bookableduration">Next</a>
                </div>


                <div class="appointementOptional" style="display:none">
                    <label class="form-label">Optional Details</label>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Location</label>
                                <input type="text" class="form-control" name="bookable_product_location"
                                    placeholder="Location"
                                    value="{{isset($product) ? $product->bookable_product_location : '' }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Host Name</label>
                                <input type="text" class="form-control" name="appointement_host_name" placeholder="Host Name"
                                    value="{{(isset($product) && $product->booking_product_type=='appointment') ? $product->host_name : '' }}">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Program Name </label>
                                <input type="text" class="form-control" name="program_name" placeholder="Program Name"
                                    value="{{(isset($product) && $product->booking_product_type=='appointment') ? $product->program_name : '' }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Program Goal </label>
                                <input type="text" class="form-control" name="program_goal" placeholder="Program Goal"
                                    value="{{(isset($product) && $product->booking_product_type=='appointment') ? $product->program_goal : '' }}">
                            </div>
                        </div>
                    </div>
                        <div class="row form-group">
                            <label for="xy" class="form-label">Program Description</label><br>
                            <textarea id=""  class="form-control ckeditor" name="program_desc">{{(isset($product) && $product->booking_product_type=='appointment') ? $product->program_desc : '' }}</textarea>
                        </div>
                      
                    <a class="btn btn-primary mt-3 mr-3 prevButton align-left float-left" value="appointementOptional">Previous</a>
                    <a class="btn btn-primary mt-3 nextButton align-right float-right" value="appointementOptional">Next</a>
                </div>

              

                <div class="elgibalCustomer" style="display:none">
                    <label class="form-label">Optional Details</label>
                    <label class="form-label">Age Range</label>
                        <div class="row">
                            <div class=" form-group col-md-6">
                                <label for="startAge">Minimum Age:</label>
                                <input type="number" name="eligible_min_age" class="form-control" min="1"  placeholder="Minimum Age"
                                value="{{(isset($product) && $product->booking_product_type=='appointment') ? $product->eligible_min_age : ''}}">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="endAge">Maximum Age:</label>
                                <input type="number" name="eligible_max_age" class="form-control" min="1" placeholder="Maximum Age"
                                value="{{(isset($product) && $product->booking_product_type=='appointment') ? $product->eligible_max_age : ''}}">
                            </div>
                           
                        </div>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label class="form-label">This Program is for</label>
                            <select name="eligible_gender" class="form-control select2" id="" multiple>
                                <option value="" >Program For</option>
                                <option value="male" {{(isset($product) && $product->booking_product_type=='appointment' && $product->eligible_gender =='male' ) ? 'selected' : ''}} > Male only</option>
                                <option value="female" {{(isset($product) && $product->booking_product_type=='appointment') && $product->eligible_gender =='female' ? 'selected' : ''}}> Female only</option>
                                <option value="both" {{(isset($product) && $product->booking_product_type=='appointment') && $product->eligible_gender =='both'? 'selected' : ''}}> Both</option>
                            </select>
                                    <!-- Plastic</option> -->
                        </div>
                    </div>
                    <a class="btn btn-primary mt-3 mr-3 prevButton align-left float-left" value="elgibalCustomer">Previous</a>
                    <!-- <a class="btn btn-primary mt-3 nextButton align-right float-right" value="elgibalCustomer">Next</a> -->
                </div>

                <!-- monthly and yearly -->

            <div class="monthlyDate" style="display:none;">
                <div class="row">
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label">Dates Range</label>
                            </div>
                            <!-- <div class="col-md-6">
                                <button type="button" class="btn btn-sm btn-default btn btn-success float-right btn-clr" id="somebutton"><i class="fa fa-plus"></i></button>
                            </div> -->
                        </div>
                    </div>
                    <div class="col-md-12 append-avail-data">
                        @if(isset($availability_product) && count($availability_product) > 0)
                        @php
                        $i = 1
                        @endphp
                        @foreach($availability_product as $avail_product)
                        @if($i ==1)
                        <?php $inew = ""; ?>
                        @else
                        <?php $inew = $i; ?>
                        @endif
                        <div class="row rowdelet row-{{$i}}" data-row-id="{{$i}}">
                            <div class="col-md-2 checkbox-margin">
                                <label class="switch">
                                    <input type="radio" id="check" name="availability_product[{{$i}}][group1]"  value="date" {{isset($avail_product->type) && ($avail_product->type == "date") ? 'checked' : ''}}>
                                    <span class="slider round"></span>
                                </label>
                                <label for="scales"> Single Date</label>
                            </div>
                            <div class="col-md-2 checkbox-margin">
                                <label class="switch">
                                    <input type="radio" id="date-range" name="availability_product[{{$i}}][group1]" value="range" {{isset($avail_product->type) && ($avail_product->type == "range") ? 'checked' : ''}}>
                                    <span class="slider round"></span>
                                </label>
                                <label for="scales">Date Range</label>
                            </div>
                            <div class="col-md-4 date-range{{$i}}1" style=" <?php echo isset($avail_product->type) && ($avail_product->type == 'date') ? 'display: block;' : 'display: none;'; ?> ">
                                <div class="form-group">
                                    <label for='name'>Date</label>
                                    <input type='date' class='form-control' name="availability_product[{{$i}}][single_date]" value="{{isset($avail_product->from_date) ? $avail_product->from_date : ''}}">
                                </div>
                            </div>
                            <div class="col-md-4 date-range{{$i}}2" style=" <?php echo isset($avail_product->type) && ($avail_product->type == 'range') ? 'display: block;' : 'display: none;'; ?>">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for='name'>From date</label>
                                            <input type='date' class='form-control' name="availability_product[{{$i}}][from_date]" value="{{!empty($avail_product->from_date) ? $avail_product->from_date : ''}}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for='name'>To date</label>
                                            <input type='date' class='form-control' name="availability_product[{{$i}}][to_date]" value="{{!empty($avail_product->to_date) ? $avail_product->to_date : ''}}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2 date-range{{$i}}3">
                                <div class="form-group">
                                    <label class="">Qty</label>
                                    <input type="number" name="availability_product[{{$i}}][qty]" value="{{!empty($avail_product->qty) ? $avail_product->qty : ''}}" class="form-control">
                                </div>
                            </div>
                            <!-- <div class="col-md-2 date-range{{$i}}4">
                                <div class="form-group sloat-data">
                                    <label class="">Select Time Sloat </label>
                                    <select class="form-control time-sloats select2" name="availability_product[{{$i}}][sloat][]" multiple>
                                        @if(count($ServiceTimeSloat) > 0)
                                        @foreach($ServiceTimeSloat as $val)
                                        <option value="{{$val->time_sloat}},{{$val->time_sloat_end}}" selected>{{$val->time_sloat}}-{{$val->time_sloat_end}}</option>
                                        @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div> -->
                            <!-- <div class="col-md-2 kkk">
                                <div class="form-group">
                                    <button type="button" class="btn btn-sm btn-default btn btn-success btn-clr somebutton1" id=""><i class="fa fa-minus" onclick="removesec('{{$i}}')"></i></button>
                                </div>
                            </div> -->
                        </div>
                        @php
                        $i++
                        @endphp
                        @endforeach
                        @else
                        <div class="row rowdelet row-1">
                            <div class="col-md-1 checkbox-margin">
                                <label class="switch">
                                    <input type="radio" id="check" name="availability_product[1][group1]" onclick='showmoreonclick(".date-range1",".date-range2",".date-range3",this)' value="date">
                                    <span class="slider round"></span>
                                </label>
                                <label for="scales"> Single Date</label>
                            </div>
                            <div class="col-md-1 checkbox-margin">
                                <label class="switch">
                                    <input type="radio" id="date-range" name="availability_product[1][group1]" onclick='showmoreonclick(".date-range1",".date-range2",".date-range3",this)' value="range">
                                    <span class="slider round"></span>
                                </label>
                                <label for="scales">Date Range</label>
                            </div>
                            <div class="col-md-4 date-range1" style="display: none;">
                                <div class="form-group">
                                    <label for='name'>Date</label>
                                    <input type='date' class='form-control' name="availability_product[1][single_date]">
                                </div>
                            </div>
                            <div class="col-md-4 date-range2" style="display: none;">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for='name'>From date</label>
                                            <input type='date' class='form-control' name="availability_product[1][from_date]">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for='name'>To date</label>
                                            <input type='date' class='form-control' name="availability_product[1][to_date]">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2 date-range3" style="display: none;">
                                <div class="form-group">
                                    <label class="">Qty</label>
                                    <input type="number" name="availability_product[1][qty]" value="" class="form-control">
                                </div>
                            </div>
                            <!-- <div class="col-md-2 date-range4">
                                <div class="form-group sloat-data">
                                    <label class="">Select Time Sloat</label>
                                    <select class="form-control time-sloats select2" name="availability_product[1][sloat][]" multiple>
                                    </select>
                                </div>
                            </div> -->
                            <!-- <div class="col-md-2 kkk">
                                <div class="form-group">
                                    <button type="button" class="btn btn-sm btn-default btn btn-success btn-clr somebutton1" id=""><i class="fa fa-minus"></i></button>
                                </div>
                            </div> -->
                        </div>
                        @endif
                    </div>
		        </div>

                <input type="hidden" value="5" name="form_no">
                <input type="hidden" name="user_id">
    
                <input type="hidden" name="isTimeUpdate" value="yes">
                <div class="col-md-12">
                    <h4 class="mt-5">Store Timing</h4>
                </div>
                   
                <div class="form-group">
                    @if(isset($vendor_availability) && (count($vendor_availability)>0))
                    @foreach($vendor_availability as $value)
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
                    </div>
                    @endforeach
                    @else
                    @for($i=1; $i<=7; $i++) 
                    <div class="row">
                        <div class="form-group col-md-3">
                            <div class="form-check">
                                <label class="form-check-label text-muted">
                                    <input class="form-check-input " type="checkbox" name="weekday[{{$i}}]"
                                        {{ old('weekday[$i]') ? 'checked' : '' }} value="1"> {{ $week_arr[$i] }}
                                </label>
                            </div>
                        </div>
                    </div>
                    @endfor
                    @endif
            </div>
                <a class="btn btn-primary mt-3 mr-3 prevButton align-left float-left" value="monthlyDate">Previous</a>
                <a class="btn btn-primary mt-3 nextButton align-right float-right" value="monthlyDate">Next</a>
            </div>

            <div class="monthDuration" style="display: none;">
                <label class="form-label"><h4>Duration and Spots</h4>   </label>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Start Time</label>
                                <input type="time" name="month_service_start_time" value="{{(isset($product) && $product->booking_product_type=='appointment') ? $product->service_start_time : '' }}" class='form-control' id="service-start">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Spots</label>
                            <input type="number" name="spot" min="1" value="" class='form-control' >
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Service Duration (minutes)</label>
                                <input type="number" name="service_duration" value="{{(isset($product) && $product->booking_product_type=='appointment') ? $product->service_duration : '' }}" class='form-control' id="interval">
                            </div>
                        </div>
                        
                   
                </div>
                <a class="btn btn-primary mt-3 mr-3 prevButton align-left float-left" value="monthDuration">Previous</a>
                <a class="btn btn-primary mt-3 nextButton align-right float-right" value="monthDuration">Next</a>
            </div>

                <div class="monthlySponsor" style="display:none">
                    <label class="form-label">Optional Details</label>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label class="form-label">Select Sponsor</label>
                            <select name="attribute" class="form-control select2" id="" multiple>
                                <option value="" >Select Sponsor</option>
                                <option value=""> </option>
                            </select>
                        </div>
                    </div>
                    <a class="btn btn-primary mt-3 mr-3 prevButton align-left float-left" value="monthlySponsor">Previous</a>
                    <a class="btn btn-primary mt-3 nextButton align-right float-right" value="monthlySponsor">Next</a>
                </div>

                <div class="monthlyOptional" style="display:none;">
                    <label class="form-label">Optional Details</label>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Location</label>
                                <input type="text" class="form-control" name="monthly_bookable_product_location"
                                    placeholder="Location"
                                    value="{{(isset($product) && $product->booking_product_type=='monthly_program') ? $product->bookable_product_location : '' }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="monthly_seminar_full_refund" value="1" >
                                <label class="form-check-label mt-4" for="refund">I will set it the location later.
                                I agree to that a full refund will be mandatory in case if the customer request a refund because of the missing information.  </label>
                            </div>
                        </div>
                     
                    </div>
                    <div class="row">
                           <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Host Name</label>
                                <input type="text" class="form-control" name="monthly_host_name" placeholder="Host Name"
                                    value="{{(isset($product) && $product->booking_product_type=='monthly_program') ? $product->host_name : '' }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Program Name </label>
                                <input type="text" class="form-control" name="monthly_program_name" placeholder="Program Name"
                                    value="{{(isset($product) && $product->booking_product_type=='monthly_program') ? $product->program_name : '' }}">
                            </div>
                        </div>
                       
                    </div>
                    <div class="row form-group">
                        <label for="xy" class="form-label">Program Description</label><br>
                        <textarea id=""  class="form-control ckeditor" name="monthly_program_desc">{{(isset($product)&& $product->booking_product_type =='monthly_program') ? $product->program_desc : ''}}</textarea>
                    </div>
                      
                    <a class="btn btn-primary mt-3 mr-3 prevButton align-left float-left" value="monthlyOptional">Previous</a>
                    <a class="btn btn-primary mt-3 nextButton align-right float-right" value="monthlyOptional">Next</a>
                </div>
                       
                <div class="monthlyElgibalCustomer" style="display:none">
                    <label class="form-label">Optional Details</label>
                    <label class="form-label">Age Range</label>
                        <div class="row">
                            <div class=" form-group col-md-6">
                                <label for="startAge">Minimum Age:</label>
                                <input type="number" name="monthly_min_age" class="form-control" min="1"  placeholder="Minimum Age"
                                value="{{(isset($product) && $product->booking_product_type=='monthly_program') ? $product->eligible_min_age : ''}}">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="endAge">Maximum Age:</label>
                                <input type="number" name="monthly_max_age" class="form-control" min="1" placeholder="Maximum Age"
                                value="{{(isset($product) && $product->booking_product_type=='monthly_program') ? $product->eligible_max_age : ''}}">
                            </div>
                           
                        </div>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label class="form-label">This Program is for</label>
                            <select name="monthly_eligible_gender" class="form-control select2" id="" >
                                <option value="" >Program For</option>
                                <option value="male" {{isset($product) && $product->eligible_gender =='male' ? 'selected' : ''}} > Male only</option>
                                <option value="female" {{isset($product) && $product->eligible_gender =='female' ? 'selected' : ''}}> Female only</option>
                                <option value="both" {{isset($product) && $product->eligible_gender =='both' ? 'selected' : ''}}> Both</option>
                            </select>
                        </div>
                    </div>
                    <a class="btn btn-primary mt-3 mr-3 prevButton align-left float-left" value="monthlyElgibalCustomer">Previous</a>
                </div>
                    
                <!-- tour and travel start -->

            <div class="tourTravel" style="display:none;">
                <div class="row">
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label">Dates Range</label>
                            </div>
                           
                        </div>
                    </div>
                    <div class="col-md-12 append-avail-data">
                        @if(isset($availability_product) && count($availability_product) > 0)
                        @php
                        $i = 1
                        @endphp
                        @foreach($availability_product as $avail_product)
                        @if($i ==1)
                        <?php $inew = ""; ?>
                        @else
                        <?php $inew = $i; ?>
                        @endif
                        <div class="row rowdelet row-{{$i}}" data-row-id="{{$i}}">
                            <div class="col-md-2 checkbox-margin">
                                <label class="switch">
                                    <input type="radio" id="check" name="availability_product[{{$i}}][group1]"  value="date" {{isset($avail_product->type) && ($avail_product->type == "date") ? 'checked' : ''}}>
                                    <span class="slider round"></span>
                                </label>
                                <label for="scales"> Single Date</label>
                            </div>
                            <div class="col-md-2 checkbox-margin">
                                <label class="switch">
                                    <input type="radio" id="date-range" name="availability_product[{{$i}}][group1]" value="range" {{isset($avail_product->type) && ($avail_product->type == "range") ? 'checked' : ''}}>
                                    <span class="slider round"></span>
                                </label>
                                <label for="scales">Date Range</label>
                            </div>
                            <div class="col-md-4 date-range{{$i}}1" style=" <?php echo isset($avail_product->type) && ($avail_product->type == 'date') ? 'display: block;' : 'display: none;'; ?> ">
                                <div class="form-group">
                                    <label for='name'>Date</label>
                                    <input type='date' class='form-control' name="availability_product[{{$i}}][single_date]" value="{{isset($avail_product->from_date) ? $avail_product->from_date : ''}}">
                                </div>
                            </div>
                            <div class="col-md-4 date-range{{$i}}2" style=" <?php echo isset($avail_product->type) && ($avail_product->type == 'range') ? 'display: block;' : 'display: none;'; ?>">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for='name'>From date</label>
                                            <input type='date' class='form-control' name="availability_product[{{$i}}][from_date]" value="{{!empty($avail_product->from_date) ? $avail_product->from_date : ''}}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for='name'>To date</label>
                                            <input type='date' class='form-control' name="availability_product[{{$i}}][to_date]" value="{{!empty($avail_product->to_date) ? $avail_product->to_date : ''}}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- <div class="col-md-2 date-range{{$i}}3">
                                <div class="form-group">
                                    <label class="">Qty</label>
                                    <input type="number" name="availability_product[{{$i}}][qty]" value="{{!empty($avail_product->qty) ? $avail_product->qty : ''}}" class="form-control">
                                </div>
                            </div> -->
                            <!-- <div class="col-md-2 date-range{{$i}}4">
                                <div class="form-group sloat-data">
                                    <label class="">Select Time Sloat </label>
                                    <select class="form-control time-sloats select2" name="availability_product[{{$i}}][sloat][]" multiple>
                                        @if(count($ServiceTimeSloat) > 0)
                                        @foreach($ServiceTimeSloat as $val)
                                        <option value="{{$val->time_sloat}},{{$val->time_sloat_end}}" selected>{{$val->time_sloat}}-{{$val->time_sloat_end}}</option>
                                        @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div> -->
                            <!-- <div class="col-md-2 kkk">
                                <div class="form-group">
                                    <button type="button" class="btn btn-sm btn-default btn btn-success btn-clr somebutton1" id=""><i class="fa fa-minus" onclick="removesec('{{$i}}')"></i></button>
                                </div>
                            </div> -->
                        </div>
                        @php
                        $i++
                        @endphp
                        @endforeach
                        @else
                        <div class="row rowdelet row-1">
                            <div class="col-md-1 checkbox-margin">
                                <label class="switch">
                                    <input type="radio" id="check" name="availability_product[1][group1]" onclick='showmoreonclick(".date-range1",".date-range2",".date-range3",this)' value="date">
                                    <span class="slider round"></span>
                                </label>
                                <label for="scales"> Single Date</label>
                            </div>
                            <div class="col-md-1 checkbox-margin">
                                <label class="switch">
                                    <input type="radio" id="date-range" name="availability_product[1][group1]" onclick='showmoreonclick(".date-range1",".date-range2",".date-range3",this)' value="range">
                                    <span class="slider round"></span>
                                </label>
                                <label for="scales">Date Range</label>
                            </div>
                            <div class="col-md-4 date-range1" style="display: none;">
                                <div class="form-group">
                                    <label for='name'>Date</label>
                                    <input type='date' class='form-control' name="availability_product[1][single_date]">
                                </div>
                            </div>
                            <div class="col-md-4 date-range2" style="display: none;">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for='name'>From date</label>
                                            <input type='date' class='form-control' name="availability_product[1][from_date]">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for='name'>To date</label>
                                            <input type='date' class='form-control' name="availability_product[1][to_date]">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- <div class="col-md-2 date-range3" style="display: none;">
                                <div class="form-group">
                                    <label class="">Qty</label>
                                    <input type="number" name="availability_product[1][qty]" value="" class="form-control">
                                </div>
                            </div> -->
                            <!-- <div class="col-md-2 date-range4">
                                <div class="form-group sloat-data">
                                    <label class="">Select Time Sloat</label>
                                    <select class="form-control time-sloats select2" name="availability_product[1][sloat][]" multiple>
                                    </select>
                                </div>
                            </div> -->
                            <!-- <div class="col-md-2 kkk">
                                <div class="form-group">
                                    <button type="button" class="btn btn-sm btn-default btn btn-success btn-clr somebutton1" id=""><i class="fa fa-minus"></i></button>
                                </div>
                            </div> -->
                        </div>
                        @endif
                    </div> 
                </div> 
                <label class="form-label">Places</label>
                <div class="row">
                    <div class="col-md-6">
                        <!-- <div class="form-group">
                            <label class="form-label">From Location</label>
                            <input type="text" name="" value="from_location" class="form-control">
                        </div> -->
                        <div class="form-group">
                            <label class="form-label">From Location</label>
                            <input type="text" name="from_location" value="{{(isset($product) && $product->booking_product_type=='tour_travel') ? $product->from_location : '' }}" class="form-control" id="fromLocation">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Extra Notes</label>
                            <input type="text" name="from_extra_notes"  class="form-control" value="{{(isset($product) && $product->booking_product_type=='tour_travel') ? $product->from_extra_notes : '' }}">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">To Location</label>
                            <input type="text" name="to_location" class="form-control"  id="toLocation" value="{{(isset($product) && $product->booking_product_type=='tour_travel') ? $product->to_location : '' }}">
                        </div>
                        <!-- <div class="form-group">
                            <label class="form-label">To Location</label>
                            <input type="text" name="" value="to_location" class="form-control">
                        </div> -->
                    </div>
                    
                    <div class="form-check form-check-inline">
                        <label>
                            <input type="checkbox"  class="form-check-input" id="sameAsAbove"/>Same as above:
                        </label>
                        <!-- <input class="form-check-input" type="checkbox"  value="1">
                        <label class="form-check-label" for="above">Same as Above</label> -->
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Extra Notes</label>
                            <input type="text" name="to_extra_notes" value="{{(isset($product) && $product->booking_product_type=='tour_travel') ? $product->to_extra_notes : '' }}" class="form-control">
                        </div>
                    </div>
                </div>
                <a class="btn btn-primary mt-3 mr-3 prevButton align-left float-left" value="tourTravel">Previous</a>
                <a class="btn btn-primary mt-3 nextButton align-right float-right" value="tourTravel">Next</a>
            </div>

            <div class="travelTiming" style="display:none;">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Start Time</label>
                                <input type="time" name="travel_service_start_time" value="{{(isset($product) && $product->booking_product_type=='tour_travel') ? $product->service_start_time : '' }}" class='form-control' id="service-start">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">At Location</label>
                                <input type="text" name="start_location" value="{{(isset($product) && $product->booking_product_type=='tour_travel') ? $product->start_location : '' }}" class='form-control'>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">End Time</label>
                                <input type="time" name="travel_service_end_time" value="{{(isset($product) && $product->booking_product_type=='tour_travel') ? $product->service_end_time : '' }}" class='form-control' id="service-end">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">At Location</label>
                                <input type="text" name="end_location" value="{{(isset($product) && $product->booking_product_type=='tour_travel') ? $product->end_location : '' }}" class='form-control'>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group ">
                                <label class="form-label">Extra Notes</label>
                                    <input type="text" name="timing_extra_notes" value="{{(isset($product) && $product->booking_product_type=='tour_travel') ? $product->timing_extra_notes : '' }}" class='form-control'>
                            </div>
                        </div>
                        <!-- <div class="col-md-6">
                            <div class="form-group ">
                                <label class="form-label">Spots</label>
                                <input type="number" name="service_spot" min="1" value="{{isset($product) ? $product->spot : '' }}" class='form-control' >
                            </div>
                        </div> -->
                    </div>
                <a class="btn btn-primary mt-3 mr-3 prevButton align-left float-left" value="travelTiming">Previous</a>
                <a class="btn btn-primary mt-3 nextButton align-right float-right" value="travelTiming">Next</a>
            </div>

                <div class="travelOptional" style="display:none">
                    <label class="form-label">Optional Details</label>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Location</label>
                                <input type="text" class="form-control" name="location"
                                    placeholder="Location"
                                    value="{{(isset($product) && $product->booking_product_type=='tour_travel') ? $product->location : '' }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Host Name</label>
                                <input type="text" class="form-control" name="travel_host_name" placeholder="Host Name"
                                    value="{{(isset($product) && $product->booking_product_type=='tour_travel') ? $product->host_name : '' }}">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Program Name </label>
                                <input type="text" class="form-control" name="travel_program_name" placeholder="Program Name"
                                    value="{{(isset($product) && $product->booking_product_type=='tour_travel') ? $product->program_name : '' }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Program Goal </label>
                                <input type="text" class="form-control" name="travel_program_goal" placeholder="Program Goal"
                                    value="{{(isset($product) && $product->booking_product_type=='tour_travel') ? $product->program_goal : '' }}">
                            </div>
                        </div>
                    </div>
                        <div class="row form-group">
                            <label for="xy" class="form-label">Program Description</label><br>
                            <textarea id=""  class="form-control ckeditor" name="travel_program_desc">{{(isset($product) && $product->booking_product_type=='tour_travel') ? $product->program_desc : '' }}</textarea>
                        </div>
                      
                    <a class="btn btn-primary mt-3 mr-3 prevButton align-left float-left" value="travelOptional">Previous</a>
                    <a class="btn btn-primary mt-3 nextButton align-right float-right" value="travelOptional">Next</a>
                </div>
                <div class="travelSponsor" style="display:none">
                    <label class="form-label">Optional Details</label>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label class="form-label">Select Sponsor</label>
                            <select name="attribute" class="form-control select2" id="" multiple>
                                <option value="" >Select Sponsor</option>
                                <option value=""> </option>
                            </select>
                        </div>
                    </div>
                    <a class="btn btn-primary mt-3 mr-3 prevButton align-left float-left" value="travelSponsor">Previous</a>
                    <a class="btn btn-primary mt-3 nextButton align-right float-right" value="travelSponsor">Next</a>
                </div>
                <div class="travelElgibalCustomer" style="display:none">
                    <label class="form-label">Optional Details</label>
                    <label class="form-label">Age Range</label>
                        <div class="row">
                            <!-- <div class=" form-group col-md-6">
                                <label for="startAge">Minimum Age:</label>
                                <input type="number" class="form-control" name = "travel_min_age"  min="1"  placeholder="Minimum Age"
                                value="{{isset($product) ? $product->eligible_min_age : ''}}">
                            </div> -->
                            <div class=" form-group col-md-6">
                                <label for="startAge">Minimum Age:</label>
                                <input type="number" name="travel_min_age" class="form-control" min=1  placeholder="Minimum Age"
                                value="{{(isset($product)&& $product->booking_product_type =='tour_travel') ? $product->eligible_min_age : ''}}">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="endAge">Maximum Age:</label>
                                <input type="number" name ="travel_max_age" class="form-control" min="1" placeholder="Maximum Age" 
                                value="{{(isset($product)&& $product->booking_product_type =='tour_travel') ? $product->eligible_max_age : ''}}">
                            </div>
                           
                        </div>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label class="form-label">This Program is for</label>
                            <select name="travel_eligible_gender" class="form-control select2" id="" >
                            <option value="" >Program For</option>
                                <option value="male" {{isset($product) && $product->eligible_gender =='male' ? 'selected' : ''}} > Male only</option>
                                <option value="female" {{isset($product) && $product->eligible_gender =='female' ? 'selected' : ''}}> Female only</option>
                                <option value="both" {{isset($product) && $product->eligible_gender =='both' ? 'selected' : ''}}> Both</option>
                            </select>
                        </div>
                    </div>
                    <a class="btn btn-primary mt-3 mr-3 prevButton align-left float-left" value="travelElgibalCustomer">Previous</a>
                </div>
            <!-- webinar start -->
            <div class="webinarDate" style="display:none;">
                <div class="row">
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label">Dates Range</label>
                            </div>
                            <!-- <div class="col-md-6">
                                <button type="button" class="btn btn-sm btn-default btn btn-success float-right btn-clr" id="somebutton"><i class="fa fa-plus"></i></button>
                            </div> -->
                        </div>
                    </div>
                    <div class="col-md-12 append-avail-data">
                        @if(isset($availability_product) && count($availability_product) > 0)
                        @php
                        $i = 1
                        @endphp
                        @foreach($availability_product as $avail_product)
                        @if($i ==1)
                        <?php $inew = ""; ?>
                        @else
                        <?php $inew = $i; ?>
                        @endif
                        <div class="row rowdelet row-{{$i}}" data-row-id="{{$i}}">
                            <div class="col-md-2 checkbox-margin">
                                <label class="switch">
                                    <input type="radio" id="check" name="availability_product[{{$i}}][group1]"  value="date" {{isset($avail_product->type) && ($avail_product->type == "date") ? 'checked' : ''}}>
                                    <span class="slider round"></span>
                                </label>
                                <label for="scales"> Single Date</label>
                            </div>
                            <div class="col-md-2 checkbox-margin">
                                <label class="switch">
                                    <input type="radio" id="date-range" name="availability_product[{{$i}}][group1]" value="range" {{isset($avail_product->type) && ($avail_product->type == "range") ? 'checked' : ''}}>
                                    <span class="slider round"></span>
                                </label>
                                <label for="scales">Date Range</label>
                            </div>
                            <div class="col-md-4 date-range{{$i}}1" style=" <?php echo isset($avail_product->type) && ($avail_product->type == 'date') ? 'display: block;' : 'display: none;'; ?> ">
                                <div class="form-group">
                                    <label for='name'>Date</label>
                                    <input type='date' class='form-control' name="availability_product[{{$i}}][single_date]" value="{{isset($avail_product->from_date) ? $avail_product->from_date : ''}}">
                                </div>
                            </div>
                            <div class="col-md-4 date-range{{$i}}2" style=" <?php echo isset($avail_product->type) && ($avail_product->type == 'range') ? 'display: block;' : 'display: none;'; ?>">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for='name'>From date</label>
                                            <input type='date' class='form-control' name="availability_product[{{$i}}][from_date]" value="{{!empty($avail_product->from_date) ? $avail_product->from_date : ''}}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for='name'>To date</label>
                                            <input type='date' class='form-control' name="availability_product[{{$i}}][to_date]" value="{{!empty($avail_product->to_date) ? $avail_product->to_date : ''}}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- <div class="col-md-2 date-range{{$i}}3">
                                <div class="form-group">
                                    <label class="">Qty</label>
                                    <input type="number" name="availability_product[{{$i}}][qty]" value="{{!empty($avail_product->qty) ? $avail_product->qty : ''}}" class="form-control">
                                </div>
                            </div> -->
                            <!-- <div class="col-md-2 date-range{{$i}}4">
                                <div class="form-group sloat-data">
                                    <label class="">Select Time Sloat </label>
                                    <select class="form-control time-sloats select2" name="availability_product[{{$i}}][sloat][]" multiple>
                                        @if(count($ServiceTimeSloat) > 0)
                                        @foreach($ServiceTimeSloat as $val)
                                        <option value="{{$val->time_sloat}},{{$val->time_sloat_end}}" selected>{{$val->time_sloat}}-{{$val->time_sloat_end}}</option>
                                        @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div> -->
                            <!-- <div class="col-md-2 kkk">
                                <div class="form-group">
                                    <button type="button" class="btn btn-sm btn-default btn btn-success btn-clr somebutton1" id=""><i class="fa fa-minus" onclick="removesec('{{$i}}')"></i></button>
                                </div>
                            </div> -->
                        </div>
                        @php
                        $i++
                        @endphp
                        @endforeach
                        @else
                        <div class="row rowdelet row-1">
                            <div class="col-md-1 checkbox-margin">
                                <label class="switch">
                                    <input type="radio" id="check" name="availability_product[1][group1]" onclick='showmoreonclick(".date-range1",".date-range2",".date-range3",this)' value="date">
                                    <span class="slider round"></span>
                                </label>
                                <label for="scales"> Single Date</label>
                            </div>
                            <div class="col-md-1 checkbox-margin">
                                <label class="switch">
                                    <input type="radio" id="date-range" name="availability_product[1][group1]" onclick='showmoreonclick(".date-range1",".date-range2",".date-range3",this)' value="range">
                                    <span class="slider round"></span>
                                </label>
                                <label for="scales">Date Range</label>
                            </div>
                            <div class="col-md-4 date-range1" style="display: none;">
                                <div class="form-group">
                                    <label for='name'>Date</label>
                                    <input type='date' class='form-control' name="availability_product[1][single_date]">
                                </div>
                            </div>
                            <div class="col-md-4 date-range2" style="display: none;">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for='name'>From date</label>
                                            <input type='date' class='form-control' name="availability_product[1][from_date]">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for='name'>To date</label>
                                            <input type='date' class='form-control' name="availability_product[1][to_date]">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- <div class="col-md-2 date-range3" style="display: none;">
                                <div class="form-group">
                                    <label class="">Qty</label>
                                    <input type="number" name="availability_product[1][qty]" value="" class="form-control">
                                </div>
                            </div> -->
                            <!-- <div class="col-md-2 date-range4">
                                <div class="form-group sloat-data">
                                    <label class="">Select Time Sloat</label>
                                    <select class="form-control time-sloats select2" name="availability_product[1][sloat][]" multiple>
                                    </select>
                                </div>
                            </div> -->
                            <!-- <div class="col-md-2 kkk">
                                <div class="form-group">
                                    <button type="button" class="btn btn-sm btn-default btn btn-success btn-clr somebutton1" id=""><i class="fa fa-minus"></i></button>
                                </div>
                            </div> -->
                        </div>
                        @endif
                    </div>

                    <!-- off days -->
                    <input type="hidden" value="5" name="form_no">
                <input type="hidden" name="user_id">
    
                <input type="hidden" name="isTimeUpdate" value="yes">
                <div class="col-md-12">
                    <h4 class="mt-5">Store Timing</h4>
                </div>
                   
                <div class="form-group">
                    @if(isset($vendor_availability) && (count($vendor_availability)>0))
                    @foreach($vendor_availability as $value)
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
                    </div>
                    @endforeach
                    @else
                    @for($i=1; $i<=7; $i++) 
                    <div class="row">
                        <div class="form-group col-md-3">
                            <div class="form-check">
                                <label class="form-check-label text-muted">
                                    <input class="form-check-input " type="checkbox" name="weekday[{{$i}}]"
                                        {{ old('weekday[$i]') ? 'checked' : '' }} value="1"> {{ $week_arr[$i] }}
                                </label>
                            </div>
                        </div>
                    </div>
                    @endfor
                    @endif
                </div>
                </div>
                    <a class="btn btn-primary mt-3 mr-3 prevButton align-left float-left" value="webinarDate">Previous</a>
                    <a class="btn btn-primary mt-3 nextButton align-right float-right" value="webinarDate">Next</a>
            </div>   
            
            <div class="webinarMeeting " style="display:none;">
                <label class="form-label">Webinar</label>
                <div class="row">
                    <div class="form-group col-md-6">
                        <label class="form-label">Webinar Metting Platform</label>
                        <select name="meeting_platform" class="form-control select2 pro_type  ">
                            <option value="">Select Platform </option>
                            <option value="zoom" {{ isset($product) && $product->meeting_platform == 'zoom' ? 'selected' : '' }}>
                                Zoom</option>
                            <option value="google_meet"{{ isset($product) && $product->meeting_platform == 'google_meet' ? 'selected' : '' }}>
                                Google Meet</option>

                        </select>
                        <!-- <b><span id="extraInformation" ></span></b> -->
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Spots</label>
                            <input type="number" name="webinar_spot" min="1" value="" class='form-control' >
                    </div>
                    
                </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Start Time</label>
                                <input type="time" name="webinar_service_start_time" value="{{(isset($product) && $product->booking_product_type=='webinar') ? $product->service_start_time : '' }}" class='form-control' id="service-start">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">End Time</label>
                                <input type="time" name="webinar_service_end_time" value="{{(isset($product) && $product->booking_product_type=='webinar') ? $product->service_end_time : '' }}" class='form-control' id="service-end">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group ">
                                <label class="form-label">Extra Notes</label>
                                    <input type="text" name="webinar_timing_extra_notes" value="{{(isset($product) && $product->booking_product_type=='webinar') ? $product->timing_extra_notes : '' }}" class='form-control'>
                            </div>
                        </div>
                    </div>
                    <label class="form-label">Add Different Timing For Specific Dates</label>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label class="form-label">Webinar Metting Platform</label>
                            <select name="webianr_timing_meeting_platform" class="form-control select2 pro_type  ">
                                <option value="">Select Platform </option>
                                <option value="zoom" {{ isset($product) && $product->meeting_platform == 'zoom' ? 'selected' : '' }}>
                                    Zoom</option>
                                <option value="google_meet"{{ isset($product) && $product->meeting_platform == 'google_meet' ? 'selected' : '' }}>
                                    Google Meet</option>

                            </select>
                            <!-- <b><span id="extraInformation" ></span></b> -->
                        </div>
                        <div class="col-md-6">
                            <div class="form-group ">
                                <label class="form-label">Extra Notes</label>
                                <input type="text" name="specific_webinar_extra_notes" value="{{(isset($product) && $product->booking_product_type=='webinar') ? $product->timing_extra_notes : '' }}" class='form-control'>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Start Time</label>
                                <input type="time" name="webinar_specific_service_start_time" value="{{(isset($product) && $product->booking_product_type=='webinar') ? $product->service_start_time : '' }}" class='form-control' id="service-start">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">End Time</label>
                                <input type="time" name="webinar_specific_service_end_time" value="{{(isset($product) && $product->booking_product_type=='webinar') ? $product->service_end_time : '' }}" class='form-control' id="service-end">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-6">
                                    <label class="form-label">Dates Range</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 append-avail-data">
                            @if(isset($availability_product) && count($availability_product) > 0)
                            @php
                            $i = 1
                            @endphp
                            @foreach($availability_product as $avail_product)
                            @if($i ==1)
                            <?php $inew = ""; ?>
                            @else
                            <?php $inew = $i; ?>
                            @endif
                            <div class="row rowdelet row-{{$i}}" data-row-id="{{$i}}">
                                <!-- <div class="col-md-2 checkbox-margin">
                                    <label class="switch">
                                        <input type="radio" id="check" name="availability_product[{{$i}}][group1]"  value="date" {{isset($avail_product->type) && ($avail_product->type == "date") ? 'checked' : ''}}>
                                        <span class="slider round"></span>
                                    </label>
                                    <label for="scales"> Single Date</label>
                                </div> -->
                                <div class="col-md-2 checkbox-margin">
                                    <label class="switch">
                                        <input type="radio" id="date-range" name="availability_product[{{$i}}][group1]" value="range" {{isset($avail_product->type) && ($avail_product->type == "range") ? 'checked' : ''}}>
                                        <span class="slider round"></span>
                                    </label>
                                    <label for="scales">Date Range</label>
                                </div>
                                <div class="col-md-4 date-range{{$i}}1" style=" <?php echo isset($avail_product->type) && ($avail_product->type == 'date') ? 'display: block;' : 'display: none;'; ?> ">
                                    <div class="form-group">
                                        <label for='name'>Date</label>
                                        <input type='date' class='form-control' name="availability_product[{{$i}}][single_date]" value="{{isset($avail_product->from_date) ? $avail_product->from_date : ''}}">
                                    </div>
                                </div>
                                <div class="col-md-4 date-range{{$i}}2" style=" <?php echo isset($avail_product->type) && ($avail_product->type == 'range') ? 'display: block;' : 'display: none;'; ?>">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for='name'>From date</label>
                                                <input type='date' class='form-control' name="availability_product[{{$i}}][from_date]" value="{{!empty($avail_product->from_date) ? $avail_product->from_date : ''}}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for='name'>To date</label>
                                                <input type='date' class='form-control' name="availability_product[{{$i}}][to_date]" value="{{!empty($avail_product->to_date) ? $avail_product->to_date : ''}}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                            
                            </div>
                            @php
                            $i++
                            @endphp
                            @endforeach
                            @else
                            <div class="row rowdelet row-1">
                                
                                <div class="col-md-1 checkbox-margin">
                                    <label class="switch">
                                        <input type="radio" id="date-range" name="availability_product[1][group1]" onclick='showmoreonclick(".date-range1",".date-range2",".date-range3",this)' value="range">
                                        <span class="slider round"></span>
                                    </label>
                                    <label for="scales">Date Range</label>
                                </div>
                                <div class="col-md-4 date-range1" style="display: none;">
                                    <div class="form-group">
                                        <label for='name'>Date</label>
                                        <input type='date' class='form-control' name="availability_product[1][single_date]">
                                    </div>
                                </div>
                                <div class="col-md-4 date-range2" style="display: none;">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for='name'>From date</label>
                                                <input type='date' class='form-control' name="availability_product[1][from_date]">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for='name'>To date</label>
                                                <input type='date' class='form-control' name="availability_product[1][to_date]">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                            </div>
                            @endif
                        </div>
                    </div>
                <a class="btn btn-primary mt-3 mr-3 prevButton align-left float-left" value="webinarMeeting">Previous</a>
                <a class="btn btn-primary mt-3 nextButton align-right float-right" value="webinarMeeting">Next</a>
            </div>

                <div class="webinarOptional" style="display:none">
                    <label class="form-label">Optional Details</label>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Location</label>
                                <input type="text" class="form-control" name="webinar_bookable_product_location"
                                    placeholder="Location"
                                    value="{{(isset($product) && $product->booking_product_type=='webinar') ? $product->bookable_product_location : '' }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Host Name</label>
                                <input type="text" class="form-control" name="webinar_host_name" placeholder="Host Name"
                                    value="{{(isset($product) && $product->booking_product_type=='webinar') ? $product->host_name : ''}}">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Program Name </label>
                                <input type="text" class="form-control" name="webinar_program_name" placeholder="Program Name"
                                    value="{{(isset($product) && $product->booking_product_type=='webinar') ? $product->program_name : '' }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Program Goal </label>
                                <input type="text" class="form-control" name="webinar_program_goal" placeholder="Program Goal"
                                    value="{{(isset($product) && $product->booking_product_type=='webinar') ? $product->program_goal : '' }}">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Enter Webinar Link </label>
                                <input type="text" class="form-control" name="optional_link" placeholder="Enter Link"
                                    value="{{isset($product) ? $product->optional_link : '' }}">
                            </div>
                        </div>
                        <!-- <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Link will Sent via </label>
                                <input type="url" class="form-control" name="link_share_via" placeholder="Link will Sent via"
                                    value="{{isset($product) ? $product->link_share_via : '' }}">
                            </div>
                        </div> -->
                    </div>
                        <div class="row form-group">
                            <label for="description" class="form-label">Program Description</label><br>
                            <textarea id=""  class="form-control ckeditor" name="webinar_program_desc">{{(isset($product)&& $product->booking_product_type =='webinar') ? $product->program_desc : ''}}</textarea>
                        </div>
                      
                    <a class="btn btn-primary mt-3 mr-3 prevButton align-left float-left" value="webinarOptional">Previous</a>
                    <a class="btn btn-primary mt-3 nextButton align-right float-right" value="webinarOptional">Next</a>
                </div>

                <div class="webinarSponsor" style="display:none">
                    <label class="form-label">Optional Details</label>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label class="form-label">Select Sponsor</label>
                            <select name="attribute" class="form-control select2" id="" multiple>
                                <option value="" >Select Sponsor</option>
                                <option value=""> </option>
                            </select>
                        </div>
                    </div>
                    <a class="btn btn-primary mt-3 mr-3 prevButton align-left float-left" value="webinarSponsor">Previous</a>
                    <a class="btn btn-primary mt-3 nextButton align-right float-right" value="webinarSponsor">Next</a>
                </div>

                <div class="webinarElgibalCustomer" style="display:none">
                    <label class="form-label">Optional Details</label>
                    <label class="form-label">Age Range</label>
                        <div class="row">
                            <div class=" form-group col-md-6">
                                <label for="startAge">Minimum Age:</label>
                                <input type="number" name="webinar_min_age" class="form-control" min="1"  placeholder="Minimum Age" value="{{(isset($product)&& $product->booking_product_type =='webinar') ? $product->eligible_min_age : ''}}">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="endAge">Maximum Age:</label>
                                <input type="number" name="webinar_max_age" class="form-control" min="1" placeholder="Maximum Age"
                                value="{{(isset($product)&& $product->booking_product_type =='webinar') ? $product->eligible_max_age : ''}}">
                            </div>
                           
                        </div>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label class="form-label">This Program is for</label>
                            <select name="webinar_eligible_gender" class="form-control select2" id="" multiple>
                                <option value="" >Program For</option>
                                <option value="male" {{isset($product) && $product->eligible_gender =='male' ? 'selected' : ''}} > Male only</option>
                                <option value="female" {{isset($product) && $product->eligible_gender =='female' ? 'selected' : ''}}> Female only</option>
                                <option value="both" {{isset($product) && $product->eligible_gender =='both' ? 'selected' : ''}}> Both</option>
                            </select>
                        </div>
                    </div>
                    <a class="btn btn-primary mt-3 mr-3 prevButton align-left float-left" value="webinarElgibalCustomer">Previous</a>
                </div>
                <!-- //seminar -->
                <div class="seminarDate" style="display:none;">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-6">
                                    <label class="form-label">Dates Range</label>
                                </div>
                            
                            </div>
                        </div>
                        <div class="col-md-12 append-avail-data">
                            @if(isset($availability_product) && count($availability_product) > 0)
                            @php
                            $i = 1
                            @endphp
                            @foreach($availability_product as $avail_product)
                            @if($i ==1)
                            <?php $inew = ""; ?>
                            @else
                            <?php $inew = $i; ?>
                            @endif
                            <div class="row rowdelet row-{{$i}}" data-row-id="{{$i}}">
                                <div class="col-md-2 checkbox-margin">
                                    <label class="switch">
                                        <input type="radio" id="check" name="availability_product[{{$i}}][group1]"  value="date" {{isset($avail_product->type) && ($avail_product->type == "date") ? 'checked' : ''}}>
                                        <span class="slider round"></span>
                                    </label>
                                    <label for="scales"> Single Date</label>
                                </div>
                                <div class="col-md-2 checkbox-margin">
                                    <label class="switch">
                                        <input type="radio" id="date-range" name="availability_product[{{$i}}][group1]" value="range" {{isset($avail_product->type) && ($avail_product->type == "range") ? 'checked' : ''}}>
                                        <span class="slider round"></span>
                                    </label>
                                    <label for="scales">Date Range</label>
                                </div>
                                <div class="col-md-4 date-range{{$i}}1" style=" <?php echo isset($avail_product->type) && ($avail_product->type == 'date') ? 'display: block;' : 'display: none;'; ?> ">
                                    <div class="form-group">
                                        <label for='name'>Date</label>
                                        <input type='date' class='form-control' name="availability_product[{{$i}}][single_date]" value="{{isset($avail_product->from_date) ? $avail_product->from_date : ''}}">
                                    </div>
                                </div>
                                <div class="col-md-4 date-range{{$i}}2" style=" <?php echo isset($avail_product->type) && ($avail_product->type == 'range') ? 'display: block;' : 'display: none;'; ?>">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for='name'>From date</label>
                                                <input type='date' class='form-control' name="availability_product[{{$i}}][from_date]" value="{{!empty($avail_product->from_date) ? $avail_product->from_date : ''}}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for='name'>To date</label>
                                                <input type='date' class='form-control' name="availability_product[{{$i}}][to_date]" value="{{!empty($avail_product->to_date) ? $avail_product->to_date : ''}}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            
                            </div>
                            @php
                            $i++
                            @endphp
                            @endforeach
                            @else
                            <div class="row rowdelet row-1">
                                <div class="col-md-1 checkbox-margin">
                                    <label class="switch">
                                        <input type="radio" id="check" name="availability_product[1][group1]" onclick='showmoreonclick(".date-range1",".date-range2",".date-range3",this)' value="date">
                                        <span class="slider round"></span>
                                    </label>
                                    <label for="scales"> Single Date</label>
                                </div>
                                <div class="col-md-1 checkbox-margin">
                                    <label class="switch">
                                        <input type="radio" id="date-range" name="availability_product[1][group1]" onclick='showmoreonclick(".date-range1",".date-range2",".date-range3",this)' value="range">
                                        <span class="slider round"></span>
                                    </label>
                                    <label for="scales">Date Range</label>
                                </div>
                                <div class="col-md-4 date-range1" style="display: none;">
                                    <div class="form-group">
                                        <label for='name'>Date</label>
                                        <input type='date' class='form-control' name="availability_product[1][single_date]">
                                    </div>
                                </div>
                                <div class="col-md-4 date-range2" style="display: none;">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for='name'>From date</label>
                                                <input type='date' class='form-control' name="availability_product[1][from_date]">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for='name'>To date</label>
                                                <input type='date' class='form-control' name="availability_product[1][to_date]">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                        <!-- off days -->
                    <input type="hidden" value="5" name="form_no">
                    <input type="hidden" name="user_id">
    
                <input type="hidden" name="isTimeUpdate" value="yes">
                <div class="col-md-12">
                    <h4 class="mt-5">Store Timing</h4>
                </div>
                   
                <div class="form-group">
                    @if(isset($vendor_availability) && (count($vendor_availability)>0))
                    @foreach($vendor_availability as $value)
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
                    </div>
                    @endforeach
                    @else
                    @for($i=1; $i<=7; $i++) 
                    <div class="row">
                        <div class="form-group col-md-3">
                            <div class="form-check">
                                <label class="form-check-label text-muted">
                                    <input class="form-check-input " type="checkbox" name="weekday[{{$i}}]"
                                        {{ old('weekday[$i]') ? 'checked' : '' }} value="1"> {{ $week_arr[$i] }}
                                </label>
                            </div>
                        </div>
                    </div>
                    @endfor
                    @endif
                </div>
                </div>
                    <a class="btn btn-primary mt-3 mr-3 prevButton align-left float-left" value="seminarDate">Previous</a>
                    <a class="btn btn-primary mt-3 nextButton align-right float-right" value="seminarDate">Next</a>
                </div> 

                <div class="seminarMeeting " style="display:none;">
                    <label class="form-label">Seminars</label>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name ="seminar_full_refund" value="1">
                                <label class="form-check-label mt-4" for="refund">I will set it the location later.
                                I agree to that a full refund will be mandatory in case if the customer request a refund because of the missing information.  </label>
                            </div>
                        </div>
                            <!-- <div class="col-md-6">
                                <label class="form-label">Metting Location</label>
                                    <input type="text" name="seminar_bookable_product_location"  value="{{isset($product) ? $product->bookable_product_location : '' }}"  >
                            </div> -->
                        
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Start Time</label>
                                <input type="time" name="seminar_service_start_time" value="{{(isset($product) && $product->booking_product_type=='seminar') ? $product->service_start_time : '' }}" class='form-control' id="service-start">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">End Time</label>
                                <input type="time" name="seminar_service_end_time" value="{{(isset($product) && $product->booking_product_type=='seminar') ? $product->service_end_time : '' }}" class='form-control' id="service-end">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group ">
                                <label class="form-label">Extra Notes</label>
                                    <input type="text" name="seminar_timing_extra_notes" value="{{(isset($product) && $product->booking_product_type=='seminar') ? $product->timing_extra_notes : '' }}" class='form-control'>
                            </div>
                        </div>
                    </div>

                    <label class="form-label">Add Different Timing For Specific Days</label>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Start Time</label>
                                <input type="time" name="seminar_specific_service_start_time" value="{{(isset($product) && $product->booking_product_type=='seminar') ? $product->service_start_time : '' }}" class='form-control' id="service-start">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">End Time</label>
                                <input type="time" name="seminar_specific_service_end_time" value="{{(isset($product) && $product->booking_product_type=='seminar') ? $product->service_end_time : '' }}" class='form-control' id="service-end">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                                <div class="form-group ">
                                <label class="form-label">Extra Notes</label>
                                    <input type="text" name="seminar_specific_timing_extra_notes" value="{{(isset($product) && $product->booking_product_type=='seminar') ? $product->timing_extra_notes : '' }}" class='form-control'>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-6">
                                    <label class="form-label">Dates Range</label>
                                </div>
                            
                            </div>
                        </div>
                        <div class="col-md-12 append-avail-data">
                            @if(isset($availability_product) && count($availability_product) > 0)
                            @php
                            $i = 1
                            @endphp
                            @foreach($availability_product as $avail_product)
                            @if($i ==1)
                            <?php $inew = ""; ?>
                            @else
                            <?php $inew = $i; ?>
                            @endif
                            <div class="row rowdelet row-{{$i}}" data-row-id="{{$i}}">
                                <div class="col-md-2 checkbox-margin">
                                    <label class="switch">
                                        <input type="radio" id="check" name="availability_product[{{$i}}][group1]"  value="date" {{isset($avail_product->type) && ($avail_product->type == "date") ? 'checked' : ''}}>
                                        <span class="slider round"></span>
                                    </label>
                                    <label for="scales"> Single Date</label>
                                </div>
                                <div class="col-md-2 checkbox-margin">
                                    <label class="switch">
                                        <input type="radio" id="date-range" name="availability_product[{{$i}}][group1]" value="range" {{isset($avail_product->type) && ($avail_product->type == "range") ? 'checked' : ''}}>
                                        <span class="slider round"></span>
                                    </label>
                                    <label for="scales">Date Range</label>
                                </div>
                                <div class="col-md-4 date-range{{$i}}1" style=" <?php echo isset($avail_product->type) && ($avail_product->type == 'date') ? 'display: block;' : 'display: none;'; ?> ">
                                    <div class="form-group">
                                        <label for='name'>Date</label>
                                        <input type='date' class='form-control' name="availability_product[{{$i}}][single_date]" value="{{isset($avail_product->from_date) ? $avail_product->from_date : ''}}">
                                    </div>
                                </div>
                                <div class="col-md-4 date-range{{$i}}2" style=" <?php echo isset($avail_product->type) && ($avail_product->type == 'range') ? 'display: block;' : 'display: none;'; ?>">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for='name'>From date</label>
                                                <input type='date' class='form-control' name="availability_product[{{$i}}][from_date]" value="{{!empty($avail_product->from_date) ? $avail_product->from_date : ''}}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for='name'>To date</label>
                                                <input type='date' class='form-control' name="availability_product[{{$i}}][to_date]" value="{{!empty($avail_product->to_date) ? $avail_product->to_date : ''}}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            
                            </div>
                            @php
                            $i++
                            @endphp
                            @endforeach
                            @else
                            <div class="row rowdelet row-1">
                                <div class="col-md-1 checkbox-margin">
                                    <label class="switch">
                                        <input type="radio" id="check" name="availability_product[1][group1]" onclick='showmoreonclick(".date-range1",".date-range2",".date-range3",this)' value="date">
                                        <span class="slider round"></span>
                                    </label>
                                    <label for="scales"> Single Date</label>
                                </div>
                                <div class="col-md-1 checkbox-margin">
                                    <label class="switch">
                                        <input type="radio" id="date-range" name="availability_product[1][group1]" onclick='showmoreonclick(".date-range1",".date-range2",".date-range3",this)' value="range">
                                        <span class="slider round"></span>
                                    </label>
                                    <label for="scales">Date Range</label>
                                </div>
                                <div class="col-md-4 date-range1" style="display: none;">
                                    <div class="form-group">
                                        <label for='name'>Date</label>
                                        <input type='date' class='form-control' name="availability_product[1][single_date]">
                                    </div>
                                </div>
                                <div class="col-md-4 date-range2" style="display: none;">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for='name'>From date</label>
                                                <input type='date' class='form-control' name="availability_product[1][from_date]">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for='name'>To date</label>
                                                <input type='date' class='form-control' name="availability_product[1][to_date]">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                        
                    <a class="btn btn-primary mt-3 mr-3 prevButton align-left float-left" value="seminarMeeting">Previous</a>
                    <a class="btn btn-primary mt-3 nextButton align-right float-right" value="seminarMeeting">Next</a>
                </div>

                <div class="seminarOptional" style="display:none;">
                    <label class="form-label">Optional Details</label>
                    <div class="row">
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Host Name</label>
                                <input type="text" class="form-control" name="seminar_host_name" placeholder="Host Name"
                                    value="{{(isset($product)&& $product->booking_product_type =='seminar') ? $product->host_name : '' }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Program Name </label>
                                <input type="text" class="form-control" name="seminar_program_name" placeholder="Program Name"
                                    value="{{(isset($product)&& $product->booking_product_type =='seminar') ? $product->program_name : '' }}">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Program Goal </label>
                                <input type="text" class="form-control" name="seminar_program_goal" placeholder="Program Goal"
                                    value="{{(isset($product)&& $product->booking_product_type =='seminar') ? $product->program_goal : '' }}">
                            </div>
                        </div>
                    </div>
                   
                    <div class="row form-group">
                        <label for="xy" class="form-label">Program Description</label><br>
                        <textarea id=""  class="form-control ckeditor" name="seminar_program_desc" >{{(isset($product)&& $product->booking_product_type =='seminar') ? $product->program_desc : ''}}</textarea>
                    </div>
                      
                    <a class="btn btn-primary mt-3 mr-3 prevButton align-left float-left" value="seminarOptional">Previous</a>
                    <a class="btn btn-primary mt-3 nextButton align-right float-right" value="seminarOptional">Next</a>
                </div>

                <div class="seminarSponsor" style="display:none">
                    <label class="form-label">Optional Details</label>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label class="form-label">Select Sponsor</label>
                            <select name="product_sponsors_id" class="form-control select2" id="" multiple>
                                <option value="" >Select Sponsor</option>
                                <option value=""> </option>
                            </select>
                        </div>
                    </div>
                    <a class="btn btn-primary mt-3 mr-3 prevButton align-left float-left" value="seminarSponsor">Previous</a>
                    <a class="btn btn-primary mt-3 nextButton align-right float-right" value="seminarSponsor">Next</a>
                </div>

                <div class="seminarElgibalCustomer" style="display:none">
                    <label class="form-label">Optional Details</label>
                    <label class="form-label">Age Range</label>
                        <div class="row">
                            <div class=" form-group col-md-6">
                                <label for="startAge">Minimum Age:</label>
                                <input type="number" name="seminar_min_age" class="form-control" min=1  placeholder="Minimum Age"
                                value="{{(isset($product)&& $product->booking_product_type =='seminar') ? $product->eligible_min_age : ''}}">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="endAge">Maximum Age:</label>
                                <input type="number" name="seminar_max_age" class="form-control" min=1 placeholder="Maximum Age"
                                value="{{(isset($product)&& $product->booking_product_type =='seminar') ? $product->eligible_max_age : ''}}">
                            </div>
                           
                        </div>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label class="form-label">This Program is for</label>
                            <select name="seminar_eligible_gender" class="form-control select2" id="" multiple>
                                <option value="" >Program For</option>
                                <option value="male" {{isset($product) && $product->eligible_gender =='male' ? 'selected' : ''}} > Male only</option>
                                <option value="female" {{isset($product) && $product->eligible_gender =='female' ? 'selected' : ''}}> Female only</option>
                                <option value="both" {{isset($product) && $product->eligible_gender =='both' ? 'selected' : ''}}> Both</option>
                            </select>
                        </div>
                    </div>
                    <a class="btn btn-primary mt-3 mr-3 prevButton align-left float-left" value="seminarElgibalCustomer">Previous</a>
                </div>
<!-- 
            @if(Auth::user()->roles->first()->title == "Admin")
            <div class="col-md-3 mt-2">
                <label class="switch">
                    <input type="checkbox" id="featured" name="featured"
                        {{ isset($product) && ($product->featured == 1) ?  'checked' : '' }}>
                    <span class="slider round"></span>
                </label>
                <label for="scales">Featured</label>
            </div>
            @endif

            @if(Auth::user()->roles->first()->title == "Admin")
            <div class="col-md-3 mt-2">
                <label class="switch">
                    <input type="checkbox" id="new" name="new"
                        {{ isset($product) && ($product->new == 1) ?  'checked' : '' }}>
                    <span class="slider round"></span>
                </label>
                <label for="scales">New</label>
            </div>
            @endif -->
<!-- 
            @if(Auth::user()->roles->first()->title == "Admin")
            <div class="col-md-3 mt-2">
                <label class="switch">
                    <input type="checkbox" id="top" name="top_hundred"
                        {{ isset($product) && ($product->top_hunderd == 1) ?  'checked' : '' }}>
                    <span class="slider round"></span>
                </label>
                <label for="scales">Top 100</label>
            </div>
            @endif -->
<!-- 
            @if(Auth::user()->roles->first()->title == "Admin")
            <div class="col-md-3 mt-2">
                <label class="switch">
                    <input type="checkbox" id="limitedTimeDeal" name="limited_time_deal"
                        {{ isset($product) && ($product->limited_time_deal == 1) ?  'checked' : '' }}>
                    <span class="slider round"></span>
                </label>
                <label for="scales">Limited Time Deal</label>
            </div>
            @endif -->

            <div class="savebtn" style="display:none;">
                @if(isset($product->id))
                <button class="btn btn-success-light mt-3 " type="submit">Update</button>
                @else
                <button class="btn btn-success-light mt-3 " value="saveForm" type="submit">Save</button>
                @endif
            </div>

        </form>

    </div>
</div>




@endsection

@section('js')

<script src="//cdn.ckeditor.com/4.14.0/standard/ckeditor.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.min.js"></script>

<script src="{{ URL::asset('assets/plugins/bootstrap-daterangepicker/daterangepicker.js') }}"></script>

<script src="{{ URL::asset('assets/plugins/bootstrap-daterangepicker/moment.min.js') }}"></script>

<script src="{{ URL::asset('assets/plugins/multipleselect/multiple-select.js') }}"></script>

<script src="{{ URL::asset('assets/plugins/input-mask/jquery.maskedinput.js') }}"></script>

<script src="{{ URL::asset('assets/plugins/time-picker/jquery.timepicker.js') }}"></script>

<script src="{{ URL::asset('assets/plugins/multipleselect/multi-select.js') }}"></script>

<script src="{{ URL::asset('assets/plugins/fileuploads/js/fileupload.js') }}"></script>

<script src="{{ URL::asset('assets/plugins/fileuploads/js/file-upload.js') }}"></script>

<script src="{{ URL::asset('assets/plugins/summernote/summernote-bs4.js') }}"></script>

<script src="{{ URL::asset('assets/plugins/wysiwyag/jquery.richtext.js') }}"></script>

<script src="{{ URL::asset('assets/plugins/select2/select2.full.min.js') }}"></script>

<script src="{{ URL::asset('assets/plugins/time-picker/toggles.min.js') }}"></script>

<script src="{{ URL::asset('assets/plugins/date-picker/jquery-ui.js') }}"></script>

<script src="{{ URL::asset('assets/plugins/date-picker/spectrum.js') }}"></script>

<script src="{{ URL::asset('assets/plugins/chart/Chart.bundle.js') }}"></script>

<script src="{{ URL::asset('assets/plugins/wysiwyag/wysiwyag.js') }}"></script>

<script src="{{ URL::asset('assets/plugins/chart/utils.js') }}"></script>

<script src="{{ URL::asset('assets/js/form-elements.js') }}"></script>

<script src="{{ URL::asset('assets/js/summernote.js') }}"></script>

<script src="{{ URL::asset('assets/js/formeditor.js') }}"></script>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
        $(document).ready(function() {
            $('#next-button').click(function() {
                if (!$('input[name="item_type"]:checked').length) {
                    $('#error-message').show();
                } else {
                    $('#error-message').hide();
                 
                    console.log('Proceed to the next step');
                }
            });
        });
    </script>

<script>
    $(document).ready(function () {
        $('.product_type').change(function () {
            var selectedOption = $(this).val();
            if (selectedOption === 'single') {
                $('.savebtn').show();
                $('.nextButton').hide();
            } 
             if (selectedOption === 'variants') {
                $('.savebtn').hide();
                $('nextButton').show();
            }
             if(selectedOption === 'booking'){
                $('.nextButton').show();
                $('.savebtn').hide();
            }
        });
    });
</script>

<script>
    $(document).ready(function () {
        $('.is_insale').change(function () {
            if ($(this).val() === '1') {
                $('.discount-options').show();
            } else {
                $('.discount-options').hide();
            }
        });

        $('.discount-type').change(function () {
            var selectedValue = $(this).val();
            if (selectedValue === 'discount_percent') {
                $('.discount-percent').show();
                $('.fixed-discount-price').hide();
            } else if (selectedValue === 'fixed_discount_price') {
                $('.discount-percent').hide();
                $('.fixed-discount-price').show();
            } else {
                $('.discount-percent').hide();
                $('.fixed-discount-price').hide();
            }
        });
    });
</script>
<script>
$(function() {
    function toggleDiscountInputs() {
        $('#discountPercent, #fixedDiscountPrice').hide();

        if ($('#discount_type').val() === "discount_percent") {
            $('#discountPercent').show();
        } else if ($('#discount_type').val() === "fixed_discount_price") {
            $('#fixedDiscountPrice').show();
        }
    }

    function toggleOnSale() {
        if ($('#is_onsale').val() === "1") {
            $('#discount_type_container').show();
            toggleDiscountInputs();
        } else {
            $('#discount_type_container').hide();
        }
    }

    $('#is_onsale').change(toggleOnSale);
    $('#discount_type').change(toggleDiscountInputs);

    // Run on page load to set initial state
    toggleOnSale();

});
</script>
<script>
    function populateDropdown(url, dropdown, placeholder) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                dropdown.empty();
                dropdown.append('<option value="">' + placeholder + '</option>');
                $.each(data, function(key, value) {
                    dropdown.append('<option value="' + key + '">' + value + '</option>');
                });
            }
        });
    }

    $(document).ready(function() {
        $('.country-dropdown').change(function() {
            var countryId = $(this).val();
            var stateDropdown = $(this).closest('.row').find('.state-dropdown');
            var cityDropdown = $(this).closest('.row').find('.city-dropdown');
            if (countryId) {
                populateDropdown('/get-states/' + countryId, stateDropdown, 'Select State');
            } else {
                stateDropdown.empty().append('<option value="">Select State</option>');
                cityDropdown.empty().append('<option value="">Select City</option>');
            }
        });

        $('.state-dropdown').change(function() {
            var stateId = $(this).val();
            if (stateId) {
                populateDropdown('/get-cities/' + stateId, $('.city-dropdown'), 'Select City');
            } else {
                $('.city-dropdown').empty().append('<option value="">Select City</option>');
            }
        });
    });


</script>





<script>
$(document).ready(function() {
    $(".nextButton").click(function() {
        if ($(this).attr('value') == 'images') {
            var is_error = 0;

            if ($('.featureImage input[type="file"]').val() === '' && !$('.featureImage input[type="file"]').attr('data-default-file')) {
                $("#featureImage").html('<span style="color:red">Please select a featured image</span>');
                is_error = 1;
            } else {
                $("#featureImage").empty();
            }

            if ($('#bannerImg input[type="file"]').val() === '' && !$('#bannerImg input[type="file"]').attr('data-default-file')) {
                $("#bannerImage").html('<span style="color:red">Please select a banner image</span>');
                is_error = 1;
            } else {
                $("#bannerImage").empty();
            }

            if (is_error == 0) {
                $(".bannerImage").hide();
                $(".itemTypeSection").show();
            }
        }

        if ($(this).attr('value') == 'pickup') {
            var is_error = 0;

            if ($('.productname').val() === '') {
                $("#nameError").html('<span style="color:red">Please enter product name </span>');
                is_error = 1;
            } else {
                $("#nameError").empty();
            }

            if ($('#category').val() === '') {
                $("#categoryError").html(
                    '<span style="color:red">Please select product category </span>');
                is_error = 1;
            } else {
                $("#categoryError").empty();
            }

            if (is_error == 0) {
                $(".giveawayForm").hide();
                $(".pickup").show();
            }
        } else if ($(this).attr('value') == 'dimension') {
            var is_error = 0;
            if ($('.street').val() === '') {
                $("#street").html('<span style="color:red">Please enter Street</span>');
                is_error = 1;
            } else {
                $("#street").empty();
            }

            if ($('.city').val() === '') {
                $("#city").html('<span style="color:red">Please enter City</span>');
                is_error = 1;
            } else {
                $("#city").empty();
            }

            if ($('.state').val() === '') {
                $("#state").html('<span style="color:red">Please enter State</span>');
                is_error = 1;
            } else {
                $("#state").empty();
            }

            if ($('.zip_code').val() === '') {
                $("#zip_code").html('<span style="color:red">Please enter Zip Code</span>');
                is_error = 1;
            } else {
                $("#zip_code").empty();
            }

            if ($('.town').val() === '') {
                $("#town").html('<span style="color:red">Please enter Town</span>');
                is_error = 1;
            } else {
                $("#town").empty();
            }
            if ($('.country').val() === '') {
                $("#country").html(
                    '<span style="color:red">Please enter country name</span>');
                is_error = 1;
            } else {
                $("#country").empty();
            }
            if ($('.delivery').val() === '') {
                $("#delivery").html('<span style="color:red">Please select delivery size</span>');
                is_error = 1;
            } else {
                $("#delivery").empty();
            }

            if (is_error == 0) {
                $(".pickup").hide();
                $(".dimension").show();
            }
        } else if ($(this).attr('value') == 'optional') {
            var is_error = 0;

            // if ($('.box_height').val() === '') {
            //     $("#box_height").html('<span style="color:red">Please enter Street</span>');
            //     is_error = 1;
            // } else {
            //     $("#box_height").hide();
            // }

            // if ($('.box_width').val() === '') {
            //     $("#box_width").html('<span style="color:red">Please enter Street</span>');
            //     is_error = 1;
            // } else {
            //     $("#box_width").hide();
            // }

            // if ($('.box_length').val() === '') {
            //     $("#box_length").html('<span style="color:red">Please enter Street</span>');
            //     is_error = 1;
            // } else {
            //     $("#box_length").hide();
            // }

            // if ($('.units').val() === '') {
            //     $("#units").html('<span style="color:red">Please enter Street</span>');
            //     is_error = 1;
            // } else {
            //     $("#units").hide();
            // }

            if (is_error == 0) {
                $(".dimension").hide();
                $(".optional, .savebtn").show();
            }
        }
        //Job type            
        else if ($(this).attr('value') == 'job') {
            var is_error = 0;
            if ($('.jobseeking_or_offering').val() === '') {
                $("#jobseeking_or_offering").html(
                    '<span style="color:red">Please Select Job Type</span>');
                is_error = 1;
            } else {
                $("#jobseeking_or_offering").empty();
            }
            if ($('.jobCategory').val() === '') {
                $("#jobCategory").html('<span style="color:red">Please Select Job Category</span>');
                is_error = 1;
            } else {
                $("#jobCategory").empty();
            }

            if (is_error == 0) {
                if ($('.jobseeking_or_offering').val() == 'job_seeking') {
                    $("#job_section").hide();
                    $(".job_seeking, .savebtn").show();
                } else if ($('.jobseeking_or_offering').val() == 'job_hiring') {
                    $(".job_hiring ,.savebtn").show();
                    $("#job_section").hide();
                }
            }
        }
        // else if{
        //         ($(this).attr('value')=='saveForm'){
        //             var is_error = 0;
        //             if ($('.jobType').val() === '') {
        //                 $("#jobType").html('<span style="color:red">Please enter Job type</span>');
        //                 is_error = 1;
        //             } else {
        //                 $("#jobType").hide();
        //             }
        //             if ($('.jobModel').val() === '') {
        //                 $("#jobModel").html('<span style="color:red">Please enter Job Model</span>');
        //                 is_error = 1;
        //             } else {
        //                 $("#jobModel").hide();
        //             }
        //         }
        //     }

        //Service type validation
        else if ($(this).attr('value') == 'serviceType') {
            var is_error = 0;
            if ($('.serviceName').val() === '') {
                $("#serviceName").html('<span style="color:red">Please enter service name</span>');
                is_error = 1;
            } else {
                $("#serviceName").empty();
            }

            if ($('.salePrice').val() === '') {
                $("#salePrice").html('<span style="color:red">Please enter sale Price</span>');
                is_error = 1;
            } else {
                $("#salePrice").empty();
            }
            if ($('.price').val() === '') {
                $("#price").html('<span style="color:red">Please enter Price</span>');
                is_error = 1;
            } else {
                $("#price").empty();
            }
            if ($('.is_onsale').val() === '') {
                $("#is_onsale").html(
                    '<span style="color:red">Please select item is on sale or not</span>');
                is_error = 1;
            } else {
                $("#is_onSale").empty();
            }
            if ($('.is_onsale').val() === '1' && $('.discounType').val() === '') {
                $("#discounType").html('<span style="color:red">Please select discount type</span>');
                is_error = 1;
            } else {
                $("#discounType").empty('');
            }

            if ($('.discounPercent').val() === '') {
                $("#discounPercent").html(
                    '<span style="color:red">Please select discount percent</span>');
                is_error = 1;
            } else {
                $("#discounPercent").empty();
            }
            if (is_error == 0) {
                $("#serviceType").hide();
                $(".serviceDesc").show();
            }
        } else if ($(this).attr('value') == 'serviceDesc') {
            var is_error = 0;
            if ($('.shortDescription').val() === '') {
                $("#shortDescription").html(
                    '<span style="color:red">Please enter short Description</span>');
                is_error = 1;
            } else {
                $("#shortDescription").empty();
            }
            if ($('.stockQty').val() === '') {
                $("#stockQty").html('<span style="color:red">Please enter stock quantity</span>');
                is_error = 1;
            } else {
                $("#stockQty").empty();
            }
            if ($('.stockAlert').val() === '') {
                $("#stockAlert").html('<span style="color:red">Please enter stock alert quantity</span>');
                is_error = 1;
            } else {
                var serviceStockQty = parseInt($('.stockQty').val());
                var serviceStockAlert = parseInt($('.stockAlert').val());
                if (serviceStockAlert > serviceStockQty) {
                    $("#stockAlert").html('<span style="color:red">Stock alert cannot be greater than stock quantity</span>');
                    is_error = 1;
                } else {
                    $("#stockAlert").empty();
                }
            }


            if ($('.seoTag').val() === '') {
                $("#seoTag").html('<span style="color:red">Please enter seo tag</span>');
                is_error = 1;
            } else {
                $("#seoTag").empty();
            }
            if (is_error == 0) {
                $(".returnPolicy").show();
                $(".serviceDesc").hide();
            }
        } else if ($(this).attr('value') == 'returnPolicy') {
            $(".optionalDesc").show();
            $(".returnPolicy").hide();
        } else if ($(this).attr('value') == 'optionalDesc') {
            $(".serviceOptional,.savebtn").show();
            $(".optionalDesc").hide();
        }

        //virtual product validation
        else if ($(this).attr('value') == 'productInfo') {
            var is_error = 0;
            if ($('.vName').val() === '') {
                $("#vName").html('<span style="color:red">Please enter name</span>');
                is_error = 1;
            } else {
                $("#vName").empty();
            }
            if ($('.Vcat').val() === '') {
                $("#Vcat").html('<span style="color:red">Please select category</span>');
                is_error = 1;
            } else {
                $("#Vcat").empty();
            }
            if (is_error == 0) {
                $("#productPrice").show();
                $("#productInfo").hide();
            }
        } else if ($(this).attr('value') == 'productPrice') {
            var is_error = 0;
            if ($('.vPrice').val() === '') {
                $("#vPrice").html('<span style="color:red">Please enter price</span>');
                is_error = 1;
            } else {
                $("#vPrice").empty();
            }
            if ($('.vSalePrice').val() === '') {
                $("#vSalePrice").html('<span style="color:red">Please enter price</span>');
                is_error = 1;
            } else {
                $("#vSalePrice").empty();
            }
            if ($('.is_insale').val() === '') {
                $("#is_insale").html(
                    '<span style="color:red">Please select item is in sale or not</span>');
                is_error = 1;
            } else {
                $("#is_insale").empty();
            }
            if (is_error == 0) {
                $("#virtualFile").show();
                $("#productPrice").hide();
            }
        } else if ($(this).attr('value') == 'virtualFile') {
            var is_error = 0;
            if ($('.vFile').val() === '') {
                $("#vFile").html('<span style="color:red">Please upload file</span>');
                is_error = 1;
            } else {
                $("#vFile").empty();
            }
            if ($('.vLanguage').val() === '') {
                $("#vLanguage").html('<span style="color:red">Please enter language</span>');
                is_error = 1;
            } else {
                $("#vLanguage").empty();
            }
            if ($('.virtualProductType').val() === '') {
                $("#virtualProductType").html(
                    '<span style="color:red">Please select virtual product file type</span>');
                is_error = 1;
            } else {
                $("#virtualProductType").empty();
            }
            if (is_error == 0) {
                $(".virualDesc").show();
                $("#virtualFile").hide();
            }
        } else if ($(this).attr('value') == 'virualDesc') {
            $(".virtualClassification , .savebtn").show();
            $(".virualDesc").hide();
        }
        //product validation
        else if ($(this).attr('value') == 'pInfo') {
            var is_error = 0;
            if ($('.prodctName').val() === '') {
                $("#prodctName").html('<span style="color:red">Please enter product name</span>');
                is_error = 1;
            } else {
                $("#prodctName").empty();
            }
            if (is_error == 0) {
                $("#pPrice").show();
                $("#pInfo").hide();
            }
        } else if ($(this).attr('value') == 'pPrice') {
            var is_error = 0;
            if ($('.prodctPrice').val() === '') {
                $("#prodctPrice").html('<span style="color:red">Please enter product price</span>');
                is_error = 1;
            } else {
                $("#prodctPrice").empty();
            }
            if ($('.prodctSalePrice').val() === '') {
                $("#prodctSalePrice").html(
                    '<span style="color:red">Please enter final sale price</span>');
                is_error = 1;
            } else {
                $("#prodctSalePrice").empty();
            }
            if ($('.prodct_insale').val() === '') {
                $("#prodct_insale").html(
                    '<span style="color:red">Please select product is in sale or not</span>');
                is_error = 1;
            } else {
                $("#prodct_insale").empty();
            }
            if (is_error == 0) {
                $(".productDesc").show();
                $("#pPrice").hide();
            }
        } else if ($(this).attr('value') == 'productDesc') {
            var is_error = 0;
            if ($('.productshortDescription').val() === '') {
                $("#productshortDescription").html(
                    '<span style="color:red">Please enter product description</span>');
                is_error = 1;
            } else {
                $("#productshortDescription").empty();
            }
          
            if ($('.productStockQty').val() === '') {
                $("#productStockQty").html('<span style="color:red">Please enter product stock quantity</span>');
                is_error = 1;
            } else {
                $("#productStockQty").empty();
            }

            if ($('.productStockAlert').val() === '') {
                $("#productStockAlert").html('<span style="color:red">Please enter stock alert</span>');
                is_error = 1;
            } else {
                var stockQty = parseInt($('.productStockQty').val());
                var stockAlert = parseInt($('.productStockAlert').val());
                if (stockAlert > stockQty) {
                    $("#productStockAlert").html('<span style="color:red">Stock alert cannot be greater than stock quantity</span>');
                    is_error = 1;
                } else {
                    $("#productStockAlert").empty();
                }
            }

            if ($('.productSeoTag').val() === '') {
                $("#productSeoTag").html('<span style="color:red">Please enter product price</span>');
                is_error = 1;
            } else {
                $("#productSeoTag").empty();
            }
            if (is_error == 0) {
                $(".productReturnPolicy").show();
                $(".productDesc").hide();
            }
        }else if ($(this).attr('value') == 'productReturnPolicy') {
            $(".productShippingPolicy").show();
            $(".productReturnPolicy").hide();
        } 
        else if ($(this).attr('value') == 'productShippingPolicy') {
            $(".productOptionalDesc").show();
            $(".productShippingPolicy").hide();
        } else if ($(this).attr('value') == 'productOptionalDesc') {
            $(".productClassification ").show();
            $(".productOptionalDesc").hide();
        } else if ($(this).attr('value') == 'productClassification') {

            $(".SelectProductType ").show();
            $(".productClassification").hide();
        } else if ($(this).attr('value') == 'SelectProductType') {
            var is_error = 0;
            if ($('.product_type').val() === '') {
                $("#extraInformation").html(
                    '<span style="color:red">Please Select product </span>');
                is_error = 1;
            } else {
                $("#extraInformation").empty();
            }

            if (is_error == 0) {
                 if ($('.product_type').val() == 'variants') {
                    $(".VariantsForm").show();
                    $(".SelectProductType").hide();
                }else if($('.product_type').val() == 'booking'){
                    $(".bookabelForm").show();
                    $(".SelectProductType").hide();
                }
            }
        }else if($(this).attr('value') == 'booking-product') {
                $(".bookabeltime").show();
                $(".booking-product").hide();
        
        }else if($(this).attr('value') == 'bookabeltime') {
                $(".bookableduration").show();
                $(".bookabeltime").hide();
        
        }else if($(this).attr('value') == 'bookableduration') {
                $(".appointementOptional").show();
                $(".bookableduration").hide();
        }else if($(this).attr('value') == 'appointementOptional') {
                $(".sponsor").show();
                $(".appointementOptional").hide();
        
        }else if($(this).attr('value') == 'sponsor') {
                $(".elgibalCustomer ,.savebtn").show();
                $(".sponsor").hide();
        }
        //tour travel
        else if($(this).attr('value') == 'tourTravel') {
                $(".travelTiming").show();
                $(".tourTravel").hide();
        }
        else if($(this).attr('value') == 'travelTiming') {
                $(".travelOptional").show();
                $(".travelTiming").hide();
        }
        else if($(this).attr('value') == 'travelOptional') {
                $(".travelSponsor").show();
                $(".travelOptional").hide();
        }
        else if($(this).attr('value') == 'travelSponsor') {
                $(".travelElgibalCustomer ,.savebtn").show();
                $(".travelSponsor").hide();
        }
        
        //webinar
        else if($(this).attr('value') == 'webinarDate'){
                $(".webinarMeeting").show();
                $(".webinarDate").hide();
        }
        else if($(this).attr('value') == 'webinarMeeting'){
                $(".webinarOptional").show();
                $(".webinarMeeting").hide();
        }
        else if($(this).attr('value') == 'webinarOptional'){
                $(".webinarSponsor").show();
                $(".webinarOptional").hide();
        }
        else if($(this).attr('value') == 'webinarSponsor'){
                $(".webinarElgibalCustomer ,.savebtn").show();
                $(".webinarSponsor").hide();
        }
        //seminar 
        else if($(this).attr('value') == 'seminarDate'){
                $(".seminarMeeting").show();
                $(".seminarDate").hide();
        }
        else if($(this).attr('value') == 'seminarMeeting'){
                $(".seminarOptional").show();
                $(".seminarMeeting").hide();
        }
        else if($(this).attr('value') == 'seminarOptional'){
                $(".seminarSponsor").show();
                $(".seminarOptional").hide();
        }
        else if($(this).attr('value') == 'seminarSponsor'){
                $(".seminarElgibalCustomer ,.savebtn").show();
                $(".seminarSponsor").hide();
        }
        // monthly weekly program
        else if($(this).attr('value') == 'monthlyDate'){
                $(".monthDuration").show();
                $(".monthlyDate").hide();
        }
        else if($(this).attr('value') == 'monthDuration'){
                $(".monthlySponsor").show();
                $(".monthDuration").hide();
        }
        else if($(this).attr('value') == 'monthlySponsor'){
                $(".monthlyOptional").show();
                $(".monthlySponsor").hide();
        }
        else if($(this).attr('value') == 'monthlyOptional'){
                $(".monthlyElgibalCustomer ,.savebtn").show();
                $(".monthlyOptional").hide();
        }
        
        else if ($(this).attr('value') == 'item_type') {
            $('#next-button').click(function() {
                if (!$('input[name="item_type"]:checked').length) {
                    $('#error-message').show();
                } else {
                    $('#error-message').hide();
                 
                    $(".itemTypeSection").hide();
                }
            });
            if ($('.item_type:checked').val() == 'giveaway')
                $(".giveawayForm").show();

            else if ($('.item_type:checked').val() == 'job')
                $("#job_section").show();
            else if ($('.item_type:checked').val() == 'service')
                $("#serviceType").show();
            else if ($('.item_type:checked').val() == 'virtual_product')
                $("#productInfo").show();
            else if ($('.item_type:checked').val() == 'product')
                $("#pInfo").show();
                $(".itemTypeSection").hide();
        }
        // booking product
        else if ($(this).attr('value') == 'bookabelForm') {
            $(".bookabelForm").hide();
            if ($('.booking_product_type:checked').val() == 'appointment')
                $(".booking-product").show();
                else if($('.booking_product_type:checked').val() == 'academic_program')
                $(".booking-product").show();
                else if($('.booking_product_type:checked').val() == 'tour_travel')
                $(".tourTravel").show();
                else if($('.booking_product_type:checked').val() == 'webinar')
                $(".webinarDate").show();
                else if($('.booking_product_type:checked').val() == 'seminar')
                $(".seminarDate").show();
                else if($('.booking_product_type:checked').val() == 'monthly_program')
                $(".monthlyDate").show();
        }
    });

    $(".prevButton").click(function() {
        if ($(this).attr('value') == 'item_type') {
            $(".itemTypeSection").hide();
            $(".bannerImage").show();
        } else if ($(this).attr('value') == 'pickup') {
            $(".giveawayForm").hide();
            $(".itemTypeSection").show();
        } else if ($(this).attr('value') == 'dimension') {
            $(".pickup").hide();
            $(".giveawayForm").show();

        } else if ($(this).attr('value') == 'optional') {
            $(".dimension").hide();
            $(".pickup").show();
        } else if ($(this).attr('value') == 'finalDiv') {
            $(".optional,.savebtn").hide();
            $(".dimension").show();
        } else if ($(this).attr('value') == 'job') {
            $("#job_section").hide();
            $(".itemTypeSection").show();
        } else if ($(this).attr('value') == 'seeking') {
            $(".job_seeking ,.savebtn").hide();
            $("#job_section").show();

        } else if ($(this).attr('value') == 'joboffer') {
            $(".job_hiring ,.savebtn ").hide();
            $("#job_section").show();
        } else if ($(this).attr('value') == 'serviceType') {
            $("#serviceType").hide();
            $(".itemTypeSection").show();
        } else if ($(this).attr('value') == 'serviceDesc') {
            $(".serviceDesc").hide();
            $("#serviceType").show();
        } else if ($(this).attr('value') == 'returnPolicy') {
            $(".returnPolicy").hide();
            $(".serviceDesc").show();
        } else if ($(this).attr('value') == 'optionalDesc') {
            $(".optionalDesc").hide();
            $(".returnPolicy").show();
        } else if ($(this).attr('value') == 'serviceOptional') {
            $(".serviceOptional,.savebtn").hide();
            $(".optionalDesc").show();
        } else if ($(this).attr('value') == 'item_type') {
            $(".giveawayForm, #product_section").hide();
            $(".itemTypeSection").show();
        } else if ($(this).attr('value') == 'productInfo') {
            $("#productInfo").hide();
            $(".itemTypeSection").show();
        } else if ($(this).attr('value') == 'productPrice') {
            $("#productPrice").hide();
            $("#productInfo").show();
        } else if ($(this).attr('value') == 'virtualFile') {
            $("#virtualFile").hide();
            $("#productPrice").show();
        } else if ($(this).attr('value') == 'virualDesc') {
            $(".virualDesc").hide();
            $("#virtualFile").show();
        } else if ($(this).attr('value') == 'virtualClassification') {
            $(".virtualClassification ,.savebtn").hide();
            $(".virualDesc").show();
        } else if ($(this).attr('value') == 'pInfo') {
            $("#pInfo").hide();
            $(".itemTypeSection").show();
        } else if ($(this).attr('value') == 'pPrice') {
            $("#pPrice").hide();
            $("#pInfo").show();

        } else if ($(this).attr('value') == 'productDesc') {
            $(".productDesc").hide();
            $("#pPrice").show();
        } else if ($(this).attr('value') == 'productReturnPolicy') {
            $(".productReturnPolicy").hide();
            $(".productDesc").show();

        } else if ($(this).attr('value') == 'productShippingPolicy') {
            $(".productShippingPolicy").hide();
            $(".productReturnPolicy").show();

        }else if ($(this).attr('value') == 'productOptionalDesc') {
            $(".productOptionalDesc").hide();
            $(".productShippingPolicy").show();

        }
         else if ($(this).attr('value') == 'productClassification') {
            $(".productClassification").hide();
            $(".productOptionalDesc").show();

        } else if ($(this).attr('value') == 'SelectProductType') {
            $(".SelectProductType,.savebtn").hide();
            $(".productClassification,.nextButton").show();
        
        } else if ($(this).attr('value') == 'VariantsForm') {
            $(".VariantsForm ,.savebtn").hide();
            $(".SelectProductType , .nextButton").show();
        // bookabel form
        } else if ($(this).attr('value') == 'bookabelForm') {
            $(".bookabelForm ,.savebtn").hide();
            $(".SelectProductType").show();
        } 
        else if($(this).attr('value') == 'booking-product') {
            $(".booking-product").hide();
            $(".bookabelForm").show();
        }
        else if($(this).attr('value') == 'bookabeltime') {
            $(".bookabeltime").hide();
            $(".booking-product").show();
        }
        else if($(this).attr('value') == 'bookableduration') {
            $(".bookableduration").hide();
            $(".bookabeltime").show();
        }
        else if($(this).attr('value') == 'appointementOptional') {
            $(".appointementOptional").hide();
            $(".bookableduration").show();
        }
        else if($(this).attr('value') == 'sponsor') {
            $(".sponsor").hide();
            $(".appointementOptional").show();
        }
        else if($(this).attr('value') == 'elgibalCustomer') {
            $(".elgibalCustomer , .savebtn").hide();
            $(".sponsor").show();
        }
      
        
        //webinar
        else if($(this).attr('value') == 'webinarDate') {
            $(".webinarDate ").hide();
            $(".bookabelForm").show();
        }
        else if($(this).attr('value') == 'webinarMeeting') {
            $(".webinarMeeting ").hide();
            $(".webinarDate").show();
        }
        else if($(this).attr('value') == 'webinarOptional') {
            $(".webinarOptional ").hide();
            $(".webinarMeeting").show();
        }
        else if($(this).attr('value') == 'webinarSponsor') {
            $(".webinarSponsor ").hide();
            $(".webinarOptional").show();
        }
        else if($(this).attr('value') == 'webinarElgibalCustomer') {
            $(".webinarElgibalCustomer,  .savebtn").hide();
            $(".webinarSponsor").show();
        }
        //seminar
        else if($(this).attr('value') == 'seminarDate') {
            $(".seminarDate ").hide();
            $(".bookabelForm").show();
        }
        else if($(this).attr('value') == 'seminarMeeting') {
            $(".seminarMeeting ").hide();
            $(".seminarDate").show();
        }
        else if($(this).attr('value') == 'seminarOptional') {
            $(".seminarOptional").hide();
            $(".seminarMeeting").show();
        }
        else if($(this).attr('value') == 'seminarSponsor') {
            $(".seminarSponsor").hide();
            $(".seminarOptional").show();
        }
        else if($(this).attr('value') == 'seminarElgibalCustomer') {
            $(".seminarElgibalCustomer,.savebtn").hide();
            $(".seminarSponsor").show();
        }
        //monthly and weekly
        else if($(this).attr('value') == 'monthlyDate') {
            $(".monthlyDate ").hide();
            $(".bookabelForm").show();
        }
        else if($(this).attr('value') == 'monthDuration') {
            $(".monthDuration ").hide();
            $(".monthlyDate").show();
        }
        else if($(this).attr('value') == 'monthlySponsor') {
            $(".monthlySponsor ").hide();
            $(".monthDuration").show();
        }
        else if($(this).attr('value') == 'monthlyOptional') {
            $(".monthlyOptional ").hide();
            $(".monthlySponsor").show();
        }
        else if($(this).attr('value') == 'monthlyElgibalCustomer') {
            $(".monthlyElgibalCustomer,.savebtn ").hide();
            $(".monthlyOptional").show();
        }
        // tour travel
        else if($(this).attr('value') == 'tourTravel') {
            $(".tourTravel ").hide();
            $(".bookabelForm").show();
        }
        else if($(this).attr('value') == 'travelTiming') {
            $(".travelTiming ").hide();
            $(".tourTravel").show();
        }
        else if($(this).attr('value') == 'travelOptional') {
            $(".travelOptional ").hide();
            $(".travelTiming").show();
        }
        else if($(this).attr('value') == 'travelSponsor') {
            $(".travelSponsor ").hide();
            $(".travelOptional").show();
        }
        else if($(this).attr('value') == 'travelElgibalCustomer') {
            $(".travelElgibalCustomer,.savebtn ").hide();
            $(".travelSponsor").show();
        }
    });
});

$(".skipButton").click(function() {
        if ($(this).attr('value') == 'booking-product') {
            $(".booking-product,.prevButton").hide();
            $(".appointementOptional").show();
        }
        });
        $(document).on('change', '#pc', function(event) {
    var pcat = $(this).val();
    $('.sub_sub_cat').hide();

    if (pcat != '0') {
        $.get("{{ url('dashboard/get-category') }}/" + pcat, function(data) {
            $("#subpc").html(data.html);

        });

        $('.sub_cat').show();
    } else {
        $('.sub_cat').hide();
    }

});

$(document).on('change', '#subpc', function(event) {
    var pcat = $(this).val();

    if (pcat != '0') {
        $.get("{{ url('dashboard/get-category') }}/" + pcat, function(data) {
            $("#subc").html(data.html);
        });

        $('.sub_sub_cat').show();

    } else {
        $('.sub_sub_cat').hide();
    }

});

function fetchSubcategories(categoryId = null) {
    var parentcat = $("#parentcat").val();
    var vcat = $("#vcat").val();
    $.ajax({
        url: '/dashboard/subcategories?categoryId=' + categoryId + '&parentcat=' + parentcat + '&vcat=' + vcat,
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success == true) {
                $('#subcategory').empty();
                $('#subcategory').append(response.data);
                $('.select2').select2();
            }
        },
        error: function(xhr, status, error) {
            console.error('Error fetching subcategories:', error);
        }
    });
}

$(document).ready(function() {
    fetchSubcategories($("#category")
        .val()); // Assuming you want to use the current value of #category on page load
    // fetchSubSubcategories(); // Assuming you want to use the current value of #category on page load
});

// Call fetchSubcategories when #category value changes
$("#category").change(function() {
    fetchSubcategories(this.value);
});
$("#subcategory").change(function() {
    fetchSubSubcategories(this.value);
});

$("#categories").change(function() {
    fetchJobSubcategory(this.value);
});

function fetchJobSubcategory(jobCategoryId = null){
    var categories = $("#categories").val();
    var jobSubcat =$("jobSubcat").val();

    $.ajax({
        url: '/dashboard/jobSubcat?jobCategoryId=' +categories ,
        type: 'GET',
        datatype: 'json',
        success: function(response){
            if(response.success == true){
                $('#jobSubcategory').empty();
                $('#jobSubcategory').append(response.data);
                $('.select2').select2();
            }
        },
        error: function(xhr, satus ,error){
            console.error('Error fetching subcategories:', error);
        }
    });
}

function removeImage(data) {
    console.log(data);
    var inputvalue = $('#gallery_img').val();
    var ary = JSON.parse(inputvalue);
    console.log(ary);

    ary.splice($.inArray(data, ary), 1);
    var asd = JSON.stringify(ary);
    $('.pip[data-title="' + data + '"]').remove();
    $('#gallery_img').val(asd);
}

function freeship() {
    if ($('#free').is(":checked"))
        $(".order-limit").show();
    else
        $(".order-limit").hide();
}

function fixedship() {
    if ($('#fixed').is(":checked"))
        $(".shipping-price").show();
    else
        $(".shipping-price").hide();
}



function removesec(classs) {
    $(".row-" + classs).remove();
}


document.addEventListener('DOMContentLoaded', function() {
    var form = document.getElementById('productId');
    form.addEventListener('submit', function(event) {
        if (!validateImages()) {
            event.preventDefault();
        }
    });

    function validateImages() {
        var featuredImageInput = document.querySelector('[name="featured_image"]');
        var galleryImageInputs = document.querySelectorAll('[name^="gallery_image"]');

        if (!validateImage(featuredImageInput)) {
            return false;
        }

        for (var i = 0; i < galleryImageInputs.length; i++) {
            if (!validateImage(galleryImageInputs[i])) {
                return false;
            }
        }

        return true;
    }

    function validateImage(input) {
        var file = input.files[0];

        if (file && !isValidImageType(file.type)) {
            alert('Invalid image format. Please select a valid image file (JPEG, PNG, JPG, HEIC).');
            input.value = '';
            return false;
        }

        return true;
    }

    function isValidImageType(fileType) {
        var validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/heic'];

        return validTypes.includes(fileType);
    }
});
</script>

<script>
$(document).ready(function() {

    var forauction = "{{isset($product->for_auction) ? $product->for_auction : 'off'}}";
    if (forauction == "on") {

        $('.bid-options').show();
    } else {
        $('.bid-options').hide();
    }
    $("#auction").change(function() {
        if (this.checked) {
            $('.bid-options').show();
        } else {
            $('.bid-options').hide();
        }
    });
});
</script>

<script>
$(document).ready(function() {
    $(".product-bids").click(function() {

        $(".bid-data").toggle();

    });
});
</script>
<script type="text/javascript">
$(document).ready(function() {
    $(".create-sloat").click(function() {
        var interval = $('#interval').val();
        var start_time = $('#service-start').val();
        var end_time = $('#service-end').val();
        $.ajax({
            url: "{{ route('dashboard.create-sloats') }}",
            type: "POST",
            data: {
                interval: interval,
                start_time: start_time,
                end_time: end_time,
                _token: '{{ csrf_token() }}'
            },
            dataType: 'json',
            success: function(result) {
                console.log(result.slots);
                var slotes_html = '';
                $.each(result.slots, function(key, value) {
                    slotes_html += '<option value="' + value.slot_start_time + ',' +
                        value.slot_end_time +
                        '">' + value.slot_start_time + '-' + value.slot_end_time +
                        '</option>';
                });
                $(".time-sloats").html(slotes_html);
                $("ul.select2-selection__rendered").html('');


            }
        });
    });
});
</script>

<script>
$(document).ready(function() {

    if ($('#product_type').val() == 'single') {
        // alert($('#product_type').val());

        $(".pro-variants").hide();
        $(".pro-single").show();
        $(".varints_product").hide();

    }
    if ($('#product_type').val() == 'variants') {
        $(".pro-variants").show();
        $(".pro-single").hide();

    }
    if ($('#product_type').val() == 'bid') {
        $(".pro-variants").hide();
        $(".pro-single").hide();

    }
    if ($('#product_type').val() == 'booking') {
        $(".pro-variants").hide();
        $(".pro-single").hide();
    }

    $('.ship-type').hide();
    $(document).on('change', '#fix_apply', function(e) {

        if ($(this).find(":selected").val() == '2') {

            $('.ship-type').show();

        } else {

            $('.ship-type').hide();

        }

    });

    $('.tax-type').hide();

    $(document).on('change', '#tax_apply', function(e) {

        if ($(this).find(":selected").val() == 'include') {

            $('.tax-type').show();

        } else {

            $('.tax-type').hide();

        }

    });

    $(document).on('change', '#pc', function(event) {
        var pcat = $(this).val();

        $('.sub_sub_cat').hide();
        if (pcat != '0') {

            $.get("{{ url('dashboard/get-category') }}/" + pcat, function(data) {
                $("#subpc").html(data.html);

            });

            $('.sub_cat').show();

        } else {

            $('.sub_cat').hide();
        }
    });

    $(document).on('change', '#subpc', function(event) {
        var pcat = $(this).val();

        if (pcat != '0') {

            $.get("{{ url('dashboard/get-category') }}/" + pcat, function(data) {

                $("#subc").html(data.html);
            });
            $('.sub_sub_cat').show();

        } else {
            $('.sub_sub_cat').hide();

        }
    });

    // $(document).on('change', '#product_type', function(event) {
    //     var pro_type = $('#product_type').val();
    //     if (pro_type == "variants") {
    //         $('.pro-single').hide();
    //         $(".pro-variants").show();
    //     } else if (pro_type == "single") {
    //         $('.pro-single').show();
    //         $(".pro-variants").hide();
    //     } else {
    //         $('.pro-single').hide();
    //         $(".pro-variants").hide();
    //     }
    // });
    $(document).on('click', '.delete_variant', function(e) {
        e.preventDefault();
        $('#variant_row_' + $(this).attr('data-row')).remove();
    });
    $('#make_attr_value_selection').on('click', function(e) {

        var attrid = $('#select-single-attr').val();
        $.ajax({
            url: "{{ route('dashboard.get-attr-value-single') }}",
            type: "POST",
            data: {
                attrid: attrid,
                _token: '{{csrf_token()}}'
            },
            dataType: 'json',
            success: function(result) {
                $('.attrval').html(result);
                $(".select2").select2();

            }
        });
    });
    $('#make_attr_value_selection_multi').on('click', function(e) {

        var attrid = $('#select-multi-attr').val();
        var html = '<div class ="col-md-3">' +
            '<button class="btn btn-success btn-sm" type="button" id="make_variantions">Make Variantions</button>' +
            '</div>';

        $.ajax({
            url: "{{ route('dashboard.get-attr-select') }}",
            type: "POST",
            data: {
                attrid: attrid,
                _token: '{{csrf_token()}}'
            },
            dataType: 'json',
            success: function(result) {
                $('.attrval').html(result);
                $('.make-variation').html(html);
                $(".select2").select2();

            }
        });

    });
    $(document).on("click", "#make_variantions", function(e) {
        e.preventDefault();
        var formData = new FormData();
        $('.attrval > div.col-md-6').each(function(index, element) {
            var name = $(this).find('select.form-control').attr('name');
            formData.append(name, $(this).find('select.form-control').val());
        });
        formData.append('_token', '{{ csrf_token() }}');
        $.ajax({
            url: '{{ route("dashboard.create-varient") }}',
            type: 'POST',
            data: formData,
            datatype: 'JOSN',
            processData: false,
            contentType: false,
            success: function(response) {
                // $('.cus_variants').hide();
                $('.hidevariationSelection').hide();
                $('.show_variantions').show();
                $('.variantions_combinations').html(response.html);
            },

            error: function(response) {

            }

        });

    });



});
</script>
<script>
function removeImage(data) {
    console.log(data);
    var inputvalue = $('#gallery_img').val();
    var ary = JSON.parse(inputvalue);
    console.log(ary);

    ary.splice($.inArray(data, ary), 1);
    var asd = JSON.stringify(ary);
    $('.pip[data-title="' + data + '"]').remove();
    $('#gallery_img').val(asd);
}
</script>
<script type="text/javascript">
function freeship() {
    if ($('#free').is(":checked"))
        $(".order-limit").show();
    else
        $(".order-limit").hide();
}

function fixedship() {
    if ($('#fixed').is(":checked"))
        $(".shipping-price").show();
    else
        $(".shipping-price").hide();
}
</script>
<script type="text/javascript">
function showmoreonclick(class1, class2, class3, thisv) {
    var selected = thisv.value;
    if (selected == 'date') {
        $(class2).hide();
        $(class1).show();
        $(class3).show();
    } else if (selected == 'range') {
        $(class1).hide();
        $(class2).show();
        $(class3).show();
    }
}

function muktipleonclick(class1, class2, class3, thisv) {
    if (selected == 'multipleDate') {
        $(class2).hide();
        $(class1).show();
        $(class3).show();
    
    } else if (selected == 'mulipleRange') {
        $(class1).hide();
        $(class2).show();
        $(class3).show();
    }
}

function removesec(classs) {
    $(".row-" + classs).remove();
}
$(document).ready(function() {
    $("#somebutton").on("click", function() {
        var i = $('.rowdelet').length;
        i++;
        var class1 = ".date-range" + i + "1";
        var class2 = ".date-range" + i + "2";
        var class3 = ".date-range" + i + "3";
        var html = '<div class="row rowdelet row-' + i + '" data-row-id="' + i + '">' +
            '<div class="col-md-1 checkbox-margin">' +
            '<label class="switch">' +
            '<input type="radio" id="check" name="availability_product[' + i +
            '][group1]" value="date" onclick="showmoreonclick(\'' + class1 + '\', \'' + class2 +
            '\', \'' + class3 + '\', this)" >' +
            '<span class="slider round"></span>' +
            '</label>' +
            '<label for="scales"> Single Date</label>' +
            '</div>' +
            '<div class="col-md-1 checkbox-margin">' +
            '<label class="switch">' +
            '<input type="radio" id="date-range" name="availability_product[' + i +
            '][group1]"  value="range" onclick="showmoreonclick(\'' + class1 + '\', \'' + class2 +
            '\', \'' + class3 + '\', this)">' +
            '<span class="slider round"></span>' +
            '</label>' +
            '<label for="scales">Date Range</label>' +
            '</div>' +
            '<div class="col-md-4 date-range' + i + '1" style="display: none;">' +
            '<div class="form-group">' +
            '<label for="name">Date</label>' +
            '<input type="date" class="form-control" name="availability_product[' + i +
            '][single_date]">' +
            '</div>' +
            '</div>' +
            '<div class="col-md-4 date-range' + i + '2" style="display: none;">' +
            '<div class="row">' +
            '<div class="col-md-6">' +
            '<div class="form-group">' +
            '<label for="name">To date</label>' +
            '<input type="date" class="form-control" name="availability_product[' + i +
            '][from_date]">' +
            '</div>' +
            '</div>' +
            '<div class="col-md-6">' +
            '<div class="form-group">' +
            '<label for="name">From date</label>' +
            '<input type="date" class="form-control" name="availability_product[' + i + '][to_date]">' +
            '</div>' +
            '</div>' +
            '</div>' +
            '</div>' +
            '<div class="col-md-2 date-range' + i + '3" style="display: none;" inner-row="' + i + '">' +
            '<div class="form-group">' +
            '<label class="">Qty</label>' +
            '<input type="number" name="availability_product[' + i +
            '][qty]" value="" class="form-control">' +
            '</div>' +
            '</div>' +
            '<div class="col-md-2 date-range' + i + '3" style="display: none;" inner-row="' + i + '">' +
            '<label class="">Select Time Sloat</label>' +
            '<select class="form-control time-sloats select2" name="availability_product[' + i +
            '][sloat][]" multiple></select>'
        '</div>' +
        '<div class="col-md-2 kkk">' +
        '<div class="form-group">' +
        ' <button type="button" class="btn btn-sm btn-default btn btn-success btn-clr somebutton1"  id="" ><i class="fa fa-minus" onclick="removesec(' +
        i + ')"></i></button>' +
            '</div>' +
            '</div>' +
            '</div>';
        $(".append-avail-data").append(html);
        $(".somebutton1").click(function() {
            var deltval = $('.rowdelet').length;
            if (deltval > 1) {
                $(".row-" + deltval).remove();
            }
        });
        jQuery('button.create-sloat').trigger('click');
    });
});

$(document).ready(function() {
    $("#somebutton").on("click", function() {
        var i = $('.rowdelet').length;
        i++;
        var class1 = ".date-range" + i + "1";
        var class2 = ".date-range" + i + "2";
        var class3 = ".date-range" + i + "3";
        var html = '<div class="row rowdelet row-' + i + '" data-row-id="' + i + '">' +
            '<div class="col-md-1 checkbox-margin">' +
            '<label class="switch">' +
            '<input type="radio" id="check" name="availability_product[' + i +
            '][group1]" value="date" onclick="muktipleonclick(\'' + class1 + '\', \'' + class2 +
            '\', \'' + class3 + '\', this)" >' +
            '<span class="slider round"></span>' +
            '</label>' +
            '<label for="scales"> Single Date</label>' +
            '</div>' +
            '<div class="col-md-1 checkbox-margin">' +
            '<label class="switch">' +
            '<input type="radio" id="date-range" name="availability_product[' + i +
            '][group1]"  value="range" onclick="muktipleonclick(\'' + class1 + '\', \'' + class2 +
            '\', \'' + class3 + '\', this)">' +
            '<span class="slider round"></span>' +
            '</label>' +
            '<label for="scales">Date Range</label>' +
            '</div>' +
            '<div class="col-md-4 date-range' + i + '1" style="display: none;">' +
            '<div class="form-group">' +
            '<label for="name">Date</label>' +
            '<input type="date" class="form-control" name="availability_product[' + i +
            '][single_date]">' +
            '</div>' +
            '</div>' +
            '<div class="col-md-4 date-range' + i + '2" style="display: none;">' +
            '<div class="row">' +
            '<div class="col-md-6">' +
            '<div class="form-group">' +
            '<label for="name">To date</label>' +
            '<input type="date" class="form-control" name="availability_product[' + i +
            '][from_date]">' +
            '</div>' +
            '</div>' +
            '<div class="col-md-6">' +
            '<div class="form-group">' +
            '<label for="name">From date</label>' +
            '<input type="date" class="form-control" name="availability_product[' + i + '][to_date]">' +
            '</div>' +
            '</div>' +
            '</div>' +
            '</div>' +
            '<div class="col-md-2 date-range' + i + '3" style="display: none;" inner-row="' + i + '">' +
            '<div class="form-group">' +
            '<label class="">Qty</label>' +
            '<input type="number" name="availability_product[' + i +
            '][qty]" value="" class="form-control">' +
            '</div>' +
            '</div>' +
            '<div class="col-md-2 date-range' + i + '3" style="display: none;" inner-row="' + i + '">' +
            '<label class="">Select Time Sloat</label>' +
            '<select class="form-control time-sloats select2" name="availability_product[' + i +
            '][sloat][]" multiple></select>'
        '</div>' +
        '<div class="col-md-2 kkk">' +
        '<div class="form-group">' +
        ' <button type="button" class="btn btn-sm btn-default btn btn-success btn-clr somebutton1"  id="" ><i class="fa fa-minus" onclick="removesec(' +
        i + ')"></i></button>' +
            '</div>' +
            '</div>' +
            '</div>';
        $(".append-avail-data").append(html);
        $(".somebutton1").click(function() {
            var deltval = $('.rowdelet').length;
            if (deltval > 1) {
                $(".row-" + deltval).remove();
            }
        });
        jQuery('button.create-sloat').trigger('click');
    });
});
</script>
<!-- 
<script type="text/javascript">
	$('document').ready(function() {
		var a = $('#product_type').val();

		if (a == 'booking') {
			$(".booking-product").show();
		}

		$("#product_type").change(function() {
			var a = $('#product_type').val();
			if ((a == 'single') || (a == 'variants') || (a == 'booking') || (a == 'card') || (a == 'giftcard')) {
				$("#auction").prop('disabled', true);
				$(".varints_product").hide();
			} else {
				$("#auction").prop('disabled', false);
			}
			if (a == 'booking') {
				$(".booking-product").show();
			} else {
				$(".booking-product").hide();
			}
			if (a == 'variants') {
				$(".varints_product").show();
			} else {
				$(".varints_product").hide();
			}
		});
	});
</script> -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    var form = document.getElementById('productId');
    form.addEventListener('submit', function(event) {
        if (!validateImages()) {
            event.preventDefault();
        }
    });

    function validateImages() {
        var featuredImageInput = document.querySelector('[name="featured_image"]');
        var galleryImageInputs = document.querySelectorAll('[name^="gallery_image"]');

        if (!validateImage(featuredImageInput)) {
            return false;
        }

        for (var i = 0; i < galleryImageInputs.length; i++) {
            if (!validateImage(galleryImageInputs[i])) {
                return false;
            }
        }

        return true;
    }

    function validateImage(input) {
        var file = input.files[0];

        if (file && !isValidImageType(file.type)) {
            alert('Invalid image format. Please select a valid image file (JPEG, PNG, JPG, HEIC).');
            input.value = '';
            return false;
        }

        return true;
    }

    function isValidImageType(fileType) {
        var validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/heic'];

        return validTypes.includes(fileType);
    }

    function setBillingAddress(){
        if ($("#sameAsAbove").is(":checked")) {
            $('#toLocation').val($('#fromLocation').val());
            $('#toLocation').attr('disabled', 'disabled');
        } else {
            $('#toLocation').removeAttr('disabled');
        }
    }

        $('#sameAsAbove').click(function(){
        setBillingAddress();
    })
});


</script>

@endsection