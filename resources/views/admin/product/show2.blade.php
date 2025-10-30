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

.attribution {
    margin-left: 2em; /* Adjust as needed */
}

</style>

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
            <div class="row">

                <input type="hidden" name="id" value="{{ isset($product) ? $product->id : '' }}" required>

                @if(Auth::user()->roles->first()->title == "Admin")
                <div class="col-md-12">
                    <div class="form-group">
                        <label class="form-label">Select Vendor</label>
                        <select name="vendorid" class="form-control select2" disabled>
                            <option value="0">Select</option>
                            @if(count($all_vendors) > 0)
                            @foreach($all_vendors as $val)
                            <option value="{{$val->id}}"
                                {{isset($product) && ($product->vendor_id == $val->id) ? 'selected' : ''}} disabled>
                                {{$val->first_name ?? $val->email}} </option>
                            @endforeach
                            @endif
                        </select>
                    </div>
                </div>
                @endif

                

                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Item Type</label>
                        <select name="item_type" class="form-control select2 pro_type" id="item_type" disabled>
                            <option value="">Select Item Type</option>
                            <option value="giveaway"
                                {{isset($product) && ($product->item_type == "giveaway") ? 'selected' : ''}}>Giveaway
                            </option>
                            <option value="product"
                                {{isset($product) && ($product->item_type == "product") ? 'selected' : ''}}>Product
                            </option>
                            <option value="job" {{isset($product) && ($product->item_type == "job") ? 'selected' : ''}}>
                                Job</option>
                            <option value="service"{{isset($product) && ($product->item_type == "service") ? 'selected' : ''}}>Service
                            </option>
                            <option value="virtual_product"
                                {{isset($product) && ($product->item_type == "virtual_product") ? 'selected' : ''}}>
                                Virtual Product</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Product Type</label>
                        <select name="product_type" class="form-control select2 pro_type" id="product_type" disabled>
                            <option value="">Select Product Type</option>
                            <option value="single" {{isset($product) && ($product->product_type == "single") ? 'selected' : ''}}>Single</option>
                            <option value="variants" {{isset($product) && ($product->product_type == "variants") ? 'selected' : ''}}>Variable</option>
                            <option value="virtual_product" {{isset($product) && ($product->product_type == "virtual_product") ? 'selected' : ''}}>Virtual</option>
                            <option value="booking"{{isset($product) && ($product->product_type == "booking") ? 'selected' : ''}}>Booking</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-12">
                    <label class="form-label mt-0">Featured Image</label>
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
                        @if(isset($product->featured_image))
                        <input type="file" class="dropify" data-height="300"
                            data-default-file="{{asset('products/feature/'.$product->featured_image)}}"
                            name="featured_image" value="" @if(!isset($product)) required @endif
                            accept="image/jpeg,image/png,image/jpg,image/heic" disabled>
                        @else
                        <input type="file" class="dropify" data-height="300" name="featured_image" value="" required>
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
                <div class="col-md-12 mt-2">
                    @if(isset($product->gallery_image))
                    @php
                    $value = json_decode($product->gallery_image);

                    @endphp
                    @if(!empty($value))
                    @foreach($value as $multidata)
                    <div class="parc">
                        <span class="pip" data-title="{{$multidata}}">
                            <img src="{{ url('products/gallery').'/'.$multidata ?? "" }}" alt="" width="100"
                                height="100">
                            <a class="btn"><i class="pe-7s-trash remove"
                                    onclick="removeImage('{{$multidata}}')"></i></a>
                    </div>
                    @endforeach
                    @endif
                    <input type="hidden" name="gallery_image1" id="gallery_img" value="{{$product->gallery_image}}" disabled>
                    @endif
                </div>

                <div class="col-md-12">
                    <label class="form-label mt-0">Gallery </label>
                    <div class="dropify-wrapper" style="height: 302px;border: 1px solid #cdcdcd;" required >
                        <div class="dropify-message">
                            <span class="file-icon">
                                <p>Drag and drop a file here or click</p>
                            </span>
                            <p class="dropify-error">Oops, something wrong appended.</p>
                        </div>
                        <div class="dropify-loader"></div>
                        <div class="dropify-errors-container">
                            <ul>
                            </ul>
                        </div>
                        @if(isset($product->image))
                        <input type="file" class="dropify" data-height="300"
                            data-default-file="{{asset('products/feature/'.$product->image)}}" name="gallery_image[]"
                            value="" @if(!isset($product)) required @endif accept="image/jpeg,image/png,image/jpg" disabled>
                        @else
                        <input type="file" class="dropify" data-height="300" name="gallery_image[]" value="" required disabled>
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

                <!-- giveaway item type -->

                <div class="col-md-12 mt-2 mb-5 giveawayproduct" @if(!isset($product)) style="display:none;" @elseif(isset($product)  && $product->item_type = 'job') style="display:none;" @endif>
                    <label class="form-label">Giveaway Product</label>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="productname" class="form-label">Product Name</label>
                                <input type="text" class="form-control" name="productname" placeholder="Name"
                                    value="{{isset($product) ? $product->pname : '' }}" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <input type="hidden" name="vcat" id="vcat" value="{{isset($product)?$venor_cat_id:''}}">
                                <label class="form-label">Category</label>
                                <select name="category_id" class="form-control select2 pro_type" id="category" disabled>
                                    <option value="">Select Category</option>
                                    @foreach($vendor_cats as $category)
                                    <option value="{{$category->id}}"
                                        {{ isset($product) && $venor_cat_id == $category->id ? 'selected' : '' }}>
                                        {{$category->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <b><span id="categoryError" ></span></b>
                        </div>
                    </div>

                    <div class="row" id="subcategory">
                        <input type="hidden" name="subcat" id="parentcat" value="{{isset($product) ? $product->cat_id : ''}}" disabled>
                    </div>

                    <label class="form-label">Pick up Address</label>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Street</label>
                                <input type="text" class="form-control" name="street" placeholder="Street"
                                    value="{{isset($address) ? $address->address : '' }}" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">City</label>
                                <input type="text" class="form-control" name="city" placeholder="City"
                                    value="{{isset($address) ? $address->city : '' }}" disabled>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">State</label>
                                <input type="text" class="form-control" name="state" placeholder="State"
                                    value="{{isset($address) ? $address->state : '' }}" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Zip Code</label>
                                <input type="text" class="form-control" name="zip_code" placeholder="Zip Code"
                                    value="{{isset($address) ? $address->zip_code : '' }}" disabled>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Town </label>
                                <input type="text" class="form-control" name="town" placeholder="Town"
                                    value="{{isset($address) ? $address->town : '' }}" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Special Instruction</label>
                                <input type="text" class="form-control" name="special_instruction"
                                    placeholder="Special instruction"
                                    value="{{isset($address) ? $address->instruction : '' }}" disabled>
                            </div>
                        </div>


                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Delivery Size</label>
                                <select name="delivery_size" class="form-control select2 pro_type" id=""
                                    disabled>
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
                        </div>
                    </div>

                    <div class="form-group mb-0">
                        <label class="form-label">International Shipping Details</label>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Weight</label>
                                    <input class="form-control" type="number" name="weight" placeholder="Weight"
                                        value="{{isset($internationalShipping) ? $internationalShipping->weight : '' }}" disabled>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Weight Unit</label>
                                    <select name="weight_unit" class="form-control select2 pro_type" disabled>
                                        <option value="">Select Weight Unit</option>
                                        <option value="kg"
                                            {{ isset($internationalShipping) && $internationalShipping->weight_unit == 'kg' ? 'selected' : '' }}>
                                            Kilogram</option>
                                        <option value="lb"
                                            {{ isset($internationalShipping) && $internationalShipping->weight_unit == 'lb' ? 'selected' : '' }}>
                                            pound</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Material</label>
                                    <select name="material" class="form-control select2 pro_type" id="" disabled>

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
                                    <label class="form-label">Type of Packages </label>
                                    <select name="type_of_packages" class="form-control select2 pro_type" id="" disabled>
                                        <option value="">Types of Packaging</option>
                                        <option value="FedEx 10kg Box"
                                            {{ isset($internationalShipping) && $internationalShipping->type_of_packages == 'FedEx 10kg Box' ? 'selected' : '' }}>
                                            FedEx 10kg Box</option>

                                        <option value="fedEx 25kg Box"
                                            {{isset($internationalShipping) && $internationalShipping->type_of_packages == 'fedex 25kg box' ? 'selected' : ''}}>
                                            FedEx 25kg Box</option>

                                        <option value="fedex box"
                                            {{isset($internationalShipping) && $internationalShipping->type_of_packages == 'fedex box' ? 'selected' : ''}}>
                                            FedEx Box</option>

                                        <option value="fedex envelop"
                                            {{isset($internationalShipping) && $internationalShipping->type_of_packages == 'fedex envelop' ? 'selected' : ''}}>
                                            FedEx Envelop</option>

                                        <option value="fedex pak"
                                            {{isset($internationalShipping) && $internationalShipping->type_of_packages == 'fedex pak' ? 'selected' : ''}}>
                                            FedEx Pak</option>

                                        <option value="fedex tube"
                                            {{isset($internationalShipping) && $internationalShipping->type_of_packages == 'fedex tube	' ? 'selected' : ''}}>
                                            FedEx Tube</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Long Description (optional)</label>
                                    <input type="text" class="form-control" name="description"
                                        placeholder="Long Description"
                                        value="{{isset($internationalShipping) ? $internationalShipping->description : '' }}" disabled>
                                </div>
                            </div>
                        </div>
                    </div>

                    <label class="form-label">Box Dimension</label>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Box Height</label>
                                <input type="number" class="form-control" name="box_height" placeholder="Box Height"
                                    value="{{isset($internationalShipping) ? $internationalShipping->box_height : '' }}" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Box Width</label>
                                <input type="number" class="form-control" name="box_width" placeholder="Box Width"
                                    value="{{isset($internationalShipping) ? $internationalShipping->box_width : '' }}" disabled>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Box Length</label>
                                <input type="number" class="form-control" name="box_length" placeholder="Box Length"
                                    value="{{isset($internationalShipping) ? $internationalShipping->box_length : '' }}" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Select Unit</label>
                                <select name="units" class="form-control select2 pro_type" disabled>
                                    <option value="">Select Unit</option>
                                    <option value="CM"
                                        {{isset($internationalShipping) && $internationalShipping->units == 'CM' ? 'selected' : ''}}>
                                        Centimeters</option>

                                    <option value="IN"
                                        {{isset($internationalShipping) && $internationalShipping->units == 'IN' ? 'selected' : ''}}>
                                        Inches</option>
                                </select>
                            </div>
                        </div>
                    </div>


                    <label class="form-label">Optional</label>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Long Description</label>
                                <input type="text" class="form-control" name="long_description"
                                    placeholder="Box Dimension"
                                    value="{{isset($giveaway) ? $giveaway->long_description : '' }}" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Serial Number</label>
                                <input type="text" class="form-control" name="serial_number" placeholder="Serial Number"
                                    value="{{isset($giveaway) ? $giveaway->serial_number : '' }}" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Product Number</label>
                                <input type="text" class="form-control" name="product_number"
                                    placeholder="Product Number"
                                    value="{{isset($giveaway) ? $giveaway->product_number : '' }}" disabled>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- giveaway item type end  -->

<!-- job item type  -->

                <div class="col-md-12 mt-3  jobType" @if(!isset($product)) style="display:none;" @elseif(isset($product)  && $product->item_type == 'job') style="display:none;" @endif>

                    <label class="form-label">Job</label>
                    <div class="row	">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Select Job Offer/Seeker</label>
                                <select name="jobseeking_or_offering" class="form-control select2 pro_type" id="jobseeking_or_offering" disabled>
                                    <option value="">Job offer/seeker</option>
                                    <option value="job_seeking" {{ isset($product) && ($product->jobseeking_or_offering == 'job_seeking' || $product->jobseeking_or_offering == 'job_skeeing') ? 'selected' : '' }}>Job Seeking</option>
                                    <option value="job_hiring" {{ isset($product) && $product->jobseeking_or_offering == 'job_hiring' ? 'selected' : '' }}>Job Offering</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Category</label>
                                <input type="text" class="form-control" name="job_cat" placeholder="Category"
                                    value="{{isset($product) ? isset($product->venderCategory) && $product->venderCategory->name : ''}}" disabled>
                            </div>
                        </div>
                    </div>
                    {{-- <!-- <div class="jobSeeking" @if(!isset($product)) style="display:none;" @elseif(isset($product)  &&  $product->item_type = 'job') style="display:none;"    @endif> --> --}}
                    <div class="jobSeeking" @if(!isset($product) || (isset($product) && $product->jobseeking_or_offering == 'job_seeking')) style="display:block;" @elseif(isset($product) && $product->item_type == 'job' && $product->jobseeking_or_offering != 'job_seeking') style="display:none;" @endif>
                        <div class="row"  >
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Job Type</label>
                                    <input type="text" class="form-control" name="job_type" placeholder="Job Type"
                                        value="{{isset($product) ? $product->job_type : ''}}" disabled>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Job Model</label>
                                    <input type="text" class="form-control" name="job_model" placeholder="Job Model"
                                        value="{{isset($product) ? $product->job_model : ''}}" disabled>
                                </div>
                            </div>
                        </div>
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
                                    <label class="form-label"> About Yourself</label>
                                    <input type="text" class="form-control" name="about_yourself"
                                        placeholder="Tell us about yourself" value="{{isset($product) ? $product->about_yourself : ''}}" disabled>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Experience Period</label>
                                    <input type="text" class="form-control" name="experience"
                                        placeholder="Experience Period" value="{{isset($product) ? $product->experience : ''}}" disabled>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Asking Salary</label>
                                    <input type="text" class="form-control" name="salary" placeholder="Asking Salary"
                                        value="{{isset($product) ? $product->salary : ''}}" disabled>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Upload CV</label>
                                    <input type="file" class="form-control" name="upload_cv" placeholder="Upload CV"
                                        value="" disabled>
                                </div>
                                @if(isset($product->upload_cv) &&
                                !empty($product->upload_cv))
                                <div class="col-md-6 form-group pt-4">
                                    <a href="{{url('job/cv/'.$product->upload_cv)}}"
                                        download>{{$product->upload_cv}}</a>
                                </div>
                                @endif
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label"> Linked In</label>
                                    <input type="url" class="form-control" name="linkdin_url"
                                        placeholder="Add your linkdIn profile link" value="{{isset($product) ? $product->linkdin_url : '' }}" disabled>
                                </div>
                            </div>
                        </div>
                    </div>
                    
   
                    <div class="joboffer" @if(!isset($product) || (isset($product) && $product->jobseeking_or_offering == 'job_hiring')) style="display:block;" @elseif(isset($product) && $product->item_type == 'job' && $product->jobseeking_or_offering != 'job_hiring') style="display:none;" @endif>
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
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Describe Role</label>
                                    <input type="text" class="form-control" name="describe_job_role" placeholder="Describe the Role"
                                        value="{{isset($product) ? $product->describe_job_role : ''}}" disabled>
                                </div>
                            </div>
                        </div>
                   
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Experience Period</label>
                                    <input type="text" class="form-control" name="experience"
                                        placeholder="Experience Period" value="{{isset($product) ? $product->experience : ''}}" disabled>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Hours Per Week</label>
                                    <input type="number" class="form-control" name="job_hours" min="1"
                                        placeholder="Hours Per Week" value="{{isset($product) ? $product->job_hours : ''}}" disabled>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Salary Range</label>
                                    <input type="text" class="form-control" name="salary"
                                        placeholder="Salary Range" value="{{isset($product) ? $product->salary : ''}}" disabled>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">LinkdIn </label>
                                    <input type="url" class="form-control" name="linkdin_url"
                                        placeholder="Add your linkdIn profile link" value="{{isset($product) ? $product->linkdin_url : '' }}" disabled>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                    
        <!-- job item type end -->    
                
        <!-- service item type -->
                <div class="col-md-12 mt-3 serviceType" @if(!isset($product)) style="display:none;" @elseif(isset($product) && $product->item_type == 'service') style="display:none;"  @endif>
                    <label class="form-label">Service</label>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for ="service name"class="form-label">Service Name </label>
                                <input type="text" class="form-control" name="pname" placeholder="Service Name"
                                    value="{{isset($product) ? $product->pname : ''}}" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Short Description</label>
                                <input type="text" class="form-control" name="short_description" placeholder="Short Description"
                                    value="{{isset($product) ? $product->short_description : ''}}" disabled>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Price</label>
                                <input type="text" class="form-control" name="price" placeholder="Price"
                                    value="{{isset($product) ? $product->price : ''}}" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for ="service name"class="form-label">On Sale </label>
                                <select name="is_onsale" class="form-control select2 " id="is_onsale" disabled>
                                    <option value="" > Yes/No</option>
                                    <option value="1"{{isset($product) && ($product->is_onsale == "1") ? 'selected' : ''}}>Yes
                                    </option>
                                   <option value="0" {{isset($product) && ($product->is_onsale =="0")}}>No</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row discount">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="discount_type" class="form-label">Select Discount Type</label>
                                <select name="discount_type" class="form-control select2 " id="discount_type" disabled>
                                    <option value="" > Select Discount Type</option>
                                    <option value="discount_percent" {{isset($product) && ($product->discount_type =="discount_percent")}}>Discount Percent</option>
                                    <option value="fixed_discount_price" {{isset($product) && ($product->discount_type =="fixed_discount_price")}}>Discount Fix Price</option>
                                </select>
                            </div>
                        </div>
                       
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label"> Discount Percent</label>
                                <input type="number" class="form-control" name="discount_percent" placeholder="discount_percent"
                                    value="{{isset($product) ? $product->discount_percent : ''}}" disabled>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="service_name" class="form-label">Stock Quantity</label>
                                <input type="number" class="form-control" name="in_stock" placeholder="Stock quantity"
                                value="{{ isset($product) ? ($product->in_stock == -1 ? 'infinite' : $product->in_stock) : '' }}" disabled>
                            </div>

                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Set Stock Alert</label>
                                <input type="number" class="form-control" name="stock_alert" placeholder="Short description"
                                    value="{{isset($product) ? $product->stock_alert : ''}}" disabled>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for ="service name"class="form-label">Seo Tags</label>
                                <input type="text" class="form-control" name="seo_tags" placeholder="Seo tags"
                                    value="{{isset($product) ? $product->seo_tags : ''}}" disabled>
                            </div>
                        </div>
                    {{-- </div>

                    <div class="row"> --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label" value="hidden">Return Policy</label>
                                <select name="return_policy_desc" class="form-control select2 return_policy_desc" id="return_policy_desc" disabled>
                                    <option value="" > Select Return Policy</option>
                                    @foreach ($return_policy as $item)
                                    <option value="{{$item->id}}" {{isset($product->return_policy_desc) && $product->return_policy_desc == $item->id ? 'selected' : ''}}>{{$item->title ?? '' }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
        <!-- service item type end -->

        <!-- Product item type start -->
                <div class="col-md-12 mt-3 productType" @if(!isset($product)) style="display:none;" @elseif(isset($product) && $product->item_type == 'product') style="display:none;" @endif>
                    <label class="form-label">Product</label>
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">Product Name</label>
                            <input type="text" class="form-control" name="pname" placeholder="Product Name"
                                value="{{ $product->pname }}" disabled>
                        </div>
                    </div>

                    <div class="col-md-12 mt-2 mb-5 ">
                        <label class="form-label">{{$user->VenCategory->pluck('name')[0] ?? ''}}</label>
                        <div class="row">
                            <div class="col-md-6">
                                @foreach ($categoryies as $key => $item)
                                    <div class="form-group">
                                        <label class="form-label">{{$item->title}}</label>
                                        <select name="cat_id[]" class="form-control select2 pc_1" id="subpc" multiple>
                                            @if (isset($subcategories[$item['id']]))
                                                @foreach ($subcategories[$item['id']] as $val)
                                                    <option value="{{$val->id}}" {{isset($product) && in_array($val->id, explode(',', $product->cat_id)) ? 'selected' : ''}}>{{$val->title}}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">Price</label>
                            <input type="text" class="form-control" name="p_price" placeholder="Price"
                                value="{{$product->p_price}}" disabled>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for ="service name"class="form-label">On Sale </label>
                                <select name="is_onsale" class="form-control select2 " id="is_onsale" disabled>
                                    <option value="" > Yes/No</option>
                                    <option value="1"{{isset($product) && ($product->is_onsale == "1") ? 'selected' : ''}}>Yes
                                    </option>
                                   <option value="0" {{isset($product) && ($product->is_onsale =="0")}}>No</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row discount">
                        <!-- <div class="col-md-6">
                            <div class="form-group">
                                <label for="discount_type" class="form-label">Select Discount Type</label>
                                <select name="discount_type" class="form-control select2 " id="discount_type" disabled>
                                    <option value="" > Select Discount Type</option>
                                    <option value="discount_percent" {{isset($product) && ($product->discount_type =="discount_percent")}}>Discount Percent</option>
                                    <option value="fixed_discount_price" {{isset($product) && ($product->discount_type =="fixed_discount_price")}}>Discount Fix Price</option>
                                </select>
                            </div>
                        </div> -->
                       
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label"> Discount Percent</label>
                                <input type="number" class="form-control" name="discount_percent" placeholder="discount_percent"
                                    value="{{isset($product) ? $product->discount_percent : ''}}" disabled>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for ="service name"class="form-label">Stock/Spot Quantity </label>
                                <input type="number" class="form-control" name="in_stock" placeholder="Stock quantity"
                                value="{{ isset($product) ? ($product->in_stock == -1 ? 'infinite' : $product->in_stock) : '' }}" disabled>
                            </div>
                        </div>
                      

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Set Stock/Spot Alert</label>
                                <input type="number" class="form-control" name="stock_alert" placeholder="Stock/Spot Alert"
                                    value="{{isset($product) ? $product->stock_alert : ''}}" disabled>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for ="service name"class="form-label">Seo Tags</label>
                                <input type="text" class="form-control" name="seo_tags" placeholder="Seo tags"
                                    value="{{isset($product) ? $product->seo_tags : ''}}" disabled>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Short Description</label>
                                <input type="text" class="form-control" name="short_description" placeholder="Short Description"
                                    value="{{isset($product) ? $product->short_description : ''}}" disabled>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label" value="hidden">Return Policy</label>
                                <select name="return_policy_desc" class="form-control select2 return_policy_desc" id="return_policy_desc" disabled>
                                    <option value="" > Select Return Policy</option>
                                    @foreach ($return_policy as $item)
                                    <option value="{{$item->id}}" {{isset($product->return_policy_desc) && $product->return_policy_desc == $item->id ? 'selected' : ''}}>{{$item->title ?? '' }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <label class="form-label">Delivery Size</label>
                    <br>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Who will pay the shipping</label>
                                <select name="shipping_pay" class="form-control  pro_type delivery" disabled>
                                    <option value="">Select Payer</option>
                                    <option value="small_car"
                                        {{ isset($product) && $product->shipping_pay == 'small_car' ? 'selected' : '' }}>
                                        I Will pay the shipping</option>
                                    <option value="need_truck"
                                        {{ isset($product) && $product->shipping_pay == 'customer_pay' ? 'selected' : '' }}>
                                        Customer</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Choose Delivery According To Package Size</label>
                                <select name="delivery_size" class="form-control  pro_type delivery" disabled>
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
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label" value="hidden">Shipping Policy</label>
                                <select name="shipping_policy_desc" class="form-control select2 shipping_policy_desc" id="shipping_policy_desc" disabled>
                                    <option value="" > Select Shipping Policy</option>
                                    @foreach ($shipping_policy as $item)
                                    <option value="{{$item->id}}" {{isset($product->shipping_policy_desc) && $product->shipping_policy_desc == $item->id ? 'selected' : ''}}>{{$item->title ?? '' }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label" value="hidden">PickUp Policy</label>
                                <select name="pickup_policy_id" class="form-control select2 pickup_policy_id" id="pickup_policy_id" disabled>
                                    <option value="" > Select PickUp Policy</option>
                                    @foreach ($pickUp_policy as $item)
                                    <option value="{{$item->id}}" {{isset($product->pickup_policy_id) && $product->pickup_policy_id == $item->id ? 'selected' : ''}}>{{$item->title ?? '' }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <label class="form-label">International Shipping Details</label>
                    <br>
                    <div class="row">
                        @php
                            if(isset($internationalShipping) && $internationalShipping->weight_unit == 'kg' && isset($internationalShipping) && $internationalShipping->units == 'CM'){
                                $unit = 'cm/kg';
                            }else{
                                $unit = 'lb/inch';
                            }
                        @endphp
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Unit of measure</label>
                                <select name="weight_unit" class="form-control  pro_type delivery" disabled>
                                    {{-- <option value="">Select Payer</option> --}}
                                    <option value="cm/kg"
                                        {{ isset($internationalShipping) && $internationalShipping->weight_unit == $unit ? 'selected' : '' }}>
                                        cm/kg</option>
                                    <option value="lb/inch"
                                        {{ isset($internationalShipping) && $internationalShipping->weight_unit == $unit ? 'selected' : '' }}>
                                        lb/inch</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Weight Of the Item</label>
                                <input type="text" class="form-control" name="weight" placeholder="Weight Of the Item" value="{{isset($internationalShipping) ? $internationalShipping->weight : ''}}" disabled>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Select Number Of Packages</label>
                                <input type="text" class="form-control" name="number_of_package" placeholder="Number Of Packages" value="{{isset($internationalShipping) ? $internationalShipping->number_of_package : ''}}" disabled>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Select Type Material  </label>
                                <select name="material" class="form-control select2 pro_type" id="" disabled>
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
                                <label class="form-label">Height </label>
                                <input type="text" class="form-control" name="box_height" placeholder="Box Height" value="{{isset($internationalShipping) ? $internationalShipping->box_height : ''}}" disabled>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Length </label>
                                <input type="text" class="form-control" name="box_length" placeholder="Box Height" value="{{isset($internationalShipping) ? $internationalShipping->box_length : ''}}" disabled>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Width</label>
                                <input type="text" class="form-control" name="box_width" placeholder="Box Height" value="{{isset($internationalShipping) ? $internationalShipping->box_width : ''}}" disabled>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Select Type Of Packaging</label>
                                <select name="type_of_packages" class="form-control select2 pro_type" id="" disabled>
                                    <option value="your_packaging"
                                        {{ isset($internationalShipping) && $internationalShipping->type_of_packages == 'your_packaging' ? 'selected' : '' }}>
                                        Your Packaging</option>
                                    <option value="custom_packaging"
                                        {{ isset($internationalShipping) && $internationalShipping->type_of_packages == 'custom_packaging' ? 'selected' : '' }}>
                                        Custom Packaging</option>
                                </select>
                            </div>
                        </div>
                        
                    </div>

                    <div>
                        <label class="form-label">
                            <h4>Optional Description</h4>
                        </label>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label" value="hidden">Meta Tags</label>
                                    <input type="text" class="form-control" name="meta_tags" placeholder="Meta Tags"
                                        value="{{isset($product) ? $product->meta_tags : ''}}" disabled>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label" value="hidden">Meta Title</label>
                                    <input type="text" class="form-control" name="meta_title" placeholder="Meta Title"
                                        value="{{isset($product) ? $product->meta_title : ''}}" disabled>
                                </div>
                            </div>
                        </div>
        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="service name" class="form-label">Meta Description</label>
                                    <input type="text" class="form-control" name="meta_description"
                                        placeholder="Meta Description"
                                        value="{{isset($product) ? $product->meta_description : ''}}" disabled>
                                </div>
                            </div>
                        </div>
        
                        <div class="row ">
                            <div class="form-group col-md-12">
                                <label for="xy" class="form-label">Long Description</label>
                                <textarea id=""  class="form-control ckeditor" placeholder="Long Description" name="long_description" rows="6"  disabled>{{isset($product) ? $product->long_description : ''}}</textarea>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="form-label mb-3">
                            <h4>Optional Classification
                        </label>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Serial Number</label>
                                    <input type="text" class="form-control" name="serial_number" placeholder="Serial Number"
                                        value="{{isset($product) ? $product->serial_number : '' }}" disabled>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Product Number</label>
                                    <input type="text" class="form-control" name="product_number" placeholder="Product Number"
                                        value="{{isset($product) ? $product->product_number : '' }}" disabled>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Product Code</label>
                                    <input type="text" class="form-control" name="product_code" placeholder="Product Code"
                                        value="{{isset($product)  ? $product->product_code : '' }}" disabled>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Promotion Code</label>
                                    <input type="text" class="form-control" name="promotion_code" placeholder="Promotion Code"
                                        value="{{isset($product) ? $product->promotion_code : '' }}" disabled>
                                </div>
                            </div>
                        </div>
                           
                        <div class="row">
                            <div class="form-group col-md-12">
                                <label for="xy" class="form-label">Package Details</label>
                                <textarea id=""  class="form-control ckeditor" placeholder="Package Details" name="package_detail" rows="6" disabled>{{isset($product)? $product->package_detail : ''}}</textarea>
                            </div>
                        </div>
                      
                    </div>

                    <div class="row">
                        <!-- <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label" value="hidden">Pickup Policy</label>
                                <select name="pickup_policy" class="form-control select2    pickup_policy" id="pickup_policy" disabled>
                                    <option value=""> Select pickup Policy</option>
                                    @foreach ($pickUp_policy as $item)
                                    <option value="{{$item->id}}"
                                        {{isset($product->pickup_policy) && $product->pickup_policy == $item->id ? 'selected' : ''}}>
                                        {{$item->title ?? '' }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div> -->

                        <div class="form-group col-md-6">
                            <label class="form-label">Extra Information</label>
                            <select name="product_type" class="form-control select2 pro_type product_type" disabled>
                                <option value="">Select Product Type</option>
                                <option value="single" {{ isset($product) && $product->product_type == 'single' ? 'selected' : '' }}>I am done</option>
                                <option value="variants" {{ isset($product) && $product->product_type == 'variants' ? 'selected' : '' }}>Variable</option>
                                <option value="booking" {{ isset($product) && $product->product_type == 'booking' ? 'selected' : '' }}> Bookable</option>
                            </select>
                        </div>
                    </div>

                    <div class="VariantsForm" style="display:none;">
                        <div class="col-md-6 pro-single varints_product @if(isset($product) && $product->product_type == 'variants') @else d-none @endif">
                            <label class="form-label">
                                <h4>Variable Product</h4>
                            </label>
                            <div class="form-group">
                                <label class="form-label">Select Attributes</label>
                                <select name="attribute" class="form-control select2" id="select-single-attr" disabled>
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
                            <button class="btn btn-success btn-sm" type="button" id="make_attr_value_selection" disabled>Make attribute
                                value selection
                            </button>
                        </div>
                        <div class="col-md-6 pro-variants">
                            <div class="form-group">
                                <label class="form-label">Select Attributes</label>
                                <select name="attribute" class="form-control select2" id="select-multi-attr" disabled>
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
                            <!-- <button class="btn btn-success btn-sm" type="button" id="make_attr_value_selection_multi" disabled>Make
                                attribute value selection
                            </button> -->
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
                                        <label class="form-label">{{$attr->name ?? ''}}</label>
                                        <select name="attrvalid[{{$attr->id ?? ''}}][]" class="form-control select2" id="selectattr"
                                            multiple="" disabled>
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
                                        <!-- <label class="form-label">{{isset($attr->name)}}</label> -->
                                        <label class="form-label">Size</label>

                                        <select name="{{isset($attr->slug)}}[]" class="form-control select2" id="selectattr" multiple="" disabled>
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
                            <!-- <div class="row make-variation">
                                @isset($product)
                                @if($product->product_type == "variants")
                                <div class="col-md-3">
                                    <button class="btn btn-success btn-sm mb-2" type="button" id="make_variantions" disabled>Make Variantions</button>
                                </div>
                                @endif
                                @endisset
                            </div> -->
                        </div>
        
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
                                            <!-- <th>Action</th> -->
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
                                            <!-- <th>Action</th> -->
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
                                                    name="variant_sku[{{$key}}][]" disabled>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control" value="{{$pval->variant_price}}"
                                                    name="variant_price[{{$key}}][]" disabled>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control" value="{{$pval->variant_stock}}"
                                                    name="variant_stock[{{$key}}][]" disabled>
                                            </td>
                                            <td>
                                                <img src="{{url('products/gallery')}}/{{json_decode($pval->variant_images)[0]}}"
                                                    style="height:50px">
                                                <!-- <input type="hidden" name="prv_img[{{$key}}][]"
                                                    value="{{($pval->variant_images)}}" disabled> -->
                                                <!-- <input type="" class="form-control" value=""
                                                    name="variant_images[{{$key}}][]" disabled> -->
                                                {{-- <input type="hidden" name="variant_id[{{$key}}][]" value="{{$key}}"> --}}
                                                <input type="hidden" name="variant_value[{{$key}}][]"
                                                    value="{{json_decode(json_encode($pval->variant_value))}}" disabled>
                                            </td>
                                            <!-- <td>
                                                <button class="delete_variant fa fa-trash btn btn-danger btn-sm" data-row="1" disabled>
                                                </button>
                                            </td> -->
                                        </tr>
                                        @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        @endif
                        @endif
                        
                    </div>

                    <div class=" row form-group">
                        <div class="col-md-6">
                            <label class="form-label">Bookable Product Type</label>
                            <select name="booking_product_type" class="form-control select2 pro_type"  disabled>
                                <!-- <option value="">Select Item Type</option> -->
                                <option value="appointment"
                                    {{isset($product) && ($product->booking_product_type == "appointment") ? 'selected' : ''}}>Appointment
                                </option>
                                <option value="monthly_program"
                                    {{isset($product) && ($product->booking_product_type == "monthly_program") ? 'selected' : ''}}>Monthly Program
                                </option>
                                <option value="academic_program" {{isset($product) && ($product->booking_product_type == "academic_program") ? 'selected' : ''}}>Academic Program
                                </option>
                                <option value="tour_travel"{{isset($product) && ($product->booking_product_type == "tour_travel") ? 'selected' : ''}}>Tour Travel
                                </option>
                                <option value="webinar"
                                    {{isset($product) && ($product->booking_product_type == "webinar") ? 'selected' : ''}}>
                                    Webinar</option>
                                <option value="seminar"
                                    {{isset($product) && ($product->booking_product_type == "seminar") ? 'selected' : ''}}>
                                    Seminar</option>
                            </select>
                        </div>
                    </div>
                    <!-- <div class="bookabelForm" style="display:none;">
                        <label class="form-label">Bookable Product Type</label>
                        <div class="row">
                            <div class="form-group col-md-6">
                                <div class="form-check form-check-inline border border-primary  w-50 py-2">
                                    <input class="form-check-input booking_product_type" type="radio" name="booking_product_type" value="appointment"
                                        {{isset($product) && ($product->booking_product_type == "appointment") ? 'checked' : ''}} disabled>
                                    <label class="form-check-label" for="giveawayRadio"><b>Appointment</b></label>
                                    <br />
                                </div>
                                <div class="form-check form-check-inline border border-primary w-50 py-2 ">
                                    <input class="form-check-input booking_product_type" type="radio" name="booking_product_type" value="monthly_program"
                                        {{isset($product) && ($product->booking_product_type == "monthly_program") ? 'checked' : ''}} disabled>
                                    <label class="form-check-label" for="productRadio">Monthly Program</label>
                                </div>
                                <div class="form-check form-check-inline border border-primary w-50 py-2 ">
                                    <input class="form-check-input booking_product_type" type="radio" name="booking_product_type" value="academic_program"
                                        {{isset($product) && ($product->booking_product_type == "academic_program") ? 'checked' : ''}} disabled>
                                    <label class="form-check-label" for="academic_program">Academic Program</label>
                                </div>
                                <div class="form-check form-check-inline border border-primary w-50 py-2 ">
                                    <input class="form-check-input booking_product_type " type="radio" name="booking_product_type" value="tour_travel"
                                        {{isset($product) && ($product->booking_product_type == "tour_travel") ? 'checked' : ''}} disabled>
                                    <label class="form-check-label" for="tour_travel">Tour Travel</label>
                                </div>
                                <div class="form-check form-check-inline border border-primary w-50 py-2 ">
                                    <input class="form-check-input booking_product_type" type="radio" name="booking_product_type" value="webinar"
                                        {{isset($product) && ($product->booking_product_type == "webinar") ? 'checked' : ''}} disabled>
                                    <label class="form-check-label" for="Webinar">Webinar</label>
                                </div>
                                <div class="form-check form-check-inline border border-primary w-50 py-2 ">
                                    <input class="form-check-input booking_product_type" type="radio" name="booking_product_type" value="seminar"
                                        {{isset($product) && ($product->booking_product_type == "seminar") ? 'checked' : ''}} disabled>
                                    <label class="form-check-label" for="seminar">seminar</label>
                                </div>
        
                                <b><span id="itemType"></span></b>
                            </div>
                        </div>
                    </div> -->

                    @if(($product->booking_product_type == 'appointment') ||($product->booking_product_type == 'academic_program'))
                    <div class="col-md-12 mt-2 mb-5 booking-product " style="display:none;">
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
                                            <input type="radio" id="check" name="availability_product[{{$i}}][group1]"  value="date" {{isset($avail_product->type) && ($avail_product->type == "date") ? 'checked' : ''}} disabled>
                                            <span class="slider round"></span>
                                        </label>
                                        <label for="scales"> Single Date</label>
                                    </div>
                                    <div class="col-md-2 checkbox-margin">
                                        <label class="switch">
                                            <input type="radio" id="date-range" name="availability_product[{{$i}}][group1]" value="range" {{isset($avail_product->type) && ($avail_product->type == "range") ? 'checked' : ''}} disabled>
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
                                                    <input type='date' class='form-control' name="availability_product[{{$i}}][from_date]" value="{{!empty($avail_product->from_date) ? $avail_product->from_date : ''}}" disabled>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for='name'>To date</label>
                                                    <input type='date' class='form-control' name="availability_product[{{$i}}][to_date]" value="{{!empty($avail_product->to_date) ? $avail_product->to_date : ''}}" disabled>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-2 date-range{{$i}}3">
                                        <div class="form-group">
                                            <label class="">Qty</label>
                                            <input type="number" name="availability_product[{{$i}}][qty]" value="{{!empty($avail_product->qty) ? $avail_product->qty : ''}}" class="form-control" disabled>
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
                                            <input type="radio" id="check" name="availability_product[1][group1]" onclick='showmoreonclick(".date-range1",".date-range2",".date-range3",this)' value="date" disabled>
                                            <span class="slider round"></span>
                                        </label>
                                        <label for="scales"> Single Date</label>
                                    </div>
                                    <div class="col-md-1 checkbox-margin">
                                        <label class="switch">
                                            <input type="radio" id="date-range" name="availability_product[1][group1]" onclick='showmoreonclick(".date-range1",".date-range2",".date-range3",this)' value="range" disabled>
                                            <span class="slider round"></span>
                                        </label>
                                        <label for="scales">Date Range</label>
                                    </div>
                                    <div class="col-md-4 date-range1" style="display: none;">
                                        <div class="form-group">
                                            <label for='name'>Date</label>
                                            <input type='date' class='form-control' name="availability_product[1][single_date]" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-4 date-range2" style="display: none;">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for='name'>From date</label>
                                                    <input type='date' class='form-control' name="availability_product[1][from_date]" disabled>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for='name'>To date</label>
                                                    <input type='date' class='form-control' name="availability_product[1][to_date]" disabled>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-2 date-range3" style="display: none;">
                                        <div class="form-group">
                                            <label class="">Qty</label>
                                            <input type="number" name="availability_product[1][qty]" value="" class="form-control" disabled>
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
                                            <input type="radio" id="check" name="availability_product[{{$i}}][group1]" onclick='muktipleonclick(".date-range{{$inew}}1",".date-range{{$inew}}2",".date-range{{$inew}}3",this)' value="multipleDate" {{isset($avail_product->type) && ($avail_product->type == "multipleDate") ? 'checked' : ''}} disabled>
                                            <span class="slider round"></span>
                                        </label>
                                        <label for="scales"> Single Date</label>
                                    </div>
                                    <div class="col-md-2 checkbox-margin">
                                        <label class="switch">
                                            <input type="radio" id="date-range" name="availability_product[{{$i}}][group1]" onclick='muktipleonclick(".date-range{{$inew}}1",".date-range{{$inew}}2",".date-range{{$inew}}3",this)' value="mulipleRange" {{isset($avail_product->type) && ($avail_product->type == "mulipleRange") ? 'checked' : ''}} disabled>
                                            <span class="slider round"></span>
                                        </label>
                                        <label for="scales">Date Range</label>
                                    </div>
                                    <div class="col-md-4 date-range{{$i}}1" style=" <?php echo isset($avail_product->type) && ($avail_product->type == 'date') ? 'display: block;' : 'display: none;'; ?> ">
                                        <div class="form-group">
                                            <label for='name'>Date</label>
                                            <input type='date' class='form-control' name="availability_product[{{$i}}][single_date]" value="{{isset($avail_product->from_date) ? $avail_product->from_date : ''}}" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-4 date-range{{$i}}2" style=" <?php echo isset($avail_product->type) && ($avail_product->type == 'range') ? 'display: block;' : 'display: none;'; ?>" >
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for='name'>From date</label>
                                                    <input type='date' class='form-control' name="availability_product[{{$i}}][from_date]" value="{{!empty($avail_product->from_date) ? $avail_product->from_date : ''}}" disabled>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for='name'>To date</label>
                                                    <input type='date' class='form-control' name="availability_product[{{$i}}][to_date]" value="{{!empty($avail_product->to_date) ? $avail_product->to_date : ''}}" disabled>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-2 date-range{{$i}}3">
                                        <div class="form-group">
                                            <label class="">Qty</label>
                                            <input type="number" name="availability_product[{{$i}}][qty]" value="{{!empty($avail_product->qty) ? $avail_product->qty : ''}}" class="form-control" disabled>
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
                                    <div class="col-md-1 ">
                                        <label class="switch">
                                            <input type="radio" id="check" name="availability_product[1][group1]" onclick='muktipleonclick(".date-range1",".date-range2",".date-range3",this)' value="date">
                                            <span class="slider round"></span>
                                        </label>
                                        <label for="scales"> Single Date</label>
                                    </div>
                                    <div class="col-md-1 ">
                                        <label class="switch">
                                            <input type="radio" id="date-range" name="availability_product[1][group1]" onclick='muktipleonclick(".date-range1",".date-range2",".date-range3",this)' value="range" disabled>
                                            <span class="slider round"></span>
                                        </label>
                                        <label for="scales">Date Range</label>
                                    </div>
                                    <div class="col-md-4 date-range1" style="display: none;">
                                        <div class="form-group">
                                            <label for='name'>Date</label>
                                            <input type='date' class='form-control' name="availability_product[1][single_date]" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-4 date-range2" style="display: none;">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for='name'>From date</label>
                                                    <input type='date' class='form-control' name="availability_product[1][from_date]" disabled>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for='name'>To date</label>
                                                    <input type='date' class='form-control' name="availability_product[1][to_date]" disabled>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-2 date-range3" style="display: none;">
                                        <div class="form-group">
                                            <label class="">Qty</label>
                                            <input type="number" name="availability_product[1][qty]" value="" class="form-control" disabled>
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
                      
                    </div>

                    <div class="bookabeltime" >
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
                            @if(count($vendor_availability)>0)
                                @foreach($vendor_availability as $value)
                                    <input type="hidden" name="vendor_available_id[]" value="{{ $value->id }}" >
    
                                    <div class="row">
                                        <div class="form-group col-md-3">
                                            <div class="form-check">
                                                <label class="form-check-label text-muted">
                                                    <input class="form-check-input" type="checkbox" name="weekday[{{$value->week_day}}]"
                                                        {{ $value->status == 1 ? 'checked' : '' }} value="1"> {{ $week_arr[$value->week_day] }} disabled
                                                </label>
                                            </div>
                                        </div>
    
                                        <div class="form-group col-md-2">
                                            <input type="time" name="start_time[{{$value->week_day}}]" class="form-control"
                                                value="{{ $value->start_time }}" disabled>
                                        </div>
    
                                        <div class="form-group col-md-2">
                                            <input type="time" name="end_time[{{$value->week_day}}]" class="form-control"
                                                value="{{ $value->end_time }}" disabled>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <input type="time" name="start_break_time[{{$value->week_day}}]" class="form-control" value="{{$value->start_break_time}}" disabled>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <input type="time" name="end_break_time[{{$value->week_day}}]" class="form-control" value="{{$value->end_break_time}}" disabled>
                                        </div>  
                                    </div>
                                @endforeach
                            @else
                                @for($i=1; $i<=7; $i++) 
                                    <div class="row">
                                        <div class="form-group col-md-3">
                                            <div class="form-check">
                                                <label class="form-check-label text-muted">
                                                    <input class="form-check-input" type="checkbox" name="weekday[{{$i}}]"
                                                        {{ old('weekday[$i]') ? 'checked' : '' }} value="1" disabled> {{ $week_arr[$i] }}
                                                </label>
                                            </div>
                                        </div>
    
                                        <div class="form-group col-md-2">
                                            <input type="time" name="start_time[{{$i}}]" class="form-control" value="09:00" disabled>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <input type="time" name="end_time[{{$i}}]" class="form-control" value="17:00" disabled>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <input type="time" name="start_break_time[{{$i}}]" class="form-control" value="09:00" disabled>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <input type="time" name="end_break_time[{{$i}}]" class="form-control" value="17:00" disabled>
                                        </div>
                                    </div>
                                @endfor
                            @endif
                        </div>
                    </div>
                    <div class="bookableduration" >
                        <label class="form-label">Service Time</label>
                        <div class="row">
                            <div class="col-md-3">
                                <label class="form-label">Start Time</label>
                                <input type="time" name="service_start_time"
                                    value="{{isset($product) ? $product->service_start_time : '' }}" class='form-control'
                                    id="service-start" disabled>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">End Time</label>
                                <input type="time" name="service_end_time"
                                    value="{{isset($product) ? $product->service_end_time : '' }}" class='form-control'
                                    id="service-end" disabled>
                            </div>
                            <div class="col-md-3">
                            
                                <label class="form-label">Service Duration (minutes)</label>
                                <input type="number" name="service_duration"
                                    value="{{isset($product) ? $product->service_duration : '' }}" class='form-control' id="interval" disabled>
                            </div>
                            <!-- <div class="col-md-2">
                                <button type="button" class="btn btn-success create-sloat">Create Slot</button>
                            </div> -->
                        </div>
                        
                    </div>

                    <div class="appointementOptional" >
                        <label class="form-label">Optional Details</label>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Location</label>
                                    <input type="text" class="form-control" name="bookable_product_location" placeholder="Location"
                                        value="{{isset($product) ? $product->bookable_product_location : '' }}" disabled>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Host Name</label>
                                    <input type="text" class="form-control" name="appointement_host_name" placeholder="Host Name"
                                        value="{{(isset($product) && $product->booking_product_type=='appointment') ? $product->host_name : '' }}" disabled>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Program Name </label>
                                    <input type="text" class="form-control" name="program_name" placeholder="Program Name"
                                        value="{{(isset($product) && $product->booking_product_type=='appointment') ? $product->program_name : '' }}" disabled>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Program Goal </label>
                                    <input type="text" class="form-control" name="program_goal" placeholder="Program Goal"
                                        value="{{(isset($product) && $product->booking_product_type=='appointment') ? $product->program_goal : '' }}" disabled>
                                </div>
                            </div>
                        </div>
                        <div class="row form-group">
                            <div class="col-md-12">
                                <label for="xy" class="form-label">Program Description</label><br>
                                <textarea id="" class="form-control ckeditor" disabled
                                    name="program_desc">{{(isset($product) && $product->booking_product_type=='appointment') ? $product->program_desc : '' }}</textarea>
                            </div>
                        </div>
                    </div>
                    <div class="sponsor">
                        <label class="form-label">Sponsors </label>
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label class="form-label">Select Sponsor</label>
                                <select name="product_sponsors_id[]" class="form-control select2" id="" >
                                    <option value="">Select Sponsor</option>
                                
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="elgibalCustomer">
                        <label class="form-label"><h4> Eligible Customers </h4> </label>
                        <label class="form-label">Age Range</label>
                        <div class="row">
                            <div class=" form-group col-md-6">
                                <label for="startAge">Minimum Age:</label>
                                <input type="number" name="eligible_min_age" class="form-control customerMinAge" min="1"
                                    placeholder="Minimum Age"
                                    value="{{isset($product) ? $product->eligible_min_age : ''}}" disabled>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="endAge">Maximum Age:</label>
                                <input type="number" name="eligible_max_age" class="form-control customerMaxAge" min="1"
                                    placeholder="Maximum Age"
                                    value="{{isset($product) ? $product->eligible_max_age : ''}}" disabled>
                                
                            </div>

                        </div>
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label class="form-label">This Program is for</label>
                                <select name="eligible_gender" class="form-control select2" id="" disabled>
                                    <option value="">Program For</option>
                                    <option value="Male Only"
                                        {{(isset($product) && $product->booking_product_type=='appointment' && $product->eligible_gender =='Male Only' ) ? 'selected' : ''}}>
                                        Male only</option>
                                    <option value="Female Only"
                                        {{(isset($product) && $product->booking_product_type=='appointment') && $product->eligible_gender =='Female Only' ? 'selected' : ''}}>
                                        Female only</option>
                                    <option value="Both"
                                        {{(isset($product) && $product->booking_product_type=='appointment') && $product->eligible_gender =='Both'? 'selected' : ''}}>
                                        Both</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    @endif

                @if($product->booking_product_type == 'monthly_program') 
                    <div class="monthlyDate" >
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
                                            <input type="radio" id="check" name="availability_product[{{$i}}][group1]" value="date"
                                                {{isset($avail_product->type) && ($avail_product->type == "date") ? 'checked' : ''}}>
                                            <span class="slider round"></span>
                                        </label>
                                        <label for="scales"> Single Date</label>
                                    </div>
                                    <div class="col-md-2 checkbox-margin">
                                        <label class="switch">
                                            <input type="radio" id="date-range" name="availability_product[{{$i}}][group1]"
                                                value="range"
                                                {{isset($avail_product->type) && ($avail_product->type == "range") ? 'checked' : ''}}>
                                            <span class="slider round"></span>
                                        </label>
                                        <label for="scales">Date Range</label>
                                    </div>
                                    <div class="col-md-4 date-range{{$i}}1"
                                        style=" <?php echo isset($avail_product->type) && ($avail_product->type == 'date') ? 'display: block;' : 'display: none;'; ?> ">
                                        <div class="form-group">
                                            <label for='name'>Date</label>
                                            <input type='date' class='form-control' name="availability_product[{{$i}}][single_date]"
                                                value="{{isset($avail_product->from_date) ? $avail_product->from_date : ''}}">
                                        </div>
                                    </div>
                                    <div class="col-md-4 date-range{{$i}}2"
                                        style=" <?php echo isset($avail_product->type) && ($avail_product->type == 'range') ? 'display: block;' : 'display: none;'; ?>">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for='name'>From date</label>
                                                    <input type='date' class='form-control'
                                                        name="availability_product[{{$i}}][from_date]"
                                                        value="{{!empty($avail_product->from_date) ? $avail_product->from_date : ''}}">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for='name'>To date</label>
                                                    <input type='date' class='form-control' name="availability_product[{{$i}}][to_date]"
                                                        value="{{!empty($avail_product->to_date) ? $avail_product->to_date : ''}}">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-2 date-range{{$i}}3">
                                        <div class="form-group">
                                            <label class="">Qty</label>
                                            <input type="number" name="availability_product[{{$i}}][qty]"
                                                value="{{!empty($avail_product->qty) ? $avail_product->qty : ''}}" class="form-control">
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
                                            <input type="radio" id="check" name="availability_product[1][group1]"
                                                onclick='showmoreonclick(".date-range1",".date-range2",".date-range3",this)'
                                                value="date">
                                            <span class="slider round"></span>
                                        </label>
                                        <label for="scales"> Single Date</label>
                                    </div>
                                    <div class="col-md-1 checkbox-margin">
                                        <label class="switch">
                                            <input type="radio" id="date-range" name="availability_product[1][group1]"
                                                onclick='showmoreonclick(".date-range1",".date-range2",".date-range3",this)'
                                                value="range">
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
                                                {{ $value->status == 1 ? 'checked' : '' }} value="1" disabled> {{ $week_arr[$value->week_day] }}
                                        </label>
                                    </div>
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
                        </div>
                        @endfor
                        @endif
                    </div>
                    </div>
               

                <div class="monthDuration" >
                    <label class="form-label">
                        <h4>Duration and Spots</h4>
                    </label>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Start Time</label>
                                <input type="time" name="month_service_start_time"
                                    value="{{(isset($product) && $product->booking_product_type=='appointment') ? $product->service_start_time : '' }}"
                                    class='form-control' id="service-start" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Spots</label>
                            <input type="number" name="spot" min="1" value="" class='form-control' disabled>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Service Duration (minutes)</label>
                                <input type="number" name="service_duration"
                                    value="{{(isset($product) && $product->booking_product_type=='appointment') ? $product->service_duration : '' }}"
                                    class='form-control' id="interval" disabled>
                            </div>
                        </div>


                    </div>
                </div>
                <div class="sponsor">
                    <label class="form-label">Sponsors </label>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label class="form-label">Select Sponsor</label>
                            <select name="product_sponsors_id[]" class="form-control select2" multiple disabled>
                                @foreach($product->getSponsor() as $sponsor)
                                    <option value="{{ $sponsor->id }}" selected>
                                        {{ $sponsor->sponsor_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="monthlyOptional" >
                    <label class="form-label">Optional Details</label>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Location</label>
                                <input type="text" class="form-control" name="monthly_bookable_product_location" placeholder="Location"
                                    value="{{(isset($product) && $product->booking_product_type=='monthly_program') ? $product->bookable_product_location : '' }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="monthly_seminar_full_refund" value="1" disabled>
                                <label class="form-check-label mt-4" for="refund">I will set it the location later.
                                    I agree to that a full refund will be mandatory in case if the customer request a refund because of
                                    the missing information. </label>
                            </div>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Host Name</label>
                                <input type="text" class="form-control" name="monthly_host_name" placeholder="Host Name"
                                    value="{{(isset($product) && $product->booking_product_type=='monthly_program') ? $product->host_name : '' }}" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Program Name </label>
                                <input type="text" class="form-control" name="monthly_program_name" placeholder="Program Name"
                                    value="{{(isset($product) && $product->booking_product_type=='monthly_program') ? $product->program_name : '' }}" disabled>
                            </div>
                        </div>

                    </div>
                   <div class="row">
                        <div class="col-md-12 form-group">
                            <label for="xy" class="form-label">Program Description</label>  
                            <textarea id="" class="form-control ckeditor"
                                name="monthly_program_desc" disabled>{{(isset($product)&& $product->booking_product_type =='monthly_program') ? $product->program_desc : ''}}</textarea>
                        </div>        
                    </div>
                    <div class="monthlyElgibalCustomer" >
                        <label class="form-label">Eligible Customers</label>
                        <label class="form-label">Age Range</label>
                        <div class="row">
                            <div class=" form-group col-md-6">
                                <label for="startAge">Minimum Age:</label>
                                <input type="number" name="monthly_min_age" class="form-control customerMinAge" min="1"
                                    placeholder="Minimum Age"
                                    value="{{(isset($product) && $product->booking_product_type=='monthly_program') ? $product->eligible_min_age : ''}}" disabled>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="endAge">Maximum Age:</label>
                                <input type="number" name="monthly_max_age" class="form-control customerMaxAge" min="1"
                                    placeholder="Maximum Age"
                                    value="{{(isset($product) && $product->booking_product_type=='monthly_program') ? $product->eligible_max_age : ''}}" disabled>
                                <b><span class="customerMaxAge"></span></b>
                            </div>

                        </div>
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label class="form-label">This Program is for</label>
                                <select name="monthly_eligible_gender" class="form-control select2" disabled>
                                     <option value="">Program For</option>
                                    <option value="Male Only" {{isset($product) && $product->eligible_gender =='Male Only' ? 'selected' : ''}}> Male only</option>
                                    <option value="Female Only" {{isset($product) && $product->eligible_gender =='Female Only' ? 'selected' : ''}}> Female only</option>
                                    <option value="Both" {{isset($product) && $product->eligible_gender =='Both' ? 'selected' : ''}}> Both
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- tour and travel start -->
                @if($product->booking_product_type == 'tour_travel')
                <div class="tourTravel" >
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
                                        <input type="radio" id="check" name="availability_product[{{$i}}][group1]" value="date"
                                            {{isset($avail_product->type) && ($avail_product->type == "date") ? 'checked' : ''}}>
                                        <span class="slider round"></span>
                                    </label>
                                    <label for="scales"> Single Date</label>
                                </div>
                                <div class="col-md-2 checkbox-margin">
                                    <label class="switch">
                                        <input type="radio" id="date-range" name="availability_product[{{$i}}][group1]" value="range"
                                            {{isset($avail_product->type) && ($avail_product->type == "range") ? 'checked' : ''}}>
                                        <span class="slider round"></span>
                                    </label>
                                    <label for="scales">Date Range</label>
                                </div>
                                <div class="col-md-4 date-range{{$i}}1"
                                    style=" <?php echo isset($avail_product->type) && ($avail_product->type == 'date') ? 'display: block;' : 'display: none;'; ?> ">
                                    <div class="form-group">
                                        <label for='name'>Date</label>
                                        <input type='date' class='form-control' name="availability_product[{{$i}}][single_date]"
                                            value="{{isset($avail_product->from_date) ? $avail_product->from_date : ''}}">
                                    </div>
                                </div>
                                <div class="col-md-4 date-range{{$i}}2"
                                    style=" <?php echo isset($avail_product->type) && ($avail_product->type == 'range') ? 'display: block;' : 'display: none;'; ?>">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for='name'>From date</label>
                                                <input type='date' class='form-control' name="availability_product[{{$i}}][from_date]"
                                                    value="{{!empty($avail_product->from_date) ? $avail_product->from_date : ''}}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for='name'>To date</label>
                                                <input type='date' class='form-control' name="availability_product[{{$i}}][to_date]"
                                                    value="{{!empty($avail_product->to_date) ? $avail_product->to_date : ''}}">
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
                                        <input type="radio" id="check" name="availability_product[1][group1]"
                                            onclick='showmoreonclick(".date-range1",".date-range2",".date-range3",this)' value="date">
                                        <span class="slider round"></span>
                                    </label>
                                    <label for="scales"> Single Date</label>
                                </div>
                                <div class="col-md-1 checkbox-margin">
                                    <label class="switch">
                                        <input type="radio" id="date-range" name="availability_product[1][group1]"
                                            onclick='showmoreonclick(".date-range1",".date-range2",".date-range3",this)' value="range">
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
                    <label class="form-label">Places</label>
                    <div class="row">
                        <div class="col-md-6">
                           
                            <div class="form-group">
                                <label class="form-label">From Location</label>
                                <input type="text" name="from_location"
                                    value="{{(isset($product) && $product->booking_product_type=='tour_travel') ? $product->from_location : '' }}"
                                    class="form-control" id="fromLocation">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Extra Notes</label>
                                <input type="text" name="from_extra_notes" class="form-control"
                                    value="{{(isset($product) && $product->booking_product_type=='tour_travel') ? $product->from_extra_notes : '' }}">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">To Location</label>
                                <input type="text" name="to_location" class="form-control" id="toLocation"
                                    value="{{(isset($product) && $product->booking_product_type=='tour_travel') ? $product->to_location : '' }}">
                            </div>
                          
                        </div>

                        <!-- <div class="form-check form-check-inline">
                            <label>
                                <input type="checkbox" class="form-check-input" id="sameAsAbove" />Same as above:
                            </label>
                          
                        </div> -->
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Extra Notes</label>
                                <input type="text" name="to_extra_notes"
                                    value="{{(isset($product) && $product->booking_product_type=='tour_travel') ? $product->to_extra_notes : '' }}"
                                    class="form-control">
                            </div>
                        </div>
                    </div>
                </div> 
                <div class="travelOptional">
                    <label class="form-label">Optional Details</label>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Location</label>
                                <input type="text" class="form-control" name="location" placeholder="Location"
                                    value="{{isset($product) ? $product->location : '' }}">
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
                       <div class="col-md-12">
                        <label for="xy" class="form-label">Program Description</label><br>
                            <textarea id="" class="form-control ckeditor"
                                name="travel_program_desc">{{(isset($product) && $product->booking_product_type=='tour_travel') ? $product->program_desc : '' }}</textarea>
                        </div>
                    </div>
                   
                </div>

               
                <div class="sponsor">
                    <label class="form-label">Sponsors </label>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label class="form-label">Select Sponsor</label>
                            <select name="product_sponsors_id[]" class="form-control select2" multiple disabled>
                                @foreach($product->getSponsor() as $sponsor)
                                    <option value="{{ $sponsor->id }}" selected>
                                        {{ $sponsor->sponsor_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>


                <div class="travelElgibalCustomer" style="display:none">
                    <label class="form-label">Eligible Customers</label>
                    <label class="form-label">Age Range</label>
                    <div class="row">
                        <div class=" form-group col-md-6">
                            <label for="startAge">Minimum Age:</label>
                            <input type="number" name="travel_min_age" class="form-control customerMinAge" min="1"
                                placeholder="Minimum Age"
                                value="{{(isset($product)&& $product->booking_product_type =='tour_travel') ? $product->eligible_min_age : ''}}">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="endAge">Maximum Age:</label>
                            <input type="number" name="travel_max_age" class="form-control customerMaxAge" min="1"
                                placeholder="Maximum Age"
                                value="{{(isset($product)&& $product->booking_product_type =='tour_travel') ? $product->eligible_max_age : ''}}">
                            <b><span class="customerMaxAge"></span></b>
                        </div>

                    </div>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label class="form-label">This Program is for</label>
                            <select name="travel_eligible_gender" class="form-control select2" id="">
                                <option value="">Program For</option>
                                <option value="Male Only" {{isset($product) && $product->eligible_gender =='Male Only' ? 'selected' : ''}}> Male
                                    only</option>
                                <option value="Female Only" {{isset($product) && $product->eligible_gender =='Female Only' ? 'selected' : ''}}>
                                    Female only</option>
                                <option value="Both" {{isset($product) && $product->eligible_gender =='Both' ? 'selected' : ''}}> Both
                                </option>
                            </select>
                        </div>
                    
                    </div>
                </div>
                @endif
                <!-- webinar start -->

                @if($product->booking_product_type == 'webinar') 
                <div class="webinarDate">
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
                                        <input type="radio" id="check" name="availability_product[{{$i}}][group1]" value="date"
                                            {{isset($avail_product->type) && ($avail_product->type == "date") ? 'checked' : ''}} disabled>
                                        <span class="slider round"></span>
                                    </label>
                                    <label for="scales"> Single Date</label>
                                </div>
                                <div class="col-md-2 checkbox-margin">
                                    <label class="switch">
                                        <input type="radio" id="date-range" name="availability_product[{{$i}}][group1]" value="range"
                                            {{isset($avail_product->type) && ($avail_product->type == "range") ? 'checked' : ''}} disabled>
                                        <span class="slider round"></span>
                                    </label>
                                    <label for="scales">Date Range</label>
                                </div>
                                <div class="col-md-4 date-range{{$i}}1"
                                    style=" <?php echo isset($avail_product->type) && ($avail_product->type == 'date') ? 'display: block;' : 'display: none;'; ?> ">
                                    <div class="form-group">
                                        <label for='name'>Date</label>
                                        <input type='date' class='form-control' name="availability_product[{{$i}}][single_date]"
                                            value="{{isset($avail_product->from_date) ? $avail_product->from_date : ''}}"disabled>
                                    </div>
                                </div>
                                <div class="col-md-4 date-range{{$i}}2"
                                    style=" <?php echo isset($avail_product->type) && ($avail_product->type == 'range') ? 'display: block;' : 'display: none;'; ?>">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for='name'>From date</label>
                                                <input type='date' class='form-control' name="availability_product[{{$i}}][from_date]"
                                                    value="{{!empty($avail_product->from_date) ? $avail_product->from_date : ''}}" disabled>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for='name'>To date</label>
                                                <input type='date' class='form-control' name="availability_product[{{$i}}][to_date]"
                                                    value="{{!empty($avail_product->to_date) ? $avail_product->to_date : ''}}" disabled>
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
                                        <input type="radio" id="check" name="availability_product[1][group1]"
                                            onclick='showmoreonclick(".date-range1",".date-range2",".date-range3",this)' value="date">
                                        <span class="slider round"></span>
                                    </label>
                                    <label for="scales"> Single Date</label>
                                </div>
                                <div class="col-md-1 checkbox-margin">
                                    <label class="switch">
                                        <input type="radio" id="date-range" name="availability_product[1][group1]"
                                            onclick='showmoreonclick(".date-range1",".date-range2",".date-range3",this)' value="range">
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
                            @for($i=1; $i<=7; $i++) <div class="row">
                                <div class="form-group col-md-3">
                                    <div class="form-check">
                                        <label class="form-check-label text-muted">
                                            <input class="form-check-input " type="checkbox" name="weekday[{{$i}}]"
                                                {{ old('weekday[$i]') ? 'checked' : '' }} value="1" disabled> {{ $week_arr[$i] }}
                                        </label>
                                    </div>
                                </div>
                        </div>
                        @endfor
                        @endif
                    </div>
                </div>
                <div class="webinarMeeting " >
                    <label class="form-label">Webinar</label>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label class="form-label">Webinar Metting Platform</label>
                            <select name="meeting_platform" class="form-control select2 pro_type  " disabled>
                                <option value="">Select Platform </option>
                                <option value="zoom" {{ isset($product) && $product->meeting_platform == 'zoom' ? 'selected' : '' }}>
                                    Zoom</option>
                                <option value="google_meet"
                                    {{ isset($product) && $product->meeting_platform == 'google_meet' ? 'selected' : '' }}>
                                    Google Meet</option>

                            </select>
                            <!-- <b><span id="extraInformation" ></span></b> -->
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Spots</label>
                            <input type="number" name="webinar_spot" min="1" value="" class='form-control' disabled>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Start Time</label>
                                <input type="time" name="webinar_service_start_time"
                                    value="{{(isset($product) && $product->booking_product_type=='webinar') ? $product->service_start_time : '' }}"
                                    class='form-control' id="service-start" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">End Time</label>
                                <input type="time" name="webinar_service_end_time"
                                    value="{{(isset($product) && $product->booking_product_type=='webinar') ? $product->service_end_time : '' }}"
                                    class='form-control' id="service-end" disabled>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group ">
                                <label class="form-label">Extra Notes</label>
                                <input type="text" name="webinar_timing_extra_notes"
                                    value="{{(isset($product) && $product->booking_product_type=='webinar') ? $product->timing_extra_notes : '' }}"
                                    class='form-control' disabled>
                            </div>
                        </div>
                    </div>
                    <label class="form-label">Add Different Timing For Specific Dates</label>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label class="form-label">Webinar Metting Platform</label>
                            <select name="webianr_timing_meeting_platform" class="form-control select2 pro_type  " disabled>
                                <option value="">Select Platform </option>
                                <option value="zoom" {{ isset($product) && $product->meeting_platform == 'zoom' ? 'selected' : '' }}>
                                    Zoom</option>
                                <option value="google_meet"
                                    {{ isset($product) && $product->meeting_platform == 'google_meet' ? 'selected' : '' }}>
                                    Google Meet</option>

                            </select>
                            <!-- <b><span id="extraInformation" ></span></b> -->
                        </div>
                        <div class="col-md-6">
                            <div class="form-group ">
                                <label class="form-label">Extra Notes</label>
                                <input type="text" name="specific_webinar_extra_notes"
                                    value="{{(isset($product) && $product->booking_product_type=='webinar') ? $product->timing_extra_notes : '' }}"
                                    class='form-control' disabled>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Start Time</label>
                                <input type="time" name="webinar_specific_service_start_time"
                                    value="{{(isset($product) && $product->booking_product_type=='webinar') ? $product->service_start_time : '' }}"
                                    class='form-control' id="service-start" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">End Time</label>
                                <input type="time" name="webinar_specific_service_end_time"
                                    value="{{(isset($product) && $product->booking_product_type=='webinar') ? $product->service_end_time : '' }}"
                                    class='form-control' id="service-end" disabled>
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
                                        <input type="radio" id="date-range" name="availability_product[{{$i}}][group1]" value="range"
                                            {{isset($avail_product->type) && ($avail_product->type == "range") ? 'checked' : ''}}>
                                        <span class="slider round"></span>
                                    </label>
                                    <label for="scales">Date Range</label>
                                </div>
                                <div class="col-md-4 date-range{{$i}}1"
                                    style=" <?php echo isset($avail_product->type) && ($avail_product->type == 'date') ? 'display: block;' : 'display: none;'; ?> ">
                                    <div class="form-group">
                                        <label for='name'>Date</label>
                                        <input type='date' class='form-control' name="availability_product[{{$i}}][single_date]"
                                            value="{{isset($avail_product->from_date) ? $avail_product->from_date : ''}}" disabled>
                                    </div>
                                </div>
                                <div class="col-md-4 date-range{{$i}}2"
                                    style=" <?php echo isset($avail_product->type) && ($avail_product->type == 'range') ? 'display: block;' : 'display: none;'; ?>">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for='name'>From date</label>
                                                <input type='date' class='form-control' name="availability_product[{{$i}}][from_date]"
                                                    value="{{!empty($avail_product->from_date) ? $avail_product->from_date : ''}}" disabled>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for='name'>To date</label>
                                                <input type='date' class='form-control' name="availability_product[{{$i}}][to_date]"
                                                    value="{{!empty($avail_product->to_date) ? $avail_product->to_date : ''}}" disabled>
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
                                        <input type="radio" id="date-range" name="availability_product[1][group1]"
                                            onclick='showmoreonclick(".date-range1",".date-range2",".date-range3",this)' value="range">
                                        <span class="slider round"></span>
                                    </label>
                                    <label for="scales">Date Range</label>
                                </div>
                                <div class="col-md-4 date-range1" style="display: none;">
                                    <div class="form-group">
                                        <label for='name'>Date</label>
                                        <input type='date' class='form-control' name="availability_product[1][single_date]" disabled>
                                    </div>
                                </div>
                                <div class="col-md-4 date-range2" style="display: none;">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for='name'>From date</label>
                                                <input type='date' class='form-control' name="availability_product[1][from_date]" disabled>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for='name'>To date</label>
                                                <input type='date' class='form-control' name="availability_product[1][to_date]" disabled>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="webinarOptional" >
                    <label class="form-label">Optional Details</label>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Location</label>
                                <input type="text" class="form-control" name="webinar_bookable_product_location" placeholder="Location"
                                    value="{{(isset($product) && $product->booking_product_type=='webinar') ? $product->bookable_product_location : '' }}" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Host Name</label>
                                <input type="text" class="form-control" name="webinar_host_name" placeholder="Host Name"
                                    value="{{(isset($product) && $product->booking_product_type=='webinar') ? $product->host_name : ''}}" disabled>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Program Name </label>
                                <input type="text" class="form-control" name="webinar_program_name" placeholder="Program Name"
                                    value="{{(isset($product) && $product->booking_product_type=='webinar') ? $product->program_name : '' }}" disabled>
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
                    
                    </div>
                    <div class="row form-group">
                        <label for="description" class="form-label">Program Description</label><br>
                        <textarea id="" class="form-control ckeditor"
                            name="webinar_program_desc">{{(isset($product)&& $product->booking_product_type =='webinar') ? $product->program_desc : ''}}</textarea>
                    </div>
                </div>
                <div class="sponsor">
                    <label class="form-label">Sponsors </label>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label class="form-label">Select Sponsor</label>
                            <select name="product_sponsors_id[]" class="form-control select2" multiple disabled>
                                @foreach($product->getSponsor() as $sponsor)
                                    <option value="{{ $sponsor->id }}" selected>
                                        {{ $sponsor->sponsor_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
               

                <div class="webinarElgibalCustomer" >
                    <label class="form-label">Eligible Customers</label>
                    <label class="form-label">Age Range</label>
                    <div class="row">
                        <div class=" form-group col-md-6">
                            <label for="startAge">Minimum Age:</label>
                            <input type="number" name="webinar_min_age" class="form-control customerMinAge" min="1"
                                placeholder="Minimum Age"
                                value="{{(isset($product)&& $product->booking_product_type =='webinar') ? $product->eligible_min_age : ''}}">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="endAge">Maximum Age:</label>
                            <input type="number" name="webinar_max_age" class="form-control customerMaxAge" min="1"
                                placeholder="Maximum Age"
                                value="{{(isset($product)&& $product->booking_product_type =='webinar') ? $product->eligible_max_age : ''}}">
                            <b><span class="customerMaxAge"></span></b>
                        </div>

                    </div>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label class="form-label">This Program is for</label>
                            <select name="webinar_eligible_gender" class="form-control select2" id="">
                                <option value="">Program For</option>
                                <option value="Male Only" {{isset($product) && $product->eligible_gender =='Male Only' ? 'selected' : ''}}> Male only</option>
                                <option value="Female Only" {{isset($product) && $product->eligible_gender =='Female Only' ? 'selected' : ''}}>
                                    Female only</option>
                                <option value="Both" {{isset($product) && $product->eligible_gender =='Both' ? 'selected' : ''}}> Both
                                </option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
                @endif

                <!-- //seminar start -->

                @if($product->booking_product_type == 'seminar') 

                <div class="seminarDate" style="display:none;">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-6">
                                    <label class="form-label">seminar Dates Range</label>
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
                                        <input type="radio" id="check" name="availability_product[{{$i}}][group1]" value="date"
                                            {{isset($avail_product->type) && ($avail_product->type == "date") ? 'checked' : ''}}>
                                        <span class="slider round"></span>
                                    </label>
                                    <label for="scales"> Single Date</label>
                                </div>
                                <div class="col-md-2 checkbox-margin">
                                    <label class="switch">
                                        <input type="radio" id="date-range" name="availability_product[{{$i}}][group1]" value="range"
                                            {{isset($avail_product->type) && ($avail_product->type == "range") ? 'checked' : ''}}>
                                        <span class="slider round"></span>
                                    </label>
                                    <label for="scales">Date Range</label>
                                </div>
                                <div class="col-md-4 date-range{{$i}}1"
                                    style=" <?php echo isset($avail_product->type) && ($avail_product->type == 'date') ? 'display: block;' : 'display: none;'; ?> ">
                                    <div class="form-group">
                                        <label for='name'>Date</label>
                                        <input type='date' class='form-control' name="availability_product[{{$i}}][single_date]"
                                            value="{{isset($avail_product->from_date) ? $avail_product->from_date : ''}}">
                                    </div>
                                </div>
                                <div class="col-md-4 date-range{{$i}}2"
                                    style=" <?php echo isset($avail_product->type) && ($avail_product->type == 'range') ? 'display: block;' : 'display: none;'; ?>">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for='name'>From date</label>
                                                <input type='date' class='form-control' name="availability_product[{{$i}}][from_date]"
                                                    value="{{!empty($avail_product->from_date) ? $avail_product->from_date : ''}}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for='name'>To date</label>
                                                <input type='date' class='form-control' name="availability_product[{{$i}}][to_date]"
                                                    value="{{!empty($avail_product->to_date) ? $avail_product->to_date : ''}}">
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
                                        <input type="radio" id="check" name="availability_product[1][group1]"
                                            onclick='showmoreonclick(".date-range1",".date-range2",".date-range3",this)' value="date">
                                        <span class="slider round"></span>
                                    </label>
                                    <label for="scales"> Single Date</label>
                                </div>
                                <div class="col-md-1 checkbox-margin">
                                    <label class="switch">
                                        <input type="radio" id="date-range" name="availability_product[1][group1]"
                                            onclick='showmoreonclick(".date-range1",".date-range2",".date-range3",this)' value="range">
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
                            @for($i=1; $i<=7; $i++) <div class="row">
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
            
                <div class="seminarMeeting ">
                    <label class="form-label">Seminars</label>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="seminar_full_refund" value="1">
                                <label class="form-check-label mt-4" for="refund">I will set it the location later.
                                    I agree to that a full refund will be mandatory in case if the customer request a refund because of
                                    the missing information. </label>
                            </div>
                        </div>
                       
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Start Time</label>
                                <input type="time" name="seminar_service_start_time"
                                    value="{{(isset($product) && $product->booking_product_type=='seminar') ? $product->service_start_time : '' }}"
                                    class='form-control' id="service-start">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">End Time</label>
                                <input type="time" name="seminar_service_end_time"
                                    value="{{(isset($product) && $product->booking_product_type=='seminar') ? $product->service_end_time : '' }}"
                                    class='form-control' id="service-end">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group ">
                                <label class="form-label">Extra Notes</label>
                                <input type="text" name="seminar_timing_extra_notes"
                                    value="{{(isset($product) && $product->booking_product_type=='seminar') ? $product->timing_extra_notes : '' }}"
                                    class='form-control'>
                            </div>
                        </div>
                    </div>

                    <label class="form-label">Add Different Timing For Specific Days</label>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Start Time</label>
                                <input type="time" name="seminar_specific_service_start_time"
                                    value="{{(isset($product) && $product->booking_product_type=='seminar') ? $product->service_start_time : '' }}"
                                    class='form-control' id="service-start">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">End Time</label>
                                <input type="time" name="seminar_specific_service_end_time"
                                    value="{{(isset($product) && $product->booking_product_type=='seminar') ? $product->service_end_time : '' }}"
                                    class='form-control' id="service-end">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group ">
                                <label class="form-label">Extra Notes</label>
                                <input type="text" name="seminar_specific_timing_extra_notes"
                                    value="{{(isset($product) && $product->booking_product_type=='seminar') ? $product->timing_extra_notes : '' }}"
                                    class='form-control'>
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
                                    <input type="radio" id="check" name="availability_product[{{$i}}][group1]" value="date"
                                        {{isset($avail_product->type) && ($avail_product->type == "date") ? 'checked' : ''}}>
                                    <span class="slider round"></span>
                                </label>
                                <label for="scales"> Single Date</label>
                            </div>
                            <div class="col-md-2 checkbox-margin">
                                <label class="switch">
                                    <input type="radio" id="date-range" name="availability_product[{{$i}}][group1]" value="range"
                                        {{isset($avail_product->type) && ($avail_product->type == "range") ? 'checked' : ''}}>
                                    <span class="slider round"></span>
                                </label>
                                <label for="scales">Date Range</label>
                            </div>
                            <div class="col-md-4 date-range{{$i}}1"
                                style=" <?php echo isset($avail_product->type) && ($avail_product->type == 'date') ? 'display: block;' : 'display: none;'; ?> ">
                                <div class="form-group">
                                    <label for='name'>Date</label>
                                    <input type='date' class='form-control' name="availability_product[{{$i}}][single_date]"
                                        value="{{isset($avail_product->from_date) ? $avail_product->from_date : ''}}">
                                </div>
                            </div>
                            <div class="col-md-4 date-range{{$i}}2"
                                style=" <?php echo isset($avail_product->type) && ($avail_product->type == 'range') ? 'display: block;' : 'display: none;'; ?>">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for='name'>From date</label>
                                            <input type='date' class='form-control' name="availability_product[{{$i}}][from_date]"
                                                value="{{!empty($avail_product->from_date) ? $avail_product->from_date : ''}}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for='name'>To date</label>
                                            <input type='date' class='form-control' name="availability_product[{{$i}}][to_date]"
                                                value="{{!empty($avail_product->to_date) ? $avail_product->to_date : ''}}">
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
                                    <input type="radio" id="check" name="availability_product[1][group1]"
                                        onclick='showmoreonclick(".date-range1",".date-range2",".date-range3",this)' value="date">
                                    <span class="slider round"></span>
                                </label>
                                <label for="scales"> Single Date</label>
                            </div>
                            <div class="col-md-1 checkbox-margin">
                                <label class="switch">
                                    <input type="radio" id="date-range" name="availability_product[1][group1]"
                                        onclick='showmoreonclick(".date-range1",".date-range2",".date-range3",this)' value="range">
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

                <div class="seminarOptional" >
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
                        <textarea id="" class="form-control ckeditor"
                            name="seminar_program_desc">{{(isset($product)&& $product->booking_product_type =='seminar') ? $product->program_desc : ''}}</textarea>
                    </div>

                </div>
                <div class="sponsor">
                    <label class="form-label">Sponsors </label>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label class="form-label">Select Sponsor</label>
                            <select name="product_sponsors_id[]" class="form-control select2" multiple disabled>
                                @foreach($product->getSponsor() as $sponsor)
                                    <option value="{{ $sponsor->id }}" selected>
                                        {{ $sponsor->sponsor_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                

                <div class="seminarElgibalCustomer" >
                    <label class="form-label">Eligible Customers</label>
                    <label class="form-label">Age Range</label>
                    <div class="row">
                        <div class=" form-group col-md-6">
                            <label for="startAge">Minimum Age:</label>
                            <input type="number" name="seminar_min_age" class="form-control customerMinAge" min="1"
                                placeholder="Minimum Age"
                                value="{{(isset($product)&& $product->booking_product_type =='seminar') ? $product->eligible_min_age : ''}}">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="endAge">Maximum Age:</label>
                            <input type="number" name="seminar_max_age" class="form-control customerMaxAge" min="1"
                                placeholder="Maximum Age"
                                value="{{(isset($product)&& $product->booking_product_type =='seminar') ? $product->eligible_max_age : ''}}">
                            <b><span class="customerMaxAge"></span></b>
                        </div>

                    </div>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label class="form-label">This Program is for</label>
                            <select name="seminar_eligible_gender" class="form-control select2" id="">
                                <option value="">Program For</option>
                                <option value="male" {{isset($product) && $product->eligible_gender =='male' ? 'selected' : ''}}> Male
                                    only</option>
                                <option value="female" {{isset($product) && $product->eligible_gender =='female' ? 'selected' : ''}}>
                                    Female only</option>
                                <option value="both" {{isset($product) && $product->eligible_gender =='both' ? 'selected' : ''}}> Both
                                </option>
                            </select>
                        </div>
                    </div>
                </div>

            @endif
            
             </div>
        </div>

            <label class="form-label">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="form-label">Meta Title</label>
                            <input type="text" class="form-control" name="meta_title" placeholder="Meta Title"
                                value="{{isset($giveaway) ? $giveaway->meta_title : '' }}" disabled>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="form-label">Meta Discription</label>
                            <textarea name="meta_description" class="form-control" placeholder="Meta Description"
                                value="{{isset($giveaway) ? $giveaway->meta_description : '' }}"
                                rows="6" disabled>{{isset($giveaway) ? $giveaway->meta_description : '' }}</textarea>
                        </div>
                    </div>
                </div>

                <label class="form-label">Remarks ({{ count($remark) }})</label>
                @if (!empty($remark))
                    <div class="remark-container">
                        @foreach ($remark as $index => $remarkItem)
                            @php
                                $remarkRole = ($remarkItem->user_id == 1) ? 'Admin' : 'Vendor';
                            @endphp
                            <div class="remark-line">
                                <span class="remark-line-number">{{ $index + 1 }}.</span>
                                <span class="remark-text">{{ $remarkItem->remark }}<span class="attribution">-- {{ $remarkRole }}</span></span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div>No remarks available.</div>
                @endif
                <br>
                <form method="POST" action="{{ route('dashboard.add-remark', $product->id) }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="id" value="{{ isset($product) ? $product->id : '' }}" required>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-label"> Add Remark</label>
                                    <textarea name="remark" class="form-control" placeholder="Remark"
                                        value="{{isset($product) ? $product->remark : '' }}"
                                        rows="6">{{isset($product) ? $product->remark : '' }}</textarea>
                                </div>
                            </div>
                        </div>
                        @if($user->vendor_type != 'advertisement')
                        <div class="row">
                            <div class="col-md-3 mt-2">
                                <label class="switch">
                                    <input type="checkbox" id="is_trending" name="is_trending"
                                        {{ isset($product) && ($product->is_trending == 1) ?  'checked' : '' }}>
                                    <span class="slider round"></span>
                                </label>
                                <label for="scales">Trending Product</label>
                            </div>

                            <div class="col-md-3 mt-2">
                                <label class="switch">
                                    <input type="checkbox" id="is_popular" name="is_popular"
                                        {{ isset($product) && ($product->is_popular == 1) ?  'checked' : '' }}>
                                    <span class="slider round"></span>
                                </label>
                              
                                <label for="scales">Popular Product</label>
                            </div>
                            </div>

                            @endif
                            @if($user->vendor_type == 'advertisement')

                                <div class="col-md-3 mt-2">
                                    <label class="switch">
                                        <input type="checkbox" id="is_showcase" name="is_showcase"
                                            {{ isset($product) && ($product->is_showcase == 1) ?  'checked' : '' }}>
                                        <span class="slider round"></span>
                                    </label>
                                    <label for="scales">Showcase Product</label>
                                </div>
                            
                            @endif

                            {{-- <div class="col-md-3 mt-2">
                                <label class="switch">
                                    <input type="checkbox" id="featured" name="featured"
                                        {{ isset($product) && ($product->featured == 1) ?  'checked' : '' }}>
                                    <span class="slider round"></span>
                                </label>
                                <label for="scales">Featured</label>
                            </div> --}}
                    {{-- <label> Trending Product </label> <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                    <br>

                    <label> Popular Product </label> <input type="checkbox" id="vehicle2" name="vehicle2" value="Car">
                    <br> --}}

                    <button class="btn  mt-3 buttons" type="submit">Save</button>
                
                </form>

    </div>

</div>

@endsection

@section('js')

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





<script>
// Define the fetchSubcategories function
function fetchSubcategories(categoryId=null) {
    var parentcat = $("#parentcat").val();
    var vcat = $("#vcat").val();
    $.ajax({
        url: '/dashboard/subcategories?categoryId=' + categoryId+'&parentcat='+parentcat+'&vcat='+vcat,
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success == true) {
                $('#subcategory').empty();
                $('#subcategory').html(response.data);
            }
        },
        error: function(xhr, status, error) {
            console.error('Error fetching subcategories:', error);
        }
    });
}

// Define the fetchSubSubcategories function
function fetchSubSubcategories(categoryId=null) {
    var subcat = $("#subcat").val();
    var parentcat = $("#parentcat").val();
    $.ajax({
        url: '/dashboard/sub-subcategories?categoryId=' + categoryId + '&subcat=' + subcat+ '&pcat=' + parentcat,
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success == true) {
                $('#Subsubcategory').empty();
                $('#Subsubcategory').html(response.data);
            }
        },
        error: function(xhr, status, error) {
            console.error('Error fetching subcategories:', error);
        }
    });
}

// Call fetchSubcategories on page load
$(document).ready(function() {
    fetchSubcategories($("#category").val()); // Assuming you want to use the current value of #category on page load
    fetchSubSubcategories(); // Assuming you want to use the current value of #category on page load
});

// Call fetchSubcategories when #category value changes
$("#category").change(function() {
    fetchSubcategories(this.value);
});

// Call fetchSubSubcategories when #subcategory value changes
$("#subcategory").change(function() {
    fetchSubSubcategories(this.value);
});
</script>

{{-- <script type="text/javascript">
    $('document').ready(function() {
        var a = $('#item_type').val();
        
        if (a == 'giveaway') {
            $(".giveawayproduct").show();
        }
        
        $("#item_type").change(function() {
            var a = $('#item_type').val();
            
            if (a == 'giveaway') {
                $(".giveawayproduct").show();
            } else {
                $(".giveawayproduct").hide();
            }
            
        });
        var b = $('#item_type').val();
        if (b == 'job') {
            $(".jobType").show();
        }
        $("#item_type").change(function() {
            var b = $('#item_type').val();
            
            if (b == 'job') {
                $(".jobType").show();
            } else {
                $(".jobType").hide();
            }
        });


        var c = $('#item_type').val();
        if(c == 'service') {
            $(".serviceType").show();
        }

        $("#item_type").change(function(){
            var c = $('#item_type').val();

            if(c == 'service'){
                alert('helo');
                $(".serviceType").show();
            }
            else{
                alert('else');
                $(".serviceType").hide();
            }
            
        });
    });
</script> --}}
<script type="text/javascript">
    $(document).ready(function() {
        function toggleFields() {
            var itemType = $('#item_type').val();
            
            if (itemType == 'service') {
                $(".serviceType").show();
                $(".giveawayproduct, .jobType, .productType").hide();
            } else if (itemType == 'giveaway') {
                $(".giveawayproduct").show();
                $(".serviceType, .jobType, .productType").hide();
            } else if (itemType == 'job') {
                $(".jobType").show();
                $(".serviceType, .giveawayproduct, .productType").hide();
            } else if (itemType == 'product'){
                $(".productType").show();
                $(".serviceType, .giveawayproduct, .jobType").hide();
            }
        }

        // Initial check on page load
        toggleFields();

        // Check on item_type change
        $("#item_type").change(function() {
            toggleFields();
        });
    });
</script>


<script type="text/javascript">
    $('document').ready(function() {
        var a = $('#jobseeking_or_offering').val();

        if (a == 'job_seeking') {
            $(".jobseeking").show();
        }

        $("#jobseeking_or_offering").change(function() {
            var a = $('#jobseeking_or_offering').val();

            if (a == 'job_seeking') {
                $(".jobSeeking").show();
            } else {
                $(".jobSeeking").hide();
            }

        });
        var b = $('#jobseeking_or_offering').val();
        if (b == 'job_hiring') {
            $(".joboffer").show();
        }
        $("#jobseeking_or_offering").change(function() {
            var b = $('#jobseeking_or_offering').val();

            if (b == 'job_hiring') {
                $(".joboffer").show();
            } else {
                $(".joboffer").hide();
            }
        });
    });
</script>

<script>
    $('document').ready(function(){
    $("#jobseeking_or_offering").load(function(){
        alert("Image loaded.");
    });
    });
</script>

<script type="text/javascript">
$('document').ready(function() {
    var a = $('#product_type').val();

    if (a == 'virtual_product') {
        $(".virtualproduct").show();
    }

    $("#product_type").change(function() {
        var a = $('#product_type').val();
        if ((a == 'single') || (a == 'variants') || (a == 'booking') || (a == 'card') || (a ==
                'giftcard')) {
            $("#auction").prop('disabled', true);
        } else {
            $("#auction").prop('disabled', false);
        }
        if (a == 'virtual_product') {
            $(".virtualproduct").show();
        } else {
            $(".virtualproduct").hide();
        }

        if (a == 'variants') {
            $(".varints_product").show();
        } else {
            $(".varints_product").hide();
        }

        if (a == 'variants') {
            $(".VariantsForm").show();
            $(".SelectProductType").hide();
        } else {
            $(".varints_product").hide();
        }
    });
});
</script>

<script>
    if ($('.product_type').val() == 'variants') {
        $(".VariantsForm").show();
        $(".SelectProductType").hide();
    }else if($('.product_type').val() == 'booking'){
        $(".bookabelForm").show();
        $(".SelectProductType").hide();
    }
</script>

<script type="text/javascript">
$('document').ready(function() {
    var a = $('#product_type').val();

    if (a == 'booking') {
        $(".booking-product").show();
    }

    $("#product_type").change(function() {
        var a = $('#product_type').val();
        if ((a == 'single') || (a == 'variants') || (a == 'booking') || (a == 'card') || (a ==
                'giftcard')) {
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
</script>

<script>
$('document').ready(function() {

    $('.note-codable').attr('name', 'content');

    var pre_editor_val = $('input[name="content"]').val();

    $('textarea[name="content"]').val(pre_editor_val);

    $('.note-editable.card-block').html(pre_editor_val);

    $('button[type="submit"]').click(function(editor_val) {

        if (!jQuery('.codeview').lenght) {

            var editor_val = $('.note-editable.card-block').html();

            $('textarea[name="content"]').val(editor_val);

        }

    });

});
</script>
<script>
$(document).ready(function() {

    $('#dataTable').DataTable();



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
$(document).on('change', '#return_policy', function(e) {

    if ($(this).val() != 'none') {

        $('#return_policy_des').prop('required', true);

    } else {

        $('#return_policy_des').prop('required', false);

    }

});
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

        //

        var pcat = $(this).val();

        $('.sub_sub_cat').hide();



        if (pcat != '0') {

            $.get("{{ url('dashboard/get-category') }}/" + pcat, function(data) {

                //

                $("#subpc").html(data.html);

            });

            $('.sub_cat').show();

        } else {

            $('.sub_cat').hide();

        }

    });

    $(document).on('change', '#subpc', function(event) {

        //

        var pcat = $(this).val();

        if (pcat != '0') {

            $.get("{{ url('dashboard/get-category') }}/" + pcat, function(data) {

                //

                $("#subc").html(data.html);

            });

            $('.sub_sub_cat').show();

        } else {

            $('.sub_sub_cat').hide();

        }

    });

    $(document).on('change', '#product_type', function(event) {
        var pro_type = $('#product_type').val();
        if (pro_type == "variants") {
            $('.pro-single').hide();
            $(".pro-variants").show();
        } else if (pro_type == "single") {
            $('.pro-single').show();
            $(".pro-variants").hide();
        } else {
            $('.pro-single').hide();
            $(".pro-variants").hide();
        }
    });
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
</script>

<style>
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
</style>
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
});
</script>

<script>
    function fetchSubcategories(categoryId=null) {
        var parentcat = $("#parentcat").val();
        var vcat = $("#vcat").val();
        $.ajax({
            url: '/dashboard/subcategories?categoryId=' + categoryId+'&parentcat='+parentcat+'&vcat='+vcat,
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
        fetchSubcategories($("#category").val()); // Assuming you want to use the current value of #category on page load
        // fetchSubSubcategories(); // Assuming you want to use the current value of #category on page load
    });
    
    // Call fetchSubcategories when #category value changes
    $("#category").change(function() {
        fetchSubcategories(this.value);
    });
    $("#subcategory").change(function() {
        fetchSubSubcategories(this.value);
    });
</script>
<script>
    function fetchSubcategories(categoryId=null) {
        var parentcat = $("#parentcat").val();
        var vcat = $("#vcat").val();
        $.ajax({
            url: '/dashboard/subcategories?categoryId=' + categoryId+'&parentcat='+parentcat+'&vcat='+vcat,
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
</script>

@endsection