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
		@if(isset($bids) && count($bids) > 0)
		<div class="row">
			<div class="col-md-12">
				<button class="btn btn-success float-right mb-2 product-bids">Product Bids</button>
			</div>
			<div class="col-md-12 bid-data" style="display:none;">
				<table id="" class="table table-striped table-bordered text-nowrap w-100">
					<thead>
						<tr>
							<th class="wd-10p">id</th>
							<th class="wd-15p">User Name</th>
							<th class="wd-15p">Product Name</th>
							<th class="wd-20p">Bid Price</th>
							<th class="wd-20p">Bid Status</th>
						</tr>
					</thead>
					<tbody>
						@if(count($bids)>0)
						@foreach($bids as $key => $item)
						<tr>
							<td>{{$item->id ?? '' }}</td>
							<td>{{$item->user ?? '' }}</td>
							<td>{{$item->product ?? '' }}</td>
							<td>{{$item->bid_price ?? '' }}</td>
							<td>
								@if($item->status == 'pending')
								<span class=" tag tag-blue">{{ $item->status ?? '' }}</span>
								@elseif($item->status == 'out bid')
								<span class=" tag tag-red">{{ $item->status ?? '' }}</span>
								@elseif($item->status == 'winner')
								<span class=" tag tag-green">{{ $item->status ?? '' }}</span>
								@endif
							</td>
						</tr>
						@endforeach
						@endif
					</tbody>
				</table>
			</div>
		</div>
		@endif

		<form method="POST" action="{{ route('dashboard.product.store') }}" enctype="multipart/form-data" id="productId">

			@csrf

			<div class="row">

				<input type="hidden" name="id" value="{{ isset($product) ? $product->id : '' }}" required>

				@if(Auth::user()->roles->first()->title == "Admin")
				<div class="col-md-12">
					<div class="form-group">
						<label class="form-label">Select Vendor</label>
						<select name="vendorid" class="form-control select2" required>
							<option value="0" >Select</option>
							@if(count($all_vendors) > 0)
							@foreach($all_vendors as $val)
							<option value="{{$val->id}}" {{isset($product) && ($product->vendor_id == $val->id) ? 'selected' : ''}} >{{$val->first_name ?? $val->email}} </option>
							@endforeach
							@endif
						</select>
					</div>
				</div>
				@endif
				<div class="col-md-6">
					<div class="form-group">
						<label class="form-label">Item Type</label>
						<select name="item_type" class="form-control select2 pro_type" id="product_type" required>
							<option value="giveaway" {{isset($product) && ($product->item_type == "giveaway") ? 'selected' : ''}}>Giveaway
							</option>
							<option value="product" {{isset($product) && ($product->item_type == "product") ? 'selected' : ''}}>Product
							</option>
							<option value="job" {{isset($product) && ($product->item_type == "job") ? 'selected' : ''}}>Job</option>
							<option value="service" {{isset($product) && ($product->item_type == "service") ? 'selected' : ''}}>Service</option>
							<option value="virtual_product" {{isset($product) && ($product->item_type == "virtual_product") ? 'selected' : ''}}>Virtual Product</option>
						</select>
					</div>
				</div>
				
				<div class="col-md-6">
					<div class="form-group">
						<label class="form-label">Product Type</label>
						<select name="pro_type" class="form-control select2 pro_type" id="product_type" required>
							<option value="single" {{isset($product) && ($product->product_type == "single") ? 'selected' : ''}}>Simple</option>
							<option value="variants" {{isset($product) && ($product->product_type == "variants") ? 'selected' : ''}}>Variants</option>
							<!-- <option value="giftcard" {{isset($product) && ($product->product_type == "giftcard") ? 'selected' : ''}}>Giftcard</option> -->
							<!-- <option value="card" {{isset($product) && ($product->product_type == "card") ? 'selected' : ''}}>Card</option> -->
							<option value="booking" {{isset($product) && ($product->product_type == "booking") ? 'selected' : ''}}>Booking</option>
							<option value="virtual_product" {{isset($product) && ($product->product_type == "virtual_product") ? 'selected' : ''}}>Virtual Product</option>
						</select>
					</div>
				</div>

				<div class="col-md-6">

					<div class="form-group">

						<label class="form-label">Product Name</label>

						<input type="hidden" name="pid" value="{{ isset($product->id)?$product->id:'' }}" class="pid" required>

						<input type="text" class="form-control" name="productname" placeholder="Name" value="{{isset($product) ? $product->pname : '' }}" required>

					</div>

				</div>
				{{-- <div class="col-md-6">

					<div class="form-group">

						<label class="form-label">Product Name(Arabic)</label>

						<input type="text" class="form-control" name="arab_pname" placeholder="Name"  value="{{isset($product) ? $product->arab_pname : '' }}" required>

			</div>

	</div>
	--}}
	<div class="col-md-12">

		<div class="form-group mb-0">

			<label class="form-label">Short Description</label>

			<textarea class="form-control" name="example-textarea-input" rows="6" placeholder="text here.." required>{{isset($product) ? $product->short_description : '' }}</textarea>

		</div>

	</div>

	<!-- <div class="col-md-6">

					<div class="form-group mb-0">

						<label class="form-label">Short Description(Arabic)</label>

						<textarea class="form-control" name="arab_short_description" rows="6" placeholder="text here.." required>{{isset($product) ? $product->arab_short_description : '' }}</textarea>

					</div>

				</div> -->

	<div class="col-md-12">

		<div class="form-group mb-0">

			<label class="form-label">Detailed Description</label>

			<div id="summernote" required><?php echo isset($product) ? $product->long_description : '' ?></div>

		</div>

	</div>

	<!-- <div class="col-md-12">

					<div class="form-group mb-0">

						<label class="form-label">Detailed Description(Arabic)</label>
						<textarea id="editor1" name="arab_long_description" value="" required><?php echo isset($product) ? $product->arab_long_description : '' ?></textarea>

						

					</div>

				</div>
 -->

	<div class="col-md-12 mt-2 mb-5 ">
		<label class="form-label">{{$user->VenCategory->pluck('name')[0] ?? ''}}</label>
		<div class="row">
			<div class="col-md-6">
				@foreach ($category as $key => $item)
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

	{{-- @foreach ($category as $key => $item)
		<div class="form-group">
			<label class="form-label">{{ $item['title'] }}</label>
			<select name="cat_id" class="form-control select2 pc_1" id="subpc" multiple>
				@if (isset($subcategories[$item['id']]))
					@foreach ($subcategories[$item['id']] as $value)
						<option value="{{ $value->id }}" {{ isset($product) && in_array($value->id, explode(',', $product->cat_id)) ? 'selected' : '' }}>{{ $value->title }}</option>
					@endforeach
				@endif
			</select>
		</div>
	@endforeach --}}

	{{-- <div class="col-md-6">

		<div class="form-group">

			<label class="form-label">Education</label>
			<select name="catid[]" class="form-control select2" id="subpc" class="pc_1" multiple>

				@if(!isset($product))
				<option value="">Select</option>
				@endif

				@if(isset($subcategory) > 0)
				@foreach($subcategory as $val)
				<option value="{{$val->id}}" {{isset($product) && in_array($val->id,explode(',',$product->cat_id)) ? 'selected' : ''}}>{{$val->title}}</option>

				@endforeach

				@endif

			</select>

		</div>

	</div>
	
	<div class="col-md-6">

		<div class="form-group">

			<label class="form-label">Subjects</label>

			<select name="catid_2[]" class="form-control select2" id="subpc" class="pc_1" multiple>

				@if(!isset($product))
				<option value="">Select</option>
				@endif

				@if(isset($subcategories) > 0)
				@foreach($subcategories as $val)
				<option value="{{$val->id}}"{{ isset($product) && in_array($val->id,explode(',',$product->cat_id_2)) ? 'selected' : ''}}>{{$val->title}}</option>

				@endforeach

				@endif

			</select>

		</div>

	</div> --}}

	<!-- <div class="col-md-6">
		<div class="form-group">
			<label class="form-label">Select Brand</label>
			<select name="brand" class="form-control select2" id="" required>
				<option value="" >Select</option>
				@if(count($brand) > 0)
				@foreach($brand as $val)
				<option value="{{$val->slug}}" {{isset($product) && ($product->brand_slug == $val->slug) ? 'selected' : ''}}>{{$val->title}}</option>
				@endforeach
				@endif
			</select>
		</div>
	</div> -->

	<div class="col-md-12 mt-2 mb-5 virtualproduct" @if(!isset($product)) style="display:none;" @elseif(isset($product)  && $product->product_type != 'virtual_product') style="display:none;"    @endif>
		<label class="form-label">Virtual Product</label>
		<div class="row">
			<div class="col-md-6">
				<div class="col-md-12 form-group">
				   <label>Select File:</label>
				   <input type="file" name="virtual_product_file" class="form-control"/>
				</div>
				<div class="col-md-12 form-group">
				   <label>Language</label>
				   <input type="text" name="virtual_product_file_language" value="{{isset($product) && $product->virtual_product_file_language  ? 'selected' : ''}}" class="form-control"/>
				</div>
			</div>
			<div class="col-md-6">
				<div class="col-md-12 form-group">
				   <label>Virtual Product Type</label>
					<select name="virtual_product_type" class="form-control select2 pro_type" id="virtual_product_type">
						<option value="" > Select Virtual Product Type </option>
						<option value="voice" {{isset($product) && ($product->virtual_product_type == "voice") ? 'selected' : ''}}>Voice</option>
						<option value="digital_reader" {{isset($product) && ($product->virtual_product_type == "digital_reader") ? 'selected' : ''}}>Digital Reader</option>
					</select>   
				</div>
			</div>
			@if(isset($product) && !empty($product->virtual_product_file))
				<div class="col-md-6 form-group pt-4">
					<a href="{{url('products/video',$product->virtual_product_file)}}" download>Download Media</a>
				</div>
			@endif
		</div>
	</div>

	<div class="col-md-12 mt-2 mb-5 booking-product" style="display:none;">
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
			<div class="col-md-3">
				<button type="button" class="btn btn-success create-sloat">Create Sloat</button>
			</div>

		</div>
	</div>

	<div class="col-md-12 mt-2 mb-5 booking-product" style="display:none;">
		<div class="row">
			<div class="col-md-12">
				<div class="row">
					<div class="col-md-6">
						<label class="form-label">Product Availability</label>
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
							<input type="radio" id="check" name="availability_product[{{$i}}][group1]" onclick='showmoreonclick(".date-range{{$inew}}1",".date-range{{$inew}}2",".date-range{{$inew}}3",this)' value="date" {{isset($avail_product->type) && ($avail_product->type == "date") ? 'checked' : ''}}>
							<span class="slider round"></span>
						</label>
						<label for="scales"> Single Date</label>
					</div>
					<div class="col-md-2 checkbox-margin">
						<label class="switch">
							<input type="radio" id="date-range" name="availability_product[{{$i}}][group1]" onclick='showmoreonclick(".date-range{{$inew}}1",".date-range{{$inew}}2",".date-range{{$inew}}3",this)' value="range" {{isset($avail_product->type) && ($avail_product->type == "range") ? 'checked' : ''}}>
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
					<div class="col-md-2 date-range{{$i}}4">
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
					</div>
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
					<div class="col-md-2 date-range4">
						<div class="form-group sloat-data">
							<label class="">Select Time Sloat</label>
							<select class="form-control time-sloats select2" name="availability_product[1][sloat][]" multiple>
							</select>
						</div>
					</div>
					<div class="col-md-2 kkk">
						<div class="form-group">
							<button type="button" class="btn btn-sm btn-default btn btn-success btn-clr somebutton1" id=""><i class="fa fa-minus"></i></button>
						</div>
					</div>
				</div>
				@endif
			</div>
		</div>
	</div>
