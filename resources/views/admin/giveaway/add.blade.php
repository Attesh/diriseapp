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
			<a href="{{ route('dashboard.giveaway.index') }}">Product</a>
		</li>
		@if(isset($giveaway->id))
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

		<form method="POST" action="{{ route('dashboard.giveaway.store') }}" enctype="multipart/form-data" id="productId">

			@csrf

			<input type="hidden" name="id" value="{{ isset($giveaway) ? $giveaway->id : '' }}" required>
			<!-- <div class="row">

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
				@endif -->

                <div class="row">
				<div class="col-md-6">
					<div class="form-group">
						<label class="form-label">Product Name</label>
						<input type="text" class="form-control" name="product_name" placeholder="Name" value="{{isset($giveaway) ? $giveaway->product_name : '' }}" required>
					</div>
				</div>
				<div class="col-md-6">
					<div class="form-group">
						<label class="form-label">Category</label>
						<select name="category_id" class="form-control select2 pro_type" id="category" required>
							@foreach($vendor_cats as $category)
							<option value="{{$category->id}}" {{ isset($giveaway) && $giveaway->category_id == $category->id ? 'selected' : '' }}>{{$category->name}}</option>
							@endforeach
							<!-- <option value="single" {{isset($product) && ($product->product_type == "single") ? 'selected' : ''}}>Simple</option>
							<option value="variants" {{isset($product) && ($product->product_type == "variants") ? 'selected' : ''}}>Variants</option>
							<option value="giftcard" {{isset($product) && ($product->product_type == "giftcard") ? 'selected' : ''}}>Giftcard</option> -->
							<!-- <option value="card" {{isset($product) && ($product->product_type == "card") ? 'selected' : ''}}>Card</option> -->
							<!-- <option value="booking" {{isset($product) && ($product->product_type == "booking") ? 'selected' : ''}}>Booking</option>
							<option value="virtual_product" {{isset($product) && ($product->product_type == "virtual_product") ? 'selected' : ''}}>Virtual Product</option>  -->
						</select>
					</div>
				</div>
				</div>

                <div class="row">
                    <div class="col-md-6">
						<div class="form-group">
							<label class="form-label">Sub Category</label>
							
							<select name="subcategory_id" class="form-control select2 pro_type" id="subcategory">
							</select>
						</div>
					</div>

                <div class="col-md-6">
					<div class="form-group">
						<label class="form-label">Sub-sub Category</label>
						<select name="sub_subcategory_id" class="form-control select2 pro_type" id="Subsubcategory" >
							
						</select>
					</div>
				</div>
				</div>
	    
            <!-- <div class="col-md-12"> -->
                <div class="form-group mb-0">
                <label class="form-label">Pick up Address</label>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Street</label>
                            <input type="text" class="form-control" name="street" placeholder="Street" value="{{isset($address) ? $address->address : '' }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">City</label>
                            <input type="text" class="form-control" name="city" placeholder="City" value="{{isset($address) ? $address->city : '' }}" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">State</label>
                            <input type="text" class="form-control" name="state" placeholder="State" value="{{isset($address) ? $address->state : '' }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Zip Code</label>
                            <input type="text" class="form-control" name="zip_code" placeholder="City" value="{{isset($address) ? $address->zip_code : '' }}" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Town </label>
                            <input type="text" class="form-control" name="town" placeholder="Town" value="{{isset($address) ? $address->town : '' }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Special Instruction</label>
                            <input type="text" class="form-control" name="special_instruction" placeholder="Special instruction" value="{{isset($address) ? $address->instruction : '' }}" required>
                        </div>
                    </div>


                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Delivery Size</label>
                            <select name="delivery_size" class="form-control select2 pro_type" id="product_type" required>
                                <option value="small_car">Fits in small car</option>
                                <option value="need_truck">Need Truck</option>
                                <option value="freight_cargo">Freight & Cargo</option>
                            </select>
                        </div>
                    </div>

               <div class="col-md-12">
                <div class="form-group mb-0">
                <label class="form-label">International Shipping Details</label>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Weight</label>
                            <select name="weight" class="form-control select2 pro_type" id="product_type" required>
								<option>Select Weight Type</option>
                                <option value="kg" {{ isset($internationalShipping) && $internationalShipping->weight == 'kg' ? 'selected' : '' }}>Kilogram</option>
                                <option value="lb" {{ isset($internationalShipping) && $internationalShipping->weight == 'lb' ? 'selected' : '' }}>pound</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Material</label>
                            <select name="material" class="form-control select2 pro_type" id="product_type" required>

                                <option value="">Select Material</option>
                                <option value="plastic" {{ isset($internationalShipping) && $internationalShipping->material == 'plastic' ? 'selected' : '' }}>Plastic</option>
                                <option value="glass" {{ isset($internationalShipping) && $internationalShipping->material == 'glass' ? 'selected' : '' }}>Glass</option>
                                <option value="iron" {{ isset($internationalShipping) && $internationalShipping->material == 'iron' ? 'selected' : '' }}>Iron</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                   
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Type of Packages </label>
                            <select name="type_of_packages" class="form-control select2 pro_type" id="product_type"  required>
                                <option value="test1" {{ isset($internationalShipping) && $internationalShipping->type_of_packages == 'test1' ? 'selected' : '' }}>test1</option>
                                <option value="test2" {{isset($internationalShipping) && $internationalShipping->type_of_packages == 'test 2' ? 'selected' : ''}}>test</option>
                            </select>
                        </div>
                    </div>
                    

                <div class="col-md-6">
                        <div class="form-group">
                        <label class="form-label">Long Description (optional)</label>
                            <input type="text" class="form-control" name="description" placeholder="Long Description" value="{{isset($internationalShipping) ? $internationalShipping->description : '' }}" >
                        </div>
                    </div>
                    </div>
                    </div>

                    <div class="form-group mb-0">
                <label class="form-label">Box Dimension</label>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Box Height</label>
                                <input type="number" class="form-control" name="box_height" placeholder="Box Height" value="{{isset($internationalShipping) ? $internationalShipping->box_height : '' }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Box Width</label>
                                <input type="number" class="form-control" name="box_width" placeholder="Box Width" value="{{isset($internationalShipping) ? $internationalShipping->box_width : '' }}" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Box Length</label>
                                <input type="number" class="form-control" name="box_length" placeholder="Box Length" value="{{isset($internationalShipping) ? $internationalShipping->box_length : '' }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Units</label>
                                <input type="number" class="form-control" name="units" placeholder=" Units" value="{{isset($internationalShipping) ? $internationalShipping->units : '' }}" required>
                            </div>
                        </div>
                    </div>

                <label class="form-label">Optional</label>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Long Description</label>
                            <input type="text" class="form-control" name="long_description" placeholder="Box Dimension" value="{{isset($giveaway) ? $giveaway->long_description : '' }}" >
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Serial Number</label>
                            <input type="text" class="form-control" name="serial_number" placeholder="Serial Number" value="{{isset($giveaway) ? $giveaway->serial_number : '' }}" >
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Product Number</label>
                            <input type="text" class="form-control" name="product_number" placeholder="Product Number" value="{{isset($giveaway) ? $giveaway->product_number : '' }}" >
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="form-label">Meta Title</label>
                            <input type="text" class="form-control" name="meta_title" placeholder="Meta Title" value="{{isset($giveaway) ? $giveaway->meta_title : '' }}">
                        </div>
				    </div>
                   
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="form-label">Meta Discription</label>
                            <textarea name="meta_description" class="form-control" placeholder="Meta Description" value="{{isset($giveaway) ? $giveaway->meta_description : '' }}" rows="6" >{{isset($giveaway) ? $giveaway->meta_description : '' }}</textarea>
                        </div>
                    </div>
                </div>


                <!-- <div class="col-md-12">
                <div class="form-group mb-0">
                <label class="form-label">Review & Publish</label>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Item Details</label>
                            <select name="weight" class="form-control select2 pro_type" id="product_type" required>
                                <option value=""></option>
                                <option value=""></option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">pickup Address</label>
                            <select name="pickup_address" class="form-control select2 pro_type" id="product_type" required>
                                <option value=""></option>
                                <option value=""></option>
                                <option value=""></option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Delivery Size</label>
                            <select name="delivery_size" class="form-control select2 pro_type" id="product_type" required>
                                <option value=""></option>
                                <option value=""></option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Internation Shipping Details</label>
                            <select name="internation_shipping_details" class="form-control select2 pro_type" id="product_type" required>
                                <option value=""></option>
                                <option value=""></option>
                                <option value=""></option>
                            </select>
                        </div>
                    </div>
                <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Optional</label>
                            <select name="optional" class="form-control select2 pro_type" id="product_type" >
                                <option value=""></option>
                                <option value=""></option>
                                <option value=""></option>
                            </select>
                        </div>
                    </div>
                    </div> -->
                    </div>   
	
    @if(isset($giveaway->id))
    <button class="btn btn-success-light mt-3 " type="submit">Update</button>
    @else
    <button class="btn btn-success-light mt-3 " type="submit">Save</button>
    @endif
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

$('document').ready(function() {

	$("#category").change(function(){
		var categoryId = this.value;
		fetchSubcategories(categoryId);
	});
	function fetchSubcategories(categoryId) {
    $.ajax({
        url: '/dashboard/subcategories/' + categoryId,
        type: 'GET',
        dataType: 'json',
		success: function(response) {
                if (response.success == true) {
					$('#subcategory').empty();
					// console.log(response.data)
                    $('#subcategory').html(response.data);
                }
            },
        error: function(xhr, status, error) {
            console.error('Error fetching subcategories:', error);
        }
    });
	}
});
</script>


<script>

$('document').ready(function() {

	$("#subcategory").change(function(){
		var categoryId = this.value;
		fetchSubcategories(categoryId);
	});
	function fetchSubcategories(categoryId) {
    $.ajax({
        url: '/dashboard/sub-subcategories/' + categoryId,
        type: 'GET',
        dataType: 'json',
		success: function(response) {
                if (response.success == true) {
					$('#Subsubcategory').empty();
					// console.log(response.data)
                    $('#Subsubcategory').html(response.data);
                }
            },
        error: function(xhr, status, error) {
            console.error('Error fetching subcategories:', error);
        }
    });
	}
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