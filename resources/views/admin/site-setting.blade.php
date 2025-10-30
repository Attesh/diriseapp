@extends('layouts.vertical-menu.master')
@section('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
  .input-container {
    padding-bottom: 1em;
  }
  .left-inner-addon {
    position: relative;
  }
  .left-inner-addon input {
    padding-left: 35px !important; 
  }
  .left-inner-addon i {
    position: absolute;
    padding: 12px 12px;
    pointer-events: none;
  }
  .label-info{
      background-color:#014E70;
    }
    input:checked + .slider {
    background-color: #014E70;
}
</style>

<link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.css" integrity="sha512-xmGTNt20S0t62wHLmQec2DauG9T+owP9e6VU8GigI0anN7OXLip9i7IwEhelasml2osdxX71XcYm6BQunTQeQg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
@endsection
@section('page-header')
<div>
  <h1 class="page-title">{{$title}}</h1>
</div>
@endsection
@section('content')
<div class="card">
  <div class="card-body" id="add_space">
    <form action="{{ route("dashboard.settings.store") }}" method="post" enctype="multipart/form-data">
      @csrf 
      <div class="row">
        <div class="col-md-2">
          <div class="form-group">
            <label class="control-label ">Business logo </label>
            <input type="hidden" name="logo" value="logo">
            <input type="file" class="form-control" id="exampleInputuname_1" name="logo" value="{{($setting['logo'])??''}}">
          </div>
        </div>

        <div class="col-md-4">
          <div class="form-group">
            <img src="{{ url('images/logo').'/'.$setting['logo'] ?? "" }}" style="height:100px;width:200px;" alt="logo">
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <input type="hidden" name="name_0" value="Business Name">
            <label class="control-label ">Business Name </label>
            <input type="text" class="form-control" id="exampleInputuname_1" name="name" value="{{($setting['name'])??''}}">
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-md-6">
          <div class="form-group">
            <input type="hidden" name="name_1" value="Business Name">
            <label class="control-label ">Country </label>
            <input type="text" class="form-control" id="exampleInputuname_1" name="country" value="{{($setting['country'])??''}}">
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label class="control-label ">State </label>
            <input type="text" class="form-control" id="exampleInputuname_1" name="state" value="{{($setting['state'])??''}}">
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <input type="hidden" name="name_3" value="City">
            <label class="control-label ">City </label>
            <input type="text" class="form-control" id="exampleInputuname_1" name="city" value="{{($setting['city'])??''}}">
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label class="control-label ">Postcode </label>
            <input type="text" class="form-control" id="exampleInputuname_1" name="postcode" value="{{($setting['postcode'])??''}}">
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label class="control-label ">Helpline Number </label>
            <input type="text" class="form-control" id="exampleInputuname_1" name="help_number" value="{{($setting['help_number'])??''}}">
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label class="control-label ">ChatBot Number </label>
            <input type="text" class="form-control" id="exampleInputuname_1" name="chatbot_number" value="{{($setting['chatbot_number'])??''}}">
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label class="control-label ">Support Email </label>
            <input type="text" class="form-control" id="exampleInputuname_1" name="support_email" value="{{($setting['support_email'])??''}}">
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label class="control-label ">Email </label>
            <input type="text" class="form-control" id="exampleInputuname_1" name="email" value="{{($setting['email'])??''}}">
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label class="control-label ">PAN Number </label>
            <input type="text" class="form-control" id="exampleInputuname_1" name="pan_number" value="{{($setting['pan_number'])??''}}">
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label class="control-label ">CIN Number </label>
            <input type="text" class="form-control" id="exampleInputuname_1" name="cin_number" value="{{($setting['cin_number'])??''}}">
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label class="control-label ">GSTIN Number </label>
            <input type="text" class="form-control" id="exampleInputuname_1" name="gst_number" value="{{($setting['gst_number'])??''}}">
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label class="control-label ">Site Url </label>
            <input type="text" class="form-control" id="exampleInputuname_1" name="url" value="{{($setting['url'])??''}}">
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <input type="hidden" name="name_4" value="Address">
            <label class="control-label ">Address </label>
            <input type="text" class="form-control" id="exampleInputuname_1" name="address" value="{{($setting['address'])??''}}">
          </div>
        </div>

        <div class="col-sm-6">
          <label>Official Hour Type</label>
          <input type="text" class="form-control" id="exampleInputuname_1" name="hour" value="{{($setting['hour'])??''}}">
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label class="control-label ">Sale with us alt tag</label>
            <input type="text" name="sale_with_us_alt" value="{{isset($setting['sale_with_us_alt']) ? $setting['sale_with_us_alt'] : ""}}" class="form-control">
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label class="control-label ">Sale with us url</label>
            <input type="text" name="sale_with_us_url" value="{{isset($setting['sale_with_us_url']) ? $setting['sale_with_us_url'] : ""}}" class="form-control">
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label class="control-label ">Delivery Charges</label>
            <input type="text" name="delivery_charges" value="{{isset($setting['delivery_charges']) ? $setting['delivery_charges'] : ""}}" class="form-control">
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label class="control-label ">All category page banner</label>
            <input type="hidden" name="all_cat_page_banner" value="banner">
            <input type="file" class="form-control" id="exampleInputuname_1" name="all_cat_page_banner" value="{{($setting['all_cat_page_banner'])??''}}">
          </div>
          <!-- <div class="form-group">
            <img src="{{ url('images/').'/'.$setting['all_cat_page_banner'] ?? "" }}"  alt="banner" style="border-radius: 8px;">
          </div> -->
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label class="control-label ">All category page banner alt tag</label>
            <input type="text" name="all_cat_page_banner_alt" value="{{isset($setting['all_cat_page_banner_alt']) ? $setting['all_cat_page_banner_alt'] : ""}}" class="form-control">
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label class="control-label ">All category page banner url</label>
            <input type="text" name="all_cat_page_banner_url" value="{{isset($setting['all_cat_page_banner_url']) ? $setting['all_cat_page_banner_url'] : ""}}" class="form-control">
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label class="control-label ">Shipping Methods</label>
            <input type="text" name="ship_method" data-role="tagsinput" value="{{isset($arr) ? $arr : ''}}" class="form-control " id="tags">
            <input type="hidden" name="ship_val" id="tag_val" value="">
          </div>
        </div>

        <div class="col-md-12">
          <h4 class="mt-5">Social links</h4>
          <hr>
          <div class="row">
            <div class="col-md-4">
              <div class="form-group">
                <div class="left-inner-addon input-container">
                  <i class="fa fa-instagram"></i>
                  <input  type="text"  class="form-control"  placeholder="instagram" name="instagram" value="{{($setting['instagram'])??''}}" />
                </div>
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group">
                <div class="left-inner-addon input-container">
                  <i class="fa fa-twitter"></i>
                  <input  type="text" class="form-control"   placeholder="twitter" name="twitter" value="{{($setting['twitter'])??''}}" />
                </div>
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group">
                <div class="left-inner-addon input-container">
                  <i class="fa fa-facebook"></i>
                  <input  type="text"  class="form-control"   placeholder="Facebook" name="facebook" value="{{($setting['facebook'])??''}}" />
                </div>
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group">
                <div class="left-inner-addon input-container">
                  <i class="fa fa-pinterest"></i>
                  <input  type="text" class="form-control" placeholder="twitter" name="pinterest" value="{{($setting['pinterest'])??''}}" />
                </div>
              </div>
            </div>
            
          </div>
        </div>

        <div class="col-md-12">
          <h4 class="mt-5">Product Approval </h4>
          <hr>
          <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label class="switch">
                        <input type="checkbox" id="" name="approval" {{ isset($setting) && $setting['approval'] == "1" ? 'checked' : '' }}>
                        <span class="slider round"></span>
                    </label>

                    <!-- <label class="switch">
                                    <input type="checkbox" id="is_trending" name="is_trending"
                                        {{ isset($product) && ($product->is_trending == 1) ?  'checked' : '' }}>
                                    <span class="slider round"></span>
                                </label>
                                <label for="scales">Trending Product</label> -->
                    <label for="">Auto approve all products</label>
                </div>
            </div>
        </div>


        </div>

        <div class="col-md-12">
          <h4 class="mt-5">Vendor Approval Options</h4>
          <hr>
          <div class="row">
            <div class="col-md-4">
              <div class="form-group">
                <label class="switch">
                <input type="checkbox" id="auto-approve" name="vendor_approval" {{ isset($setting) && ($setting['vendor_approval'] =="1") ?  'checked' : '' }}>
                <span class="slider round"></span>
                </label>
                <label for="scales">Auto approve all vendor</label>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-12">
          <h4 class="mt-5">Shipping Options</h4>
          <hr>
          <div class="row">
            <div class="col-md-4">
              <div class="form-group">
                <label class="switch">
                <input type="checkbox" id="free-shipping" name="free" {{ isset($setting) && ($setting['free_shipping_is_applied'] == "on") ?  'checked' : '' }} onchange="freeShipping()">
                <span class="slider round"></span>
                </label>
                <label for="scales">Free Shipping</label>
              </div>
            </div>
            <div class="col-md-4 " >
              <input type="number" name="free_shipping" value="{{ isset($setting['free_shipping_over']) ? $setting['free_shipping_over'] : '' }}" class="form-control free-shipping" step="0.001">
            </div>
            <div class="col-md-4"></div>

            <div class="col-md-4">
              <div class="form-group">
                <label class="switch">
                <input type="checkbox" id="express-shipping" name="express" {{ isset($setting) && ($setting['express_shipping_is_applied'] == "on") ?  'checked' : '' }} onchange="expressShipping()" >
                <span class="slider round"></span>
                </label>
                <label for="scales">Express Shipping</label>
              </div>
            </div>
            <div class="col-md-4 " >
              <input type="number" name="express_shipping" value="{{ isset($setting['express_shipping_over']) ? $setting['express_shipping_over'] : '' }}" class="form-control express-shipping" step="0.001">
            </div>

            <div class="col-md-4"></div>
            <div class="col-md-4">
              <div class="form-group">
                <label class="switch">
                <input type="checkbox" id="standard-shipping" name="standard" {{ isset($setting) && ($setting['standard_shipping_is_applied'] == "on") ?  'checked' : '' }} onchange="standardShipping()">
                <span class="slider round"></span>
                </label>
                <label for="scales">Standard Shipping</label>
              </div>
            </div>
            <div class="col-md-4 " >
              <input type="number" name="standard_shipping" value="{{ isset($setting['standard_shipping_over']) ? $setting['standard_shipping_over'] : '' }}" class="form-control standard-shipping" step="0.001">
            </div>

            <div class="col-md-4"></div>
            <div class="col-md-4">
              <div class="form-group">
                <label class="switch">
                <input type="checkbox" id="economic-shipping" name="economic" {{ isset($setting) && ($setting['economic_shipping_is_applied'] == "on") ?  'checked' : '' }} onchange="economicShipping()">
                <span class="slider round"></span>
                </label>
                <label for="scales">Economic Shipping</label>
              </div>
            </div>
            <div class="col-md-4 " >
              <input type="number" name="economic_shipping" value="{{ isset($setting['economic_shipping_over']) ? $setting['economic_shipping_over'] : '' }}" class="form-control economic-shipping" step="0.001">
            </div>

            <div class="col-md-4"></div>

          </div>
        </div>

      </div>

      <div class="row">
        <div class="col-md-12">
          <h4 class="mt-5">Custom CSS</h4>
          <textarea  type="text"  class="form-control"  placeholder="custom css" name="custom_css" value="" rows="4" >{{ isset($setting['custom_css']) ? $setting['custom_css'] :'' }}</textarea> 
        </div>
      </div>

      <div class="col-md-12 mt-2 mb-5 ">
        <h4 class="mt-5">Subscription</h4>
        <hr>
        <div class="row">
        <div class="col-md-6">
            <div class="form-group">
              <label class="control-label ">Company Discount(in %) </label>
              <input type="number" class="form-control" id="exampleInputuname_1" name="company_discount" value="{{($setting['company_discount'])??''}}" min="0">
            </div>
          </div>

          <div class="col-md-6">
            <div class="form-group">
              <label class="control-label ">Personal Discount(in %) </label>
              <input type="number" class="form-control" id="exampleInputuname_1" name="personal_discount" value="{{($setting['personal_discount'])??''}}" min="0">
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-12 mt-2 mb-5 ">
        <h4 class="mt-5">Admin Commision</h4>
        <hr>
        <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label class="control-label ">Order Commision(in %) </label>
                <input type="number" class="form-control" id="exampleInputuname_1" name="order_commision" value="{{($setting['order_commision'])??''}}" min="0" >
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label class="control-label ">Fedex Commision </label>
                <input type="number" class="form-control" id="exampleInputuname_1" name="fedex_commision" value="{{($setting['fedex_commision'])??''}}" min="0" step="0.001">
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label class="control-label ">iCarry Commision </label>
                <input type="number" class="form-control" id="exampleInputuname_1" name="icarry_commision" value="{{($setting['icarry_commision'])??''}}" min="0" step="0.001">
              </div>
            </div>
        </div>
      </div>
      <div class="form-actions" id="add_space">
        <button class="btn btn-color text-white label-info mt-3">Save & update</button>
      </div>
    </form>

  {{-- <div class="div">
      <form action="{{ route('dashboard.our_backup_database') }}" method="get">
        <button style="submit" class="btn btn-primary"> Download</button>
      </form>
  </div> --}}
</div>
</div>
@endsection
@section('js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.js" integrity="sha512-VvWznBcyBJK71YKEKDMpZ0pCVxjNuKwApp4zLF3ul+CiflQi6aIJR+aZCP/qWsoFBA28avL5T5HA+RE+zrGQYg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script type="text/javascript">
  $('select').select2({
  
    createTag: function (params) {
  
      // Don't offset to create a tag if there is no @ symbol
  
      if (params.term.indexOf('@') === -1) {
        // Return null to disable tag creation
  
        return null;
  
      }
  
      return {
        id: params.term,
        text: params.term
  
      }
    }
  });
</script>
<script>
  if(document.getElementById('free-shipping').checked) {
    $(".free-shipping").show();
  }
  else{
    $(".free-shipping").hide();
  }

  if(document.getElementById('express-shipping').checked) {
    $(".express-shipping").show();
  }
  else{
    $(".express-shipping").hide();
  }

  if(document.getElementById('standard-shipping').checked) {
    $(".standard-shipping").show();
  }
  else{
    $(".standard-shipping").hide();
  }

  if(document.getElementById('economic-shipping').checked) {
    $(".economic-shipping").show();
  }
  else{
    $(".economic-shipping").hide();
  }

  if(document.getElementById('normal-shipping').checked) {
    $(".normal-shipping").show();
  }
  else{
    $(".normal-shipping").hide();
  }
  
  if(document.getElementById('city-shipping').checked) {
    $(".city-shipping").show();
  }
  else{
    $(".city-shipping").hide();
  }
   function freeShipping()
  {
  if($('#free-shipping').is(":checked")) 
  	$(".free-shipping").show();
  else
  	$(".free-shipping").hide();
  }


   function expressShipping()
  {
  if($('#express-shipping').is(":checked")) 
  	$(".express-shipping").show();
  else
  	$(".express-shipping").hide();
  }
  
   function standardShipping()
  {
  if($('#standard-shipping').is(":checked")) 
  	$(".standard-shipping").show();
  else
  	$(".standard-shipping").hide();
  }

   function economicShipping()
  {
  if($('#economic-shipping').is(":checked")) 
  	$(".economic-shipping").show();
  else
  	$(".economic-shipping").hide();
  }
  
  
  
  function normalShipping()
  {
  if($('#normal-shipping').is(":checked"))  
  	$(".normal-shipping").show();
  else
  	$(".normal-shipping").hide();
  }
  
  
  
  function cityShipping()
  {
  if($('#city-shipping').is(":checked"))
  	$(".city-shipping").show();
  else
  	$(".city-shipping").hide();
  
  }
  
  $(document).ready(function() {
  $("#tags").change(function(){
  	var tagval = $('input[name="ship_method"]').val();
  	$('#ship_method').val(tagval);
  });
  
  });
</script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
  $(document).ready(function(){
  
    $(".add-button").on("click", function(){
  
      var st_incr =  $(this).closest('.col-md-12.state_outer').data('state-index');
  
      var incr =  $(this).closest('.col-md-12.mb-5').find('.col-md-12.append-data .row').data('index');
  
      incr++
  
      var addbutton = $(this).val();
  
      var buttonindex = $(this).data('index');
  
      buttonindex++;
  
      var state_obj = jQuery('#state_obj').val();
  
      var html = $(this).closest('.col-md-12.mb-5').find(".append-data .row:first-child").html();
  
      var app_html = $(this).closest('.col-md-12.mb-5').find(".append-data").append('<div class="row mb-2" data-index="'+incr+'">'+html+'</div>');
  
      // jQuery(app_html).find('[name]').each(function(){
  
      //   console.log(jQuery(this).attr('name'));
  
      //   var st_incr_in =  $(this).closest('.col-md-12.state_outer').data('state-index');
  
      //   var incr_in =  $(this).closest('.col-md-12.mb-5').find('.col-md-12.append-data .row').data('index');
  
      //   incr_in++
  
      //   var id = jQuery(this).attr('id');
  
      //   if(id = 'state_city'){
  
      //     name_val = 'selling_city['+st_incr+']['+incr+'][city]';
  
      //   }else if(id = 'normal_price'){
  
      //     name_val = 'selling_city['+st_incr+']['+incr+'][normal_price]';
  
      //   }else if(id = 'property_price'){
  
      //     name_val = 'selling_city['+st_incr+']['+incr+'][property_price]';
  
      //   }
  
      //   jQuery(this).attr('name',name_val);
  
      // });
  
  
  
    });
  
  });
  
</script>
@endsection