<!--<div class="col-md-6 mt-2">
		<label class="switch">
			<input type="checkbox" id="auction" name="auction" {{ isset($product) && ($product->for_auction == "on") ?  'checked' : '' }}>
			<span class="slider round"></span>
		</label>
		<label for="scales">For auction</label>
	</div>
	<div class="col-md-6">
	</div> -->
	<div class="col-md-12 bid-options">
		<div class="row">
			<div class="col-md-3">
				<input type="hidden" name="bidId" value="{{isset($product_bid) ? $product_bid->id : '' }}">

				<div class="form-group">

					<label class="form-label">Auction Start Date</label>

					<input type="date" class="form-control" name="bid_start_date" placeholder="auction start" value="{{isset($product_bid) ? $product_bid->start_date : '' }}">

				</div>

			</div>
			<div class="col-md-3">
				<input type="hidden" name="bidId" value="{{isset($product_bid) ? $product_bid->id : '' }}">

				<div class="form-group">

					<label class="form-label">Auction Start Time</label>

					<input type="time" class="form-control" name="bid_start_time" placeholder="auction start" value="{{isset($product_bid) ? $product_bid->start_time : '' }}">

				</div>

			</div>

			<div class="col-md-3">

				<div class="form-group">

					<label class="form-label">Auction End Date</label>

					<input type="date" class="form-control" name="bid_end_date" placeholder="auction start" value="{{isset($product_bid) ? $product_bid->end_date : '' }}">

				</div>

			</div>
			<div class="col-md-3">
				<input type="hidden" name="bidId" value="{{isset($product_bid) ? $product_bid->id : '' }}">

				<div class="form-group">

					<label class="form-label">Auction End Time</label>

					<input type="time" class="form-control" name="bid_end_time" placeholder="auction start" value="{{isset($product_bid) ? $product_bid->end_time : '' }}">

				</div>

			</div>



		</div>
		<div class="row">

			<div class="col-md-3">

				<div class="form-group">

					<label class="form-label">Min Bid Price</label>

					<input type="number" class="form-control" name="min_price" placeholder="Minimum price" value="{{isset($product_bid) ? $product_bid->min_bid_price : '' }}">

				</div>

			</div>


			<div class="col-md-3">

				<div class="form-group">

					<label class="form-label">Step Bid Price</label>

					<input type="text" class="form-control" name="step_price" placeholder="Step price" value="{{isset($product_bid) ? $product_bid->step_price : '' }}">

				</div>

			</div>

			<div class="col-md-3">

				<div class="form-group">

					<label class="switch checkbox-margin">
						<input type="checkbox" id="auto-allot" name="auto_allot" {{ isset($product_bid) && ($product_bid->auto_allot == "1") ?  'checked' : '' }}>
						<span class="slider round"></span>
					</label>
					<label for="scales">Auto Allot</label>

				</div>

			</div>
		</div>

	</div>
	{{-- @if(Auth::user()->roles()->title = 'Admin')
		<label class="form-label">Select Category</label>
	@else
		<label class="form-label">{{Auth::user()->VenCategory->pluck('name')[0]}}</label>
	@endif --}}
	
<br>
	<div class="col-md-12">

		<div class="form-group">
			@if(Auth::user()->roles->first()->title == "Admin" && !empty($product))
		<div class="col-md-6">
			<div class="form-group">
				<label class="form-label">Product Commission</label>
				<input type="text" class="form-control" name="commission" value="{{isset($product) ? $product->commission : '' }}">
			</div>
		</div>
		@endif

			{{-- <label class="form-label">Select Category</label> --}}
			{{-- @if(Auth::user()->roles()->title = 'Admin')
				<label class="form-label">Select Category</label>
			@else --}}
				{{-- <label class="form-label">{{Auth::user()->VenCategory->pluck('name')[0]}}</label> --}}
			{{-- @endif --}}
			

			{{-- <select name="catid" class="form-control select2" id="pc" required>

				<option value="">Select</option>

				@if(count($category) > 0)

				@foreach($category as $val)

				<option value="{{$val->id}}" {{isset($product) && ($product->cat_id == $val->id) ? 'selected' : ''}}>{{$val->title}}</option>

				@endforeach

				@endif

			</select> --}}

		</div>

	</div>
	
{{-- 
	<div class="col-md-6 @if(!isset($product)) sub_sub_cat @endif">

		<div class="form-group">

			<label class="form-label">Sub Category</label>

			<select name="catid_3" class="form-control select2" id="subc" class="pc_2">

				<option value="">Select</option>

				@if(isset($sub_sub_category) > 0)

				@foreach($sub_sub_category as $val)

				<option value="{{$val->id}}" {{isset($product) && ($product->cat_id_3 == $val->id) ? 'selected' : ''}}>{{$val->title}}</option>

				@endforeach

				@endif

			</select>

		</div>

	</div> --}}





	



	<div class="col-md-6 pro-single varints_product @if(isset($product) && $product->product_type == 'variants') @else d-none @endif">
		<div class="form-group">
			<label class="form-label">Select Attributes</label>
			<select name="attribute" class="form-control select2" id="select-single-attr" multiple>
				<option value="" hidden>Select Attributes</option>
				@if(count($attrdata) > 0)
				@foreach($attrdata as $key => $attr)
				<option value="{{ $attr->id }}" {{isset($product) && array_key_exists($attr->id,$product_attr) ? 'selected' : ''}}>{{ $attr->name }}</option>
				@endforeach
				@endif
			</select>
		</div>
		<button class="btn btn-success btn-sm" type="button" id="make_attr_value_selection">Make attribute value selection
		</button>
	</div>
	<div class="col-md-6 pro-variants">
		<div class="form-group">
			<label class="form-label">Select Attributes</label>
			<select name="attribute" class="form-control select2" id="select-multi-attr" multiple>
				<option value="" hidden>Select Attributes</option>
				@if(count($attrdata) > 0)
				@foreach($attrdata as $key => $attr)
				<option value="{{ $attr->id }}" {{isset($product) && array_key_exists($attr->id,$product_attr) ? 'selected' : ''}}>{{ $attr->name }}</option>
				@endforeach
				@endif
			</select>
		</div>
		<button class="btn btn-success btn-sm" type="button" id="make_attr_value_selection_multi">Make attribute value selection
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
					<select name="attrvalid[{{$attr->id}}][]" class="form-control select2" id="selectattr" multiple="">
						@if(count($attrval)>0)
						@foreach($attrval as $aval)
						<option value="{{$aval->id}}" {{isset($val) && in_array($aval->id,$val) ? 'selected' : ''}}>{{$aval->attr_value_name}}</option>
						@endforeach
						@endif
					</select>
				</div>
			</div>
			@elseif($product->product_type == "variants")
			<div class="col-md-6">
				<div class="form-group attrs">
					<label class="form-label">{{isset($attr->name)}}</label>
					<select name="{{isset($attr->slug)}}[]" class="form-control select2" id="selectattr" multiple="">
						@if(count($attrval)>0)
						@foreach($attrval as $aval)
						<option value="{{$aval->id}}" {{isset($val) && in_array($aval->id,$val) ? 'selected' : ''}}>{{$aval->attr_value_name}}</option>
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
				<button class="btn btn-success btn-sm mb-2" type="button" id="make_variantions">Make Variantions</button>
			</div>
			@endif
			@endisset
		</div>
	</div>

    <div class="col-md-12 mt-2 mb-5 ">
		<label class="form-label">Weight</label>
		<div class="row">
			<div class="col-md-6">
				<div class="col-md-12 form-group">
				   <label>Value</label>
				   <input type="number" name="weight" class="form-control" min="0" value="{{isset($product) ? $product->weight : '' }}"/>
				</div>
			</div>
			<div class="col-md-6">
				<div class="col-md-12 form-group">
				   <label>Unit</label>
					<select name="weight_unit" class="form-control select2 pro_type" id="weight_unit">
						<option value="gram" {{isset($product) && ($product->weight_unit == "gram") ? 'selected' : ''}}>Gram</option>
						<option value="kilogram" {{isset($product) && ($product->weight_unit == "kilogram") ? 'selected' : ''}}>Kilogram</option>
						<option value="lb" {{isset($product) && ($product->weight_unit == "lb") ? 'selected' : ''}}>Pound</option>
					</select>   
				</div>
			</div>
		</div>
	</div>

	<div class="col-md-12 mt-2 mb-5 ">
		<label class="form-label">Preparation Time </label>
		<div class="row">
			<div class="col-md-6">
				<div class="col-md-12 form-group">
				   <label>Time</label>
				   <input type="number" name="time" class="form-control" min="0" value="{{isset($product) ? $product->time : '' }}"/>
				</div>
			</div>
			<div class="col-md-6">
				<div class="col-md-12 form-group">
				   <label>Time Period</label>
					<select name="time_period" class="form-control select2 pro_type" id="time_period">
						<option value=""> Select Time Period</option>
						<option value="hours" {{isset($product) && ($product->time_period == "hours") ? 'selected' : ''}}>Hours</option>
						<option value="days" {{isset($product) && ($product->time_period == "days") ? 'selected' : ''}}>Days</option>
						<option value="months" {{isset($product) && ($product->time_period == "months") ? 'selected' : ''}}>Months</option>
					</select>   
				</div>
			</div>
		</div>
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
							<input type="text" class="form-control" value="{{$pval->variant_sku}}" name="variant_sku[{{$key}}][]">
						</td>
						<td>
							<input type="text" class="form-control" value="{{$pval->variant_price}}" name="variant_price[{{$key}}][]">
						</td>
						<td>
							<input type="text" class="form-control" value="{{$pval->variant_stock}}" name="variant_stock[{{$key}}][]">
						</td>
						<td>
							<img src="{{url('products/gallery')}}/{{json_decode($pval->variant_images)[0]}}" style="height:50px">
							<input type="hidden" name="prv_img[{{$key}}][]" value="{{($pval->variant_images)}}">
							<input type="file" class="form-control" value="" name="variant_images[{{$key}}][]">
							{{-- <input type="hidden" name="variant_id[{{$key}}][]" value="{{$key}}"> --}}
							<input type="hidden" name="variant_value[{{$key}}][]" value="{{json_decode(json_encode($pval->variant_value))}}">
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

	<div class="col-md-6">

		<div class="form-group">

			<label class="form-label">Sku </label>

			<input type="text" class="form-control" name="sku" placeholder="Sku" value="{{isset($product) ? $product->sku_id : '' }}" >

		</div>

	</div>
	

	<div class="col-md-6 ship-type">

		<div class="form-group">

			<label class="form-label">Fixed Shipping Price</label>

			<input type="text" name="shipping_price" value="{{isset($product) ? $product->shipping_charge : '' }}" class="form-control">

		</div>

	</div>

<!-- <div class="col-md-6">

					<div class="form-group">

						<label class="form-label">Shipping Price</label>

						<input type="text" name="shipping_price" value="{{isset($product) ? $product->shipping_charge : '' }}" class="form-control" >

					</div>

				</div> -->

				<div class="col-md-6">
					<div class="form-group">
						<label class="form-label">Normal Price</label>
						<input id="normalPrice" type="number" class="form-control" min="1.001" step="0.001" name="p_price" placeholder="Normal Price" value="{{ isset($product) ? $product->p_price : '' }}" required>
					</div>
				</div>
				
				<div class="col-md-6">
					<div class="form-group">
						<label class="form-label">After Sales Price</label>
						<input id="afterSalesPrice" type="number" class="form-control" min="1.001" step="0.001" name="selling" placeholder="After Sales Price" value="{{ isset($product) ? $product->s_price : '' }}" required>
						<span id="error-message" style="color: red;"></span>
					</div>
				</div>
				

				<div class="col-md-6">

					<div class="form-group">

						<label class="form-label">Tax Apply</label>

						<select class="form-control select2" name="tax_apply" id="tax_apply" required>

							<option value="exclude" {{isset($product) && ($product->tax_apply == "exclude") ? 'selected' : ''}}>Without Tax</option>

							<option value="include" {{isset($product) && ($product->tax_apply == "include") ? 'selected' : ''}}>Including Tax</option>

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
							<option value="{{$tax->id}}" {{isset($product) && ($product->tax_type == $tax->id)}}>{{$tax->title}}</option>
							@endforeach
							@endif
						</select>
					</div>
				</div>
				<div class="col-md-6">
					<div class="form-group">
						<label class="form-label">Number of products</label>
						<input id="productNumber" type="number" class="form-control" min="1" name="stock" placeholder="Stock" value="{{isset($product) ? $product->in_stock : '' }}" required>
					</div>
				</div>
				<div class="col-md-6">
					<div class="form-group">
						<label class="form-label">Stock Alert</label>
						<input id="stockAlert" type="number" class="form-control" name="stock_alert" placeholder="Stock Alert" value="{{isset($product) ? $product->stock_alert : '' }}"required>
						<span id="error" style="color: red;"></span>
					</div>
				</div>

				<div class="col-md-6">
					<div class="form-group">
						<label class="form-label">Key Word</label>
						<input type="text" class="form-control" name="keyword" placeholder="Key Word" value="{{isset($product) ? $product->keyword : '' }}"required>
					</div>
				</div>

				<div class="col-md-6">
					<div class="form-group">
					<label class="form-label" value="hidden">Return Policy</label>
						<select name="return_policy_desc" class="form-control select2 return_policy_desc" id="return_policy_desc">
							<option value="" > Select Return Policy</option>
								@foreach ($return_policy as $item)
								<option value="{{$item->id}}" {{isset($product->return_policy_desc) && $product->return_policy_desc == $item->id ? 'selected' : ''}}>{{$item->title ?? '' }}</option>
								@endforeach
						</select>
					</div>
				</div>

				<div class="col-md-12">
					<div class="form-group">
						<label class="form-label">Meta Title</label>
						<input type="text" class="form-control" name="meta_title" placeholder="Meta Title" value="{{isset($product) ? $product->meta_title : '' }}">
					</div>
				</div>
				<div class="col-md-12">
					<div class="form-group">
						<label class="form-label">Meta Keyword</label>
						<textarea name="meta_keyword" class="form-control" placeholder="Meta Keyword" value="" rows="6" >{{isset($product) ? $product->meta_keyword : '' }}</textarea>
					</div>
				</div>
				<div class="col-md-12">
					<div class="form-group">
						<label class="form-label">Meta Discription</label>
						<textarea name="meta_description" class="form-control" placeholder="Meta Description" value="{{isset($product) ? $product->meta_description : '' }}" rows="6" >{{isset($product) ? $product->meta_description : '' }}</textarea>
					</div>
				</div>
				<div class="col-md-12">
					<label class="form-label mt-0">Featured Image</label>
					<div class="dropify-wrapper" style="height: 302px;border: 1px solid #cdcdcd;" required>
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
						<input type="file" class="dropify" data-height="300" data-default-file="{{asset('products/feature/'.$product->featured_image)}}" name="featured_image" value="" @if(!isset($product)) required @endif accept="image/jpeg,image/png,image/jpg,image/heic">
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
									<img src="{{ url('products/gallery').'/'.$multidata ?? "" }}" alt="" width="100" height="100">
									<a class="btn"><i class="pe-7s-trash remove" onclick="removeImage('{{$multidata}}')"></i></a>
							</div>
						@endforeach
					@endif
						<input type="hidden" name="gallery_image1" id="gallery_img" value="{{$product->gallery_image}}">
					@endif
				</div>
{{-- <div class="col-md-12 my-2 ">
	<label class="form-label mt-0">Gallery</label>
	<input type="file" class="form-control" name="gallery_image[]" value="" multiple required>
</div> --}}


				<div class="col-md-12">
					<label class="form-label mt-0">Gallery </label>
					<div class="dropify-wrapper" style="height: 302px;border: 1px solid #cdcdcd;" required>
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
						@if(isset($product->image))
						<input type="file" class="dropify" data-height="300" data-default-file="{{asset('products/feature/'.$product->image)}}" name="gallery_image[]" value=""  @if(!isset($product)) required @endif accept="image/jpeg,image/png,image/jpg">
						@else
						<input type="file" class="dropify" data-height="300" name="gallery_image[]" value="" required>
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


				@if(Auth::user()->roles->first()->title == "Admin")
					<div class="col-md-3 mt-2">
						<label class="switch">
							<input type="checkbox" id="featured" name="featured" {{ isset($product) && ($product->featured == 1) ?  'checked' : '' }}>
							<span class="slider round"></span>
						</label>
						<label for="scales">Featured</label>
					</div>
				@endif

				@if(Auth::user()->roles->first()->title == "Admin")
					<div class="col-md-3 mt-2">
						<label class="switch">
							<input type="checkbox" id="new" name="new" {{ isset($product) && ($product->new == 1) ?  'checked' : '' }}>
							<span class="slider round"></span>
						</label>
						<label for="scales">New</label>
					</div>
				@endif
{{--<div class="col-md-3 mt-2">
						<label class="switch">
							<input type="checkbox" id="best_saller" name="best_saller" {{ isset($product) && ($product->best_saller == 1) ?  'checked' : '' }}>
<span class="slider round"></span>
</label>
<label for="scales">Best Saller</label>
</div>--}}
				@if(Auth::user()->roles->first()->title == "Admin")
					<div class="col-md-3 mt-2">
						<label class="switch">
							<input type="checkbox" id="top" name="top_hundred" {{ isset($product) && ($product->top_hunderd == 1) ?  'checked' : '' }}>
							<span class="slider round"></span>
						</label>
						<label for="scales">Top 100</label>
					</div>
				@endif

				@if(Auth::user()->roles->first()->title == "Admin")
					<div class="col-md-3 mt-2">
						<label class="switch">
							<input type="checkbox" id="limitedTimeDeal" name="limited_time_deal" {{ isset($product) && ($product->limited_time_deal == 1) ?  'checked' : '' }}>
							<span class="slider round"></span>
						</label>
						<label for="scales">Limited Time Deal</label>
					</div>
				@endif
			</div>

@if(isset($product->id))
<button class="btn btn-success-light mt-3 " type="submit">Update</button>
@else
<button class="btn btn-success-light mt-3 " type="submit">Save</button>
@endif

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



<script type="text/javascript">
	$('document').ready(function() {
		var a = $('#product_type').val(); 

		if (a == 'virtual_product') {
			$(".virtualproduct").show();
		}

		$("#product_type").change(function() {
			var a = $('#product_type').val();
			if ((a == 'single') || (a == 'variants') || (a == 'booking') || (a == 'card') || (a == 'giftcard')) {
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
		});
	});
</script>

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
                    slotes_html += '<option value="' + value.slot_start_time+','+value.slot_end_time+
                        '">' + value.slot_start_time +'-'+value.slot_end_time+'</option>';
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

	$('#return_policy_des').prop('required',true);

} else {

	$('#return_policy_des').prop('required',false);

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
				'<input type="radio" id="check" name="availability_product[' + i + '][group1]" value="date" onclick="showmoreonclick(\'' + class1 + '\', \'' + class2 + '\', \'' + class3 + '\', this)" >' +
				'<span class="slider round"></span>' +
				'</label>' +
				'<label for="scales"> Single Date</label>' +
				'</div>' +
				'<div class="col-md-1 checkbox-margin">' +
				'<label class="switch">' +
				'<input type="radio" id="date-range" name="availability_product[' + i + '][group1]"  value="range" onclick="showmoreonclick(\'' + class1 + '\', \'' + class2 + '\', \'' + class3 + '\', this)">' +
				'<span class="slider round"></span>' +
				'</label>' +
				'<label for="scales">Date Range</label>' +
				'</div>' +
				'<div class="col-md-4 date-range' + i + '1" style="display: none;">' +
				'<div class="form-group">' +
				'<label for="name">Date</label>' +
				'<input type="date" class="form-control" name="availability_product[' + i + '][single_date]">' +
				'</div>' +
				'</div>' +
				'<div class="col-md-4 date-range' + i + '2" style="display: none;">' +
				'<div class="row">' +
				'<div class="col-md-6">' +
				'<div class="form-group">' +
				'<label for="name">To date</label>' +
				'<input type="date" class="form-control" name="availability_product[' + i + '][from_date]">' +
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
				'<input type="number" name="availability_product[' + i + '][qty]" value="" class="form-control">' +
				'</div>' +
				'</div>' +
				'<div class="col-md-2 date-range' + i + '3" style="display: none;" inner-row="' + i + '">' +
				'<label class="">Select Time Sloat</label>' +
				'<select class="form-control time-sloats select2" name="availability_product[' + i + '][sloat][]" multiple></select>'
			'</div>' +
			'<div class="col-md-2 kkk">' +
			'<div class="form-group">' +
			' <button type="button" class="btn btn-sm btn-default btn btn-success btn-clr somebutton1"  id="" ><i class="fa fa-minus" onclick="removesec(' + i + ')"></i></button>' +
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
    document.addEventListener('DOMContentLoaded', function () {
        var form = document.getElementById('productId');
        form.addEventListener('submit', function (event) {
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
	const normalPriceInput = document.getElementById("normalPrice");
    const afterSalesPriceInput = document.getElementById("afterSalesPrice");
    const errorMessage = document.getElementById("error-message");

    afterSalesPriceInput.addEventListener("input", function() {
        const normalPrice = parseFloat(normalPriceInput.value);
        const afterSalesPrice = parseFloat(afterSalesPriceInput.value);

        if (afterSalesPrice > normalPrice) {
            // Display error message and disable form submission
            errorMessage.textContent = "After Sales Price should be less than Normal Price.";
            afterSalesPriceInput.value = ""; // Clear the input field
            afterSalesPriceInput.focus(); // Put focus on the input field
        } else {
            // Clear error message
            errorMessage.textContent = "";
        }
    });

	const productNumberInput = document.getElementById("productNumber");
	const stockAlertInput = document.getElementById("stockAlert");
	const errorMsg = document.getElementById("error");

	stockAlertInput.addEventListener("input", function() {
		const productNumber = parseInt(productNumberInput.value);
		const stockAlert = parseInt(stockAlertInput.value);

		if (stockAlert > productNumber) {
			// Display error message and disable form submission
			errorMsg.textContent = "Stock Alert should be less than Number of Products.";
			stockAlertInput.value = ""; // Clear the input field
			stockAlertInput.focus(); // Put focus on the input field
		} else {
			// Clear error message
			errorMsg.textContent = "";
		}
	});
</script>
@endsection