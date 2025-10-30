@extends('layouts.vertical-menu.master')
@section('css')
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
   strong.select2-results__group {
   font-size: 33px;
   }

   input::-webkit-outer-spin-button,
   input::-webkit-inner-spin-button {
  -webkit-appearance: none;
  margin: 0;
   }

   .modal-dialog {
    max-width: 100%;
    margin: 1rem;
   }

   .img-container {
      display: flex;
      justify-content: center;
      align-items: center;
      width: 100%;
      height: 500px;
      background-color: #f7f7f7;
      overflow: hidden;
   }

   .modal-dialog {
        max-width: 100%;
        margin: 1rem;
    }

    .img-containers {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 100%;
        height: 500px;
        background-color: #f7f7f7;
        overflow: hidden;
    }
</style>

{{-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"> --}}

<link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css">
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

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.css">
@endsection
@section('page-header')
<!-- PAGE-HEADER -->
<div>
   <h1 class="page-title">{{$title}}</h1>
</div>
<!-- PAGE-HEADER END -->
@endsection
@section('content')
{{-- @if(Session::has('success'))
   <div class="alert alert-success">
      {{ Session::get('success') }}
   </div>
@endif
@if(Session::has('error'))
   <div class="alert alert-danger">
      {{ Session::get('error') }}
   </div>
@endif --}}

@if(Session::has('success'))
   <div class="alert alert-success alert-dismissible fade show "role="alert" {{ Session::get('alert-class', 'alert-success') }}">{{ Session::get('success') }}
      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
         <span aria-hidden="true">&times;</span>
      </button>
   </div>
   @endif

   @if(Session::has('error'))
   <div class="alert alert-danger alert-dismissible fade show "role="alert" {{ Session::get('alert-class', 'alert-success') }}">{{ Session::get('error') }}
      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
         <span aria-hidden="true">&times;</span>
      </button>
   </div>
@endif


<div class="card">
   <div class="card-body" id="add_space">
      <form action="{{ route('dashboard.vendorsettings.store') }}" method="post" enctype="multipart/form-data">
      <input type="hidden" value="6" name="form_no">
      <input type="hidden" value="{{$vender_id}}" name="vendor_id">
         @csrf
         <div class="col-md-12">
            <h3 class="mt-5">Required Fields</h3>
            <hr>
            <div class="row">
               <div class="col-md-6">
                  <label class="control-label"> Vendor Category  </label>
                  <input type="text" id="category" class="form-control" name="VenderCategory[]" value="{{$user->VenCategory->pluck('name')[0] ??''}}" disabled>
               </div>

               <div class="col-md-6">
                  <label class="control-label"> Vendor Sub Category  </label>
                     @foreach ($VendorCategory as $key => $item)
                        <div class="form-group">
                           <select name="sub_category_id[]" class="form-control select2 bank_name" id="sub_category_id" disabled {{isset($vendors->sub_category_id) ? 'disabled' : ''}} >
                              <label class="form-label">{{$item->name}}</label>
                                 @if (isset($sub_category[$item['id']]))
                                    <option value="" > Select Sub Category</option>
                                    @foreach ($sub_category[$item['id']] as $val)
                                       {{-- <option value="{{$val->id}}" {{isset($vendors->sub_category_id) && $vendors->sub_category_id == $val->id ? 'selected' : ''}}>{{$val->name ?? '' }}</option> --}}
                                       <option value="{{$val->id}}" {{isset($vendors) && in_array($val->id, explode(',', $vendors->sub_category_id)) ? 'selected' : ''}}>{{$val->name}}</option>
                                    @endforeach
                                 @endif
                           </select>
                        </div>
                     @endforeach
                  {{-- <input type="text" id="category" class="form-control" name="VenderCategory[]" value="{{Auth::user()->VenCategory->pluck('name')[0] ??''}}"> --}}
               </div>
            </div>
            <br>
            <div class="row">
               {{-- @if($user->vendor_type == 'company') --}}
               @if($user->active_plan_id == null)

                  @if($user->vendor_type == 'company')
                  <div class="col-md-6">
                     <div class="form-group">
                        <label class="form-label">Company Name</label>
                        <input type="text" class="form-control" name="company_name" value="{{$vendor_profile->company_name ??''}}">
                     </div>
                  </div>

                  <div class="col-md-6">
                     <div class="form-group">
                        <label>Memorandum Of Association</label>
                        <input type="file" class="form-control" id="exampleInputuname_1" name="memorandum_of_association" >
                     </div>
                     <div class="col-md-4">
                        <div class="form-group">
                           @if(isset($vendor_profile->memorandum_of_association))
                           {{-- <img class="vendor_image" src="{{url('vendor-shop'.Auth::user()->VendorProfile->memorandum_of_association)}}" style="height:100px;width:100px;" alt="image"> --}}
                           @else
                           @endif
                        </div>
                     </div>
                     @if(isset($vendor_profile->memorandum_of_association) && !empty($vendor_profile->memorandum_of_association))
                        <div class="col-md-6 form-group pt-4">
                           <a href="{{url('vendor-shop/'.$vendor_profile->memorandum_of_association)}}" download>{{$vendor_profile->memorandum_of_association}}</a>
                        </div>
                     @endif
                  </div> 
               
      
                  <div class="col-md-6">
                     <div class="form-group">
                        <label>Commercial License</label>
                        <input type="file" class="form-control" id="exampleInputuname_1" name="commercial_license" disabled >
                     </div>
                     <div class="col-md-4">
                        <div class="form-group">
                           @if(isset($vendor_profile->commercial_license))
                           {{-- <img class="vendor_image" src="{{url('vendor-shop'.$vendor_profile->commercial_license)}}" style="height:100px;width:100px;" alt="image"> --}}
                           @else
                           @endif
                        </div>
                     </div>
                     @if(isset($vendor_profile->commercial_license) && !empty($vendor_profile->commercial_license))
                        <div class="col-md-6 form-group pt-4">
                           <a href=" {{url('vendor-shop/'.$vendor_profile->commercial_license)}} " download>{{$vendor_profile->commercial_license}}</a>
                        </div>
                     @endif   
                  </div>
                  
      
                  <div class="col-md-6">
                     <div class="form-group">
                        <label>Signature Approval</label>
                        <input type="file" class="form-control" id="exampleInputuname_1" name="signature_approval" >
                     </div>
                     <div class="col-md-4">
                        <div class="form-group">
                           @if(isset($vendor_profile->signature_approval))
                           {{-- <img class="vendor_image" src="{{url('vendor-shop'.$vendor_profile->signature_approval)}}" style="height:100px;width:100px;" alt="image"> --}}
                           @else
                           @endif
                        </div>
                     </div>
                     @if(isset($vendor_profile->signature_approval) && !empty($vendor_profile->signature_approval))
                        <div class="col-md-6 form-group pt-4">
                           <a href="{{url('vendor-shop/'.$vendor_profile->signature_approval)}}" download>{{$vendor_profile->signature_approval}}</a>
                        </div>
                     @endif
                  </div>
                  
                  <div class="col-md-6">
                     <div class="form-group">
                        <label>Extract from the Ministry Of Commerce</label>
                        <input type="file" class="form-control" id="exampleInputuname_1" name="ministy_of_commerce">
                     </div>
                     <div class="col-md-4">
                        <div class="form-group">
                           @if(isset($vendor_profile->ministy_of_commerce))
                           {{-- <img class="vendor_image" src="{{url('vendor-shop'.$vendor_profile->ministy_of_commerce)}}" style="height:100px;width:100px;" alt="image"> --}}
                           @else
                           @endif
                        </div>
                     </div>
                     @if(isset($vendor_profile->ministy_of_commerce) && !empty($vendor_profile->ministy_of_commerce))
                        <div class="col-md-6 form-group pt-4">
                           <a href="{{url('vendor-shop/'.$vendor_profile->ministy_of_commerce)}}" download>{{$vendor_profile->ministy_of_commerce}}</a>
                        </div>
                     @endif
                  </div>
                  
      
                  <div class="col-md-6">
                     <div class="form-group">
                        <label>Original Civil Information</label>
                        <input type="file" class="form-control" id="exampleInputuname_1" name="original_civil_information" >
                     </div>
                     <div class="col-md-4">
                        <div class="form-group">
                           @if(isset($vendor_profile->original_civil_information))
                           {{-- <img class="vendor_image" src="{{url('vendor-shop'.$vendor_profile->original_civil_information)}}" style="height:100px;width:100px;" alt="image"> --}}
                           @else
                           @endif
                        </div>
                     </div>
                     @if(isset($vendor_profile->original_civil_information) && !empty($vendor_profile->original_civil_information))
                        <div class="col-md-6 form-group pt-4">
                           <a href="{{url('vendor-shop/'.$vendor_profile->original_civil_information)}}" download>{{$vendor_profile->original_civil_information}}</a>
                        </div>
                     @endif
                  </div> 
                  
      
                  <div class="col-md-6">
                     <div class="form-group">
                        <label>Company Bank Account </label>
                        <input type="file" class="form-control" id="exampleInputuname_1" name="company_bank_account" disable>
                     </div>
                     <div class="col-md-4">
                        <div class="form-group">
                           @if(isset($vendor_profile->company_bank_account))
                           {{-- <img class="vendor_image" src="{{url('vendor-shop'.$vendor_profile->company_bank_account)}}" style="height:100px;width:100px;" alt="image"> --}}
                           @else
                           @endif
                        </div>
                     </div>
                     @if(isset($vendor_profile->company_bank_account) && !empty($vendor_profile->company_bank_account))
                     <div class="col-md-6 form-group pt-4">
                        <a href="{{url('vendor-shop/'.$vendor_profile->company_bank_account)}}" download>{{$vendor_profile->company_bank_account}}</a>
                     </div>
                     @endif   
                  </div>

                  <div class="col-md-6">
                     <div class="form-group">
                        <label>Bank Account Number</label>
                        <input type="number" class="form-control" name="account_number1" disabled value="{{$vendor_profile->account_number ??''}}" min="0">
                     </div>
                  </div>               
      
                  @if($user->country_id == '117')
                     <div class="col-md-6">
                        <div class="form-group">
                           <label class="form-label" value="hidden">Bank Name</label>
                              <select name="bank_name1" class="form-control select2 bank_name" id="bank_name1" disabled>
                                 <option value="" > Select Bank Name</option>
                                    @foreach ($bankList as $item)
                                    <option value="{{$item->Value}}" {{isset($vendor_profile->bank_name) && $vendor_profile->bank_name == $item->Value ? 'selected' : ''}}>{{$item->Text ?? '' }}</option>
                                    @endforeach
                              </select>
                        </div>
                     </div>
                  @else
                     <div class="col-md-6">
                        <div class="form-group">
                           <label>Bank Name</label>
                           <input type="text" class="form-control" name="bank_name1" readonly value="{{$vendor_profile->bank_name ??''}}">
                        </div>
                     </div>
               @endif
      
                  <div class="col-md-6">
                     <div class="form-group">
                        <label>Account Holder Name</label>
                        <input type="text" class="form-control" name="account_holder_name1" readonly value="{{$vendor_profile->account_holder_name ??''}}">
                     </div>
                  </div>
      
                  <div class="col-md-6">
                     <div class="form-group">
                        <label>IBAN Number</label>
                        <input type="text" class="form-control" name="ibn_number1" readonly value="{{$vendor_profile->ibn_number ??''}}">
                     </div>
                  </div>

                  <div class="col-md-6">
                     <div class="form-group">
                        <label class="form-label">Business Number</label>
                        <input type="number" class="form-control" name="business_number" readonly value="{{$vendor_profile->business_number ??''}}">
                     </div>
                  </div>

                  <div class="col-md-6">
                     <div class="form-group">
                        <label class="form-label">Work Address</label>
                        <input type="text" class="form-control" name="work_address" readonly value="{{$vendor_profile->work_address ??''}}">
                     </div>
                  </div>

                  <div class="col-md-6">
                     <div class="form-group">
                        <label class="control-label ">Store Name </label>
                        <input type="text" name="store_name" class="form-control" readonly value="{{$user->store_name??''}}">
                     </div>
                  </div>

                  <div class="col-md-6">
                     <div class="form-group">
                        <label class="control-label ">Store Phone </label>
                        <input type="number" class="form-control" name="store_phone" readonly value="{{($data['store_phone'])??''}}">
                     </div>
                  </div>

                  <div class="col-md-12">
                     <h4 class="mt-5">Shipping Address</h4>
                     <hr>
                     <div class="row">
      
                        <div class="col-md-6">
                           <div class="form-group">
                              <label class="control-label ">Address </label>
                              <input type="text" class="form-control" name="shipping_address" readonly value="{{($data['shipping_address'])??''}}">
                           </div>
                        </div>
      
                        {{-- <div class="col-md-6">
                           <div class="form-group">
                              <label class="control-label ">Store Address </label>
                              <input type="text" class="form-control" name="shipping_store_address" value="{{($data['shipping_store_address'])??''}}">
                           </div>
                        </div> --}}
      
                        <div class="col-md-6">
                           <div class="form-group">
                              <label class="control-label ">Street-1</label>
                              <input type="text" class="form-control" name="shipping_street_1" readonly value="{{($data['shipping_street_1'])??''}}">
                           </div>
                        </div>
                        <div class="col-md-6">
                           <div class="form-group">
                              <label class="control-label ">Street-2</label>
                              <input type="text" class="form-control" name="shipping_street_2" readonly value="{{($data['shipping_street_2'])??''}}">
                           </div>
                        </div>
                        <div class="col-md-6">
                           <div class="form-group">
                              <label class="control-label ">Country</label>
                              <select id="country" name="country" class="form-control" disabled>
                                 <option value="">Select Country</option>
                                 @foreach ($countries as $country)
                                 <option value="{{$country->id}}" {{(isset($data['country']) && $data['country']== $country->id)? 'selected' :''}}>
                                 {{$country->name}}
                                 </option>
                                 @endforeach
                              </select>
                           </div>
                        </div>               
                        <div class="col-md-6">
                           <div class="form-group">
                              <label class="control-label ">Zip</label>
                              <input type="number" class="form-control" name="shipping_zip" readonly value="{{($data['shipping_zip'])??''}}">
                           </div>
                        </div>
                     </div>
                  </div>
                  
      
               @elseif($user->vendor_type == 'personal')
                  <div class="col-md-6">
                     <div class="form-group">
                        <label class="control-label ">First Name </label>
                        <input type="text" name="first_name" class="form-control" value="{{$user->first_name??''}}" readonly>
                     </div>
                  </div>

                  <div class="col-md-6">
                     <div class="form-group">
                        <label class="control-label ">Last Name </label>
                        <input type="text" name="last_name" class="form-control" value="{{$user->last_name??''}}" readonly>
                     </div>
                  </div>

                  <div class="col-md-6">
                     <div class="form-group">
                        <label>Payment Certificate </label>
                        <input type="file" class="form-control" id="exampleInputuname_1" name="payment_certificate" disabled>
                     </div>

                     <div class="col-md-4">
                        <div class="form-group">
                           @if(isset($vendor_profile->payment_certificate))
                           {{-- <img class="vendor_image" src="{{url('vendor-shop'.$vendor_profile->payment_certificate)}}" style="height:100px;width:100px;" alt="image"> --}}
                           @else
                           @endif
                        </div>
                     </div>
                     @if(isset($vendor_profile->payment_certificate) && !empty($vendor_profile->payment_certificate))
                        <div class="col-md-6 form-group pt-4">
                           <a href="{{url('vendor-shop/'.$vendor_profile->payment_certificate)}}" download>{{$vendor_profile->payment_certificate}}</a>
                        </div>
                     @endif
                  </div>

                  <div class="col-md-6">
                     <div class="form-group">
                        <label>Bank Account Number</label>
                        <input type="number" class="form-control" name="account_number2" value="{{$vendor_profile->account_number ??''}}" readonly>
                     </div>
                  </div>
      
                  @if($user->country_id == '117')
                     <div class="col-md-6">
                        <div class="form-group">
                           <label class="form-label" value="hidden">Bank Name</label>
                              <select name="bank_name2" class="form-control select2 bank_name" id="bank_name2" readonly>
                                 <option value="" > Select Bank Name</option>
                                 @foreach ($bankList as $item)
                                 <option value="{{$item->Value}}" {{isset($vendor_profile->bank_name) && $vendor_profile->bank_name == $item->Value ? 'selected' : ''}}>{{$item->Text ?? '' }}</option>
                                 @endforeach
                              </select>
                        </div>
                     </div>
                  @else
                     <div class="col-md-6">
                        <div class="form-group">
                           <label>Bank Name</label>
                           <input type="text" class="form-control" name="bank_name2" value="{{$vendor_profile->bank_name ??''}}"readonly>
                        </div>
                     </div>
                  @endif
                     
                  <div class="col-md-6">
                     <div class="form-group">
                        <label>Account Holder Name</label>
                        <input type="text" class="form-control" name="account_holder_name2" value="{{$vendor_profile->account_holder_name ??''}}" readonly>
                     </div>
                  </div>
                  
                  <div class="col-md-6">
                     <div class="form-group">
                        <label>IBAN Number</label>
                        <input type="text" class="form-control" name="ibn_number2" value="{{$vendor_profile->ibn_number ??''}}" readonly>
                     </div>
                  </div>

                  <div class="col-md-6">
                     <div class="form-group">
                        <label class="control-label ">Store Name </label>
                        <input type="text" name="store_name" class="form-control" value="{{$user->store_name??''}}" readonly>
                     </div>
                  </div>

                  <div class="col-md-6">
                     <div class="form-group">
                        <label class="form-label">Home Address</label>
                        <input type="text" class="form-control" name="home_address2" value="{{$vendor_profile->home_address ??''}}" readonly>
                     </div>
                  </div>

                  <div class="col-md-6">
                     <div class="form-group">
                        <label>Partners</label>
                        <input type="number" class="form-control" name="partners" value="{{$vendor_profile->partners ??''}}" readonly>
                     </div>
                  </div>

                  <div class="col-md-6">
                     <div class="form-group">
                        <label>Partner's Name</label>
                        <input type="text" class="form-control" name="partner_name" value="{{$vendor_profile->partner_name ??''}}" readonly>
                     </div>
                  </div>

                  <div class="col-md-6">
                     <div class="form-group">
                        <label>Ceo Name</label>
                        <input type="text" class="form-control" name="ceo_name" value="{{$vendor_profile->ceo_name ??''}}" readonly>
                     </div>
                  </div>

                  <div class="col-md-12">
                     <h4 class="mt-5">Shipping Address</h4>
                     <hr>
                     <div class="row">
      
                        <div class="col-md-6">
                           <div class="form-group">
                              <label class="control-label ">Address </label>
                              <input type="text" class="form-control" name="shipping_address" value="{{($data['shipping_address'])??''}}" readonly>
                           </div>
                        </div>
      
                        {{-- <div class="col-md-6">
                           <div class="form-group">
                              <label class="control-label ">Store Address </label>
                              <input type="text" class="form-control" name="shipping_store_address" value="{{($data['shipping_store_address'])??''}}">
                           </div>
                        </div> --}}
      
                        <div class="col-md-6">
                           <div class="form-group">
                              <label class="control-label ">Street-1</label>
                              <input type="text" class="form-control" name="shipping_street_1" value="{{($data['shipping_street_1'])??''}}" readonly>
                           </div>
                        </div>
                        <div class="col-md-6">
                           <div class="form-group">
                              <label class="control-label ">Street-2</label>
                              <input type="text" class="form-control" name="shipping_street_2" value="{{($data['shipping_street_2'])??''}}" readonly>
                           </div>
                        </div>
                        {{-- <div class="col-md-6">
                           <div class="form-group">
                              <label class="control-label ">Country</label>
                              <select id="country" name="country" class="form-control">
                                 <option value="">Select Country</option>
                                 @foreach ($countries as $country)
                                 <option value="{{$country->id}}" {{(isset($data['country']) && $data['country']== $country->id)? 'selected' :''}}>
                                 {{$country->name}}
                                 </option>
                                 @endforeach
                              </select>
                           </div>
                        </div> --}}               
                        <div class="col-md-6">
                           <div class="form-group">
                              <label class="control-label ">Zip</label>
                              <input type="number" class="form-control" name="shipping_zip" value="{{($data['shipping_zip'])??''}}" readonly>
                           </div>
                        </div>
                     </div>
                  </div>

               @else
               
                  <div class="col-md-6">
                     <div class="form-group">
                        <label class="control-label ">First Name </label>
                        <input type="text" name="first_name" class="form-control" value="{{$user->first_name??''}}" readonly>
                     </div>
                  </div>

                  {{-- {{$user}} --}}
                  <div class="col-md-6">
                     <div class="form-group">
                        <label class="control-label ">Last Name </label>
                        <input type="text" name="last_name" class="form-control" value="{{$user->last_name ?? ''}}" readonly>
                     </div>
                  </div> 

                  <div class="col-md-6">
                     <div class="form-group">
                        <label class="form-label">Home Address</label>
                        <input type="text" class="form-control" name="home_address1" value="{{$vendor_profile->home_address ??''}}"readonly>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="form-group">
                        <label>ID Proof</label>
                        <input type="file" class="form-control" id="exampleInputuname_1" name="id_proof" readonly>
                     </div>
                     <div class="col-md-4">
                        <div class="form-group">
                           @if(isset($vendor_profile->id_proof))
                           {{-- <img class="vendor_image" src="{{url('vendor-shop'.$vendor_profile->original_civil_information)}}" style="height:100px;width:100px;" alt="image"> --}}
                           @else
                           @endif
                        </div>
                     </div>
                     @if(isset($vendor_profile->id_proof) && !empty($vendor_profile->id_proof))
                        <div class="col-md-6 form-group pt-4">
                           <a href="{{url('vendor-shop/'.$vendor_profile->id_proof)}}" download readonly>{{$vendor_profile->id_proof}}</a>
                        </div>
                     @endif
                  </div> 

                  <div class="col-md-12">
                     <h4 class="mt-5">Address</h4>
                     <hr>
                     <div class="row">
                        <div class="col-md-6">
                           <div class="form-group">
                              <label class="control-label ">Store Address </label>
                              <input type="text" class="form-control" name="store_address" id="store_address" value="{{($data['store_address'])??''}}" readonly>
                           </div>
                        </div>
      
                        <div class="col-md-6">
                           <div class="form-group">
                              <label class="control-label ">Street-1</label>
                              <input type="text" class="form-control" name="street_1" id="street_1" value="{{($data['street_1'])??''}}" readonly>
                           </div>
                        </div>
                        <div class="col-md-6">
                           <div class="form-group">
                              <label class="control-label ">Street-2</label>
                              <input type="text" class="form-control" name="street_2" id="street_2" value="{{($data['street_2'])??''}}" readonly>
                           </div>
                        </div>
                  
                        <div class="col-md-6">
                           <div class="form-group">
                              <label class="control-label ">Country</label>
                              <select id="country_id" name="country_id" class="form-control" readonly>
                                 <option value="">Select Country</option>
                                 @foreach ($countries as $country)
                                 <option value="{{$country->id}}" {{(isset($user->country_id) && $user->country_id == $country->id)? 'selected' :''}}>{{$country->name ?? ''}}</option>
                                 @endforeach
                              </select>
                           </div>
                        </div>
                        {{-- <div class="col-md-6">
                           <div class="form-group">
                              <label class="control-label ">State</label>
                              <!--  <input type="text" class="form-control"  name="state" value="{{($data['state'])??''}}">
                                 -->
                              <select id="state" name="state" class="form-control">
                              @foreach ($states as $state)
                              <option value="{{$state->state_id}}" {{($data['state']== $state->state_id)? 'selected' :''}}>
                              {{$state->state_name}}
                              </option>
                              @endforeach
                              </select>
                           </div>
                        </div> --}}
                        {{-- <div class="col-md-6">
                           <div class="form-group">
                              <label class="control-label ">City</label>
                              <!--  <input type="text" class="form-control"  name="city" value="{{($data['city'])??''}}"> -->
                              <select id="city" name="city" class="form-control">
                              @foreach ($cities as $city)
                              <option value="{{$city->city_id}}" {{($data['city']==   $city->city_id)? 'selected' :''}}>
                              {{$city->city_name}}
                              </option>
                              @endforeach
                              </select>
                           </div>
                        </div> --}}
                        <div class="col-md-6">
                           <div class="form-group">
                              <label class="control-label ">Zip</label>
                              <input type="number" class="form-control" name="zip" id="zip" value="{{($data['zip'])??''}}" readonly>
                           </div>
                        </div>
                     </div>
                  </div>

                  <div class="col-md-12">
                     <h4 class="mt-5">Shipping Address</h4>
                     <div class="form-group">
                        <input type="checkbox" id="checkBox" value="1" name="checkBox" readonly {{($user->checkBox == 1) ? 'checked':''}} onclick="FillAddressInput()" > Same as above
                     </div>
                     <hr>
                     <div class="row">
      
                        <div class="col-md-6">
                           <div class="form-group">
                              <label class="control-label ">Address </label>
                              <input type="text" class="form-control" name="shipping_address" readonly id="shipping_address" value="{{($data['shipping_address'])??''}}">
                           </div>
                        </div>
      
                        {{-- <div class="col-md-6">
                           <div class="form-group">
                              <label class="control-label ">Store Address </label>
                              <input type="text" class="form-control" name="shipping_store_address" value="{{($data['shipping_store_address'])??''}}">
                           </div>
                        </div> --}}
      
                        <div class="col-md-6">
                           <div class="form-group">
                              <label class="control-label ">Street-1</label>
                              <input type="text" class="form-control" readonly name="shipping_street_1" id="shipping_street_1" value="{{($data['shipping_street_1'])??''}}">
                           </div>
                        </div>
                        <div class="col-md-6">
                           <div class="form-group">
                              <label class="control-label ">Street-2</label>
                              <input type="text" class="form-control" readonly name="shipping_street_2" id="shipping_street_2" value="{{($data['shipping_street_2'])??''}}">
                           </div>
                        </div>
                        <div class="col-md-6">
                           <div class="form-group">
                              <label class="control-label ">Country</label>
                              <select id="country" name="country" class="form-control">
                                 <option value="">Select Country</option>
                                 @foreach ($countries as $country)
                                 <option value="{{$country->id}}" {{(isset($data['country']) && $data['country']== $country->id)? 'selected' :''}}>
                                 {{$country->name}}
                                 </option>
                                 @endforeach
                              </select>
                           </div>
                        </div>                
                        <div class="col-md-6">
                           <div class="form-group">
                              <label class="control-label ">Zip</label>
                              <input type="number" class="form-control" readonly name="shipping_zip" id="shipping_zip" value="{{($data['shipping_zip'])??''}}">
                           </div>
                        </div>
                     </div>
                  </div>
                  @endif




               @elseif($user->venderPlan->business_type == 'company')
                  <div class="col-md-6">
                     <div class="form-group">
                        <label class="form-label">Company Name</label>
                        <input type="text" class="form-control" readonly name="company_name" value="{{$vendor_profile->company_name ??''}}">
                     </div>
                  </div>

                  <div class="col-md-6">
                     <div class="form-group">
                        <label>Memorandum Of Association</label>
                        <input type="file" class="form-control" readonly id="exampleInputuname_1" name="memorandum_of_association" disabled>
                     </div>
                     <div class="col-md-4">
                        <div class="form-group">
                           @if(isset($vendor_profile->memorandum_of_association))
                           {{-- <img class="vendor_image" src="{{url('vendor-shop'.Auth::user()->VendorProfile->memorandum_of_association)}}" style="height:100px;width:100px;" alt="image"> --}}
                           @else
                           @endif
                        </div>
                     </div>
                     @if(isset($vendor_profile->memorandum_of_association) && !empty($vendor_profile->memorandum_of_association))
                        <div class="col-md-6 form-group pt-4">
                           <a href="{{url('vendor-shop/'.$vendor_profile->memorandum_of_association)}}" download>{{$vendor_profile->memorandum_of_association}}</a>
                        </div>
                     @endif
                  </div> 
                 
      
                  <div class="col-md-6">
                     <div class="form-group">
                        <label>Commercial License</label>
                        <input type="file" class="form-control" id="exampleInputuname_1" name="commercial_license" disabled >
                     </div>
                     <div class="col-md-4">
                        <div class="form-group">
                           @if(isset($vendor_profile->commercial_license))
                           {{-- <img class="vendor_image" src="{{url('vendor-shop'.$vendor_profile->commercial_license)}}" style="height:100px;width:100px;" alt="image"> --}}
                           @else
                           @endif
                        </div>
                     </div>
                     @if(isset($vendor_profile->commercial_license) && !empty($vendor_profile->commercial_license))
                        <div class="col-md-6 form-group pt-4">
                           <a href=" {{url('vendor-shop/'.$vendor_profile->commercial_license)}} " download>{{$vendor_profile->commercial_license}}</a>
                        </div>
                     @endif   
                  </div>
                  
      
                  <div class="col-md-6">
                     <div class="form-group">
                        <label>Signature Approval</label>
                        <input type="file" class="form-control" id="exampleInputuname_1" name="signature_approval" disabled >
                     </div>
                     <div class="col-md-4">
                        <div class="form-group">
                           @if(isset($vendor_profile->signature_approval))
                           {{-- <img class="vendor_image" src="{{url('vendor-shop'.$vendor_profile->signature_approval)}}" style="height:100px;width:100px;" alt="image"> --}}
                           @else
                           @endif
                        </div>
                     </div>
                     @if(isset($vendor_profile->signature_approval) && !empty($vendor_profile->signature_approval))
                        <div class="col-md-6 form-group pt-4">
                           <a href="{{url('vendor-shop/'.$vendor_profile->signature_approval)}}" download>{{$vendor_profile->signature_approval}}</a>
                        </div>
                     @endif
                  </div>
                  
                  <div class="col-md-6">
                     <div class="form-group">
                        <label>Extract from the Ministry Of Commerce</label>
                        <input type="file" class="form-control" id="exampleInputuname_1" name="ministy_of_commerce" disabled>
                     </div>
                     <div class="col-md-4">
                        <div class="form-group">
                           @if(isset($vendor_profile->ministy_of_commerce))
                           {{-- <img class="vendor_image" src="{{url('vendor-shop'.$vendor_profile->ministy_of_commerce)}}" style="height:100px;width:100px;" alt="image"> --}}
                           @else
                           @endif
                        </div>
                     </div>
                     @if(isset($vendor_profile->ministy_of_commerce) && !empty($vendor_profile->ministy_of_commerce))
                        <div class="col-md-6 form-group pt-4">
                           <a href="{{url('vendor-shop/'.$vendor_profile->ministy_of_commerce)}}" download>{{$vendor_profile->ministy_of_commerce}}</a>
                        </div>
                     @endif
                  </div>
                  
      
                  <div class="col-md-6">
                     <div class="form-group">
                        <label>Original Civil Information</label>
                        <input type="file" class="form-control" id="exampleInputuname_1" name="original_civil_information" disabled>
                     </div>
                     <div class="col-md-4">
                        <div class="form-group">
                           @if(isset($vendor_profile->original_civil_information))
                           {{-- <img class="vendor_image" src="{{url('vendor-shop'.$vendor_profile->original_civil_information)}}" style="height:100px;width:100px;" alt="image"> --}}
                           @else
                           @endif
                        </div>
                     </div>
                     @if(isset($vendor_profile->original_civil_information) && !empty($vendor_profile->original_civil_information))
                        <div class="col-md-6 form-group pt-4">
                           <a href="{{url('vendor-shop/'.$vendor_profile->original_civil_information)}}" download>{{$vendor_profile->original_civil_information}}</a>
                        </div>
                     @endif
                  </div> 
                  
      
                  <div class="col-md-6">
                     <div class="form-group">
                        <label>Company Bank Account </label>
                        <input type="file" class="form-control" id="exampleInputuname_1" name="company_bank_account" disabled >
                     </div>
                     <div class="col-md-4">
                        <div class="form-group">
                           @if(isset($vendor_profile->company_bank_account))
                           {{-- <img class="vendor_image" src="{{url('vendor-shop'.$vendor_profile->company_bank_account)}}" style="height:100px;width:100px;" alt="image"> --}}
                           @else
                           @endif
                        </div>
                     </div>
                     @if(isset($vendor_profile->company_bank_account) && !empty($vendor_profile->company_bank_account))
                     <div class="col-md-6 form-group pt-4">
                        <a href="{{url('vendor-shop/'.$vendor_profile->company_bank_account)}}" download>{{$vendor_profile->company_bank_account}}</a>
                     </div>
                     @endif   
                  </div>

                  <div class="col-md-6">
                     <div class="form-group">
                        <label>Bank Account Number</label>
                        <input type="number" class="form-control" name="account_number1" value="{{$vendor_profile->account_number ??''}}" min="0" readonly>
                     </div>
                  </div>               
      
                  @if($user->country_id == '117')
                     <div class="col-md-6">
                        <div class="form-group">
                           <label class="form-label" value="hidden">Bank Name</label>
                              <select name="bank_name1" class="form-control select2 bank_name" id="bank_name1" disabled>
                                 <option value="" > Select Bank Name</option>
                                    @foreach ($bankList as $item)
                                    <option value="{{$item->Value}}" {{isset($vendor_profile->bank_name) && $vendor_profile->bank_name == $item->Value ? 'selected' : ''}}>{{$item->Text ?? '' }}</option>
                                    @endforeach
                              </select>
                        </div>
                     </div>
                  @else
                     <div class="col-md-6">
                        <div class="form-group">
                           <label>Bank Name</label>
                           <input type="text" class="form-control" name="bank_name1" value="{{$vendor_profile->bank_name ??''}}" readonly>
                        </div>
                     </div>
                 @endif
      
                  <div class="col-md-6">
                     <div class="form-group">
                        <label>Account Holder Name</label>
                        <input type="text" class="form-control" name="account_holder_name1" value="{{$vendor_profile->account_holder_name ??''}}" readonly>
                     </div>
                  </div>
      
                  <div class="col-md-6">
                     <div class="form-group">
                        <label>IBAN Number</label>
                        <input type="text" class="form-control" name="ibn_number1" value="{{$vendor_profile->ibn_number ??''}}" readonly>
                     </div>
                  </div>

                  <div class="col-md-6">
                     <div class="form-group">
                        <label class="form-label">Business Number</label>
                        <input type="number" class="form-control" name="business_number" value="{{$vendor_profile->business_number ??''}}" readonly>
                     </div>
                  </div>

                  <div class="col-md-6">
                     <div class="form-group">
                        <label class="form-label">Work Address</label>
                        <input type="text" class="form-control" name="work_address" value="{{$vendor_profile->work_address ??''}}" readonly>
                     </div>
                  </div>

                  <div class="col-md-6">
                     <div class="form-group">
                        <label class="control-label ">Store Name </label>
                        <input type="text" name="store_name" class="form-control" value="{{$user->store_name??''}}" readonly>
                     </div>
                  </div>

                  <div class="col-md-6">
                     <div class="form-group">
                        <label class="control-label ">Store Phone </label>
                        <input type="number" class="form-control" name="store_phone" value="{{($data['store_phone'])??''}}" readonly>
                     </div>
                  </div>

                  <div class="col-md-12">
                     <h4 class="mt-5">Shipping Address</h4>
                     <hr>
                     <div class="row">
      
                        <div class="col-md-6">
                           <div class="form-group">
                              <label class="control-label ">Address </label>
                              <input type="text" class="form-control" name="shipping_address" value="{{($data['shipping_address'])??''}}" readonly>
                           </div>
                        </div>
      
                        {{-- <div class="col-md-6">
                           <div class="form-group">
                              <label class="control-label ">Store Address </label>
                              <input type="text" class="form-control" name="shipping_store_address" value="{{($data['shipping_store_address'])??''}}">
                           </div>
                        </div> --}}
      
                        <div class="col-md-6">
                           <div class="form-group">
                              <label class="control-label ">Street-1</label>
                              <input type="text" class="form-control" name="shipping_street_1" value="{{($data['shipping_street_1'])??''}}" readonly>
                           </div>
                        </div>
                        <div class="col-md-6">
                           <div class="form-group">
                              <label class="control-label ">Street-2</label>
                              <input type="text" class="form-control" name="shipping_street_2" value="{{($data['shipping_street_2'])??''}}" readonly>
                           </div>
                        </div>
                        <div class="col-md-6">
                           <div class="form-group">
                              <label class="control-label ">Country</label>
                              <select id="country" name="country" class="form-control" disabled>
                                 <option value="">Select Country</option>
                                 @foreach ($countries as $country)
                                 <option value="{{$country->id}}" {{(isset($data['country']) && $data['country']== $country->id)? 'selected' :''}}>
                                 {{$country->name}}
                                 </option>
                                 @endforeach
                              </select>
                           </div>
                        </div>               
                        <div class="col-md-6">
                           <div class="form-group">
                              <label class="control-label ">Zip</label>
                              <input type="number" class="form-control" name="shipping_zip" value="{{($data['shipping_zip'])??''}}" readonly>
                           </div>
                        </div>
                     </div>
                  </div>
                  
      
               @elseif($user->venderPlan->business_type == 'personal')
               {{-- @elseif($user->vendor_type == 'personal') --}}
                  <div class="col-md-6">
                     <div class="form-group">
                        <label class="control-label ">First Name </label>
                        <input type="text" name="first_name" class="form-control" value="{{$user->first_name??''}}" readonly>
                     </div>
                  </div>

                  <div class="col-md-6">
                     <div class="form-group">
                        <label class="control-label ">Last Name </label>
                        <input type="text" name="last_name" class="form-control" value="{{$user->last_name??''}}" readonly>
                     </div>
                  </div>

                  <div class="col-md-6">
                     <div class="form-group">
                        <label>Payment Certificate </label>
                        <input type="file" class="form-control" id="exampleInputuname_1" name="payment_certificate" readonly>
                     </div>

                     <div class="col-md-4">
                        <div class="form-group">
                           @if(isset($vendor_profile->payment_certificate))
                            {{-- <img class="vendor_image" src="{{url('vendor-shop'.$vendor_profile->payment_certificate)}}" style="height:100px;width:100px;" alt="image"> --}}
                           @else
                           @endif
                        </div>
                     </div>
                     @if(isset($vendor_profile->payment_certificate) && !empty($vendor_profile->payment_certificate))
                        <div class="col-md-6 form-group pt-4">
                           <a href="{{url('vendor-shop/'.$vendor_profile->payment_certificate)}}" download >{{$vendor_profile->payment_certificate}}</a>
                        </div>
                     @endif
                  </div>

                  <div class="col-md-6">
                     <div class="form-group">
                        <label>Bank Account Number</label>
                        <input type="number" class="form-control" name="account_number2" value="{{$vendor_profile->account_number ??''}}" readonly>
                     </div>
                  </div>
      
                  @if($user->country_id == '117')
                     <div class="col-md-6">
                        <div class="form-group">
                           <label class="form-label" value="hidden">Bank Name</label>
                              <select name="bank_name2" class="form-control select2 bank_name" id="bank_name2" disabled>
                                 <option value="" > Select Bank Name</option>
                                 @foreach ($bankList as $item)
                                 <option value="{{$item->Value}}" {{isset($vendor_profile->bank_name) && $vendor_profile->bank_name == $item->Value ? 'selected' : ''}}>{{$item->Text ?? '' }}</option>
                                 @endforeach
                              </select>
                        </div>
                     </div>
                  @else
                     <div class="col-md-6">
                        <div class="form-group">
                           <label>Bank Name</label>
                           <input type="text" class="form-control" name="bank_name2" value="{{$vendor_profile->bank_name ??''}}" readonly>
                        </div>
                     </div>
                  @endif
                     
                  <div class="col-md-6">
                     <div class="form-group">
                        <label>Account Holder Name</label>
                        <input type="text" class="form-control" name="account_holder_name2" value="{{$vendor_profile->account_holder_name ??''}}" readonly>
                     </div>
                  </div>
                  
                  <div class="col-md-6">
                     <div class="form-group">
                        <label>IBAN Number</label>
                        <input type="text" class="form-control" name="ibn_number2" value="{{$vendor_profile->ibn_number ??''}}" readonly>
                     </div>
                  </div>

                  <div class="col-md-6">
                     <div class="form-group">
                        <label class="control-label ">Store Name </label>
                        <input type="text" name="store_name" class="form-control" value="{{$user->store_name??''}}" readonly>
                     </div>
                  </div>

                  <div class="col-md-6">
                     <div class="form-group">
                        <label class="form-label">Home Address</label>
                        <input type="text" class="form-control" name="home_address2" value="{{$vendor_profile->home_address ??''}}" readonly>
                     </div>
                  </div>

                  <div class="col-md-6">
                     <div class="form-group">
                        <label>Partners</label>
                        <input type="number" class="form-control" name="partners" value="{{$vendor_profile->partners ??''}}" readonly>
                     </div>
                  </div>

                  <div class="col-md-6">
                     <div class="form-group">
                        <label>Partner's Name</label>
                        <input type="text" class="form-control" name="partner_name" value="{{$vendor_profile->partner_name ??''}}" readonly>
                     </div>
                  </div>

                  <div class="col-md-6">
                     <div class="form-group">
                        <label>Ceo Name</label>
                        <input type="text" class="form-control" name="ceo_name" value="{{$vendor_profile->ceo_name ??''}}" readonly>
                     </div>
                  </div>

                  <div class="col-md-12">
                     <h4 class="mt-5">Shipping Address</h4>
                     <hr>
                     <div class="row">
      
                        <div class="col-md-6">
                           <div class="form-group">
                              <label class="control-label ">Address </label>
                              <input type="text" class="form-control" name="shipping_address" value="{{($data['shipping_address'])??''}}" readonly>
                           </div>
                        </div>
      
                        {{-- <div class="col-md-6">
                           <div class="form-group">
                              <label class="control-label ">Store Address </label>
                              <input type="text" class="form-control" name="shipping_store_address" value="{{($data['shipping_store_address'])??''}}">
                           </div>
                        </div> --}}
      
                        <div class="col-md-6">
                           <div class="form-group">
                              <label class="control-label ">Street-1</label>
                              <input type="text" class="form-control" name="shipping_street_1" value="{{($data['shipping_street_1'])??''}}" readonly>
                           </div>
                        </div>
                        <div class="col-md-6">
                           <div class="form-group">
                              <label class="control-label ">Street-2</label>
                              <input type="text" class="form-control" name="shipping_street_2" value="{{($data['shipping_street_2'])??''}}" readonly>
                           </div>
                        </div>
                        {{-- <div class="col-md-6">
                           <div class="form-group">
                              <label class="control-label ">Country</label>
                              <select id="country" name="country" class="form-control">
                                 <option value="">Select Country</option>
                                 @foreach ($countries as $country)
                                 <option value="{{$country->id}}" {{(isset($data['country']) && $data['country']== $country->id)? 'selected' :''}}>
                                 {{$country->name}}
                                 </option>
                                 @endforeach
                              </select>
                           </div>
                        </div> --}}               
                        <div class="col-md-6">
                           <div class="form-group">
                              <label class="control-label ">Zip</label>
                              <input type="number" class="form-control" name="shipping_zip" value="{{($data['shipping_zip'])??''}}" readonly>
                           </div>
                        </div>
                     </div>
                  </div>

               @else
               
                  <div class="col-md-6">
                     <div class="form-group">
                        <label class="control-label ">First Name </label>
                        <input type="text" name="first_name" class="form-control" value="{{$user->first_name??''}}" readonly>
                     </div>
                  </div>

                  {{-- {{$user}} --}}
                  <div class="col-md-6">
                     <div class="form-group">
                        <label class="control-label ">Last Name </label>
                        <input type="text" name="last_name" class="form-control" value="{{$user->last_name ?? ''}}" readonly>
                     </div>
                  </div> 

                  <div class="col-md-6">
                     <div class="form-group">
                        <label class="form-label">Home Address</label>
                        <input type="text" class="form-control" name="home_address1" value="{{$vendor_profile->home_address ??''}}" readonly>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="form-group">
                        <label>ID Proof</label>
                        <input type="file" class="form-control" id="exampleInputuname_1" name="id_proof" >
                     </div>
                     <div class="col-md-4">
                        <div class="form-group">
                           @if(isset($vendor_profile->id_proof))
                           {{-- <img class="vendor_image" src="{{url('vendor-shop'.$vendor_profile->original_civil_information)}}" style="height:100px;width:100px;" alt="image"> --}}
                           @else
                           @endif
                        </div>
                     </div>
                     @if(isset($vendor_profile->id_proof) && !empty($vendor_profile->id_proof))
                        <div class="col-md-6 form-group pt-4">
                           <a href="{{url('vendor-shop/'.$vendor_profile->id_proof)}}" download>{{$vendor_profile->id_proof}}</a>
                        </div>
                     @endif
                  </div> 

                  <div class="col-md-12">
                     <h4 class="mt-5">Address</h4>
                     <hr>
                     <div class="row">
                        <div class="col-md-6">
                           <div class="form-group">
                              <label class="control-label ">Store Address </label>
                              <input type="text" class="form-control" name="store_address" id="store_address" value="{{($data['store_address'])??''}}">
                           </div>
                        </div>
      
                        <div class="col-md-6">
                           <div class="form-group">
                              <label class="control-label ">Street-1</label>
                              <input type="text" class="form-control" name="street_1" id="street_1" value="{{($data['street_1'])??''}}">
                           </div>
                        </div>
                        <div class="col-md-6">
                           <div class="form-group">
                              <label class="control-label ">Street-2</label>
                              <input type="text" class="form-control" name="street_2" id="street_2" value="{{($data['street_2'])??''}}">
                           </div>
                        </div>
                    
                        <div class="col-md-6">
                           <div class="form-group">
                              <label class="control-label ">Country</label>
                              <select id="country_id" name="country_id" class="form-control">
                                 <option value="">Select Country</option>
                                 @foreach ($countries as $country)
                                 <option value="{{$country->id}}" {{(isset($user->country_id) && $user->country_id == $country->id)? 'selected' :''}}>{{$country->name ?? ''}}</option>
                                 @endforeach
                              </select>
                           </div>
                        </div>
                       
                        <div class="col-md-6">
                           <div class="form-group">
                              <label class="control-label ">Zip</label>
                              <input type="number" class="form-control" name="zip" id="zip" value="{{($data['zip'])??''}}">
                           </div>
                        </div>
                     </div>
                  </div>

                  <div class="col-md-12">
                     <h4 class="mt-5">Shipping Address</h4>
                     <div class="form-group">
                        <input type="checkbox" id="checkBox" value="1" name="checkBox" {{($user->checkBox == 1) ? 'checked':''}} onclick="FillAddressInput()" > Same as above
                     </div>
                     <hr>
                     <div class="row">
      
                        <div class="col-md-6">
                           <div class="form-group">
                              <label class="control-label ">Address </label>
                              <input type="text" class="form-control" name="shipping_address" id="shipping_address" value="{{($data['shipping_address'])??''}}">
                           </div>
                        </div>
      
                        <div class="col-md-6">
                           <div class="form-group">
                              <label class="control-label ">Street-1</label>
                              <input type="text" class="form-control" name="shipping_street_1" id="shipping_street_1" value="{{($data['shipping_street_1'])??''}}">
                           </div>
                        </div>
                        <div class="col-md-6">
                           <div class="form-group">
                              <label class="control-label ">Street-2</label>
                              <input type="text" class="form-control" name="shipping_street_2" id="shipping_street_2" value="{{($data['shipping_street_2'])??''}}">
                           </div>
                        </div>
                        <div class="col-md-6">
                           <div class="form-group">
                              <label class="control-label ">Country</label>
                              <select id="country" name="country" class="form-control">
                                 <option value="">Select Country</option>
                                 @foreach ($countries as $country)
                                 <option value="{{$country->id}}" {{(isset($data['country']) && $data['country']== $country->id)? 'selected' :''}}>
                                 {{$country->name}}
                                 </option>
                                 @endforeach
                              </select>
                           </div>
                        </div>                
                        <div class="col-md-6">
                           <div class="form-group">
                              <label class="control-label ">Zip</label>
                              <input type="number" class="form-control" name="shipping_zip" id="shipping_zip" value="{{($data['shipping_zip'])??''}}">
                           </div>
                        </div>
                     </div>
                  </div>

               @endif

               <div class="col-md-6">
                  <div class="form-group">
                     <label class="control-label " >Email </label>
                     <input type="email" class="form-control" name="email" value="{{$user->email??''}}" readonly>
                  </div>
               </div>

               <div class="col-md-6">
                  <div class="form-group">
                     <label class="control-label ">Phone Number </label>
                     <input type="number" name="phone" class="form-control" value="{{$user->phone??''}}" readonly>
                  </div>
               </div>

                <div class="col-md-6">
                  <div class="form-group">
                     <label class="control-label ">Additional Notes </label>
                     <input type="text" name="label1" class="form-control" value="{{$vendor_profile->label1??''}}" readonly>
                  </div>
               </div>

            {{-- <div class="col-md-6">
               <div class="form-group">
                  <label class="control-label ">Commision Value </label>
                  <input type="number" name="commision_value" class="form-control" value="{{$user->commision_value ?? ''}}" min="0">
               </div>
            </div> --}}

            <div class="col-md-6">
               <div class="form-group">
                  <label class="control-label ">Commision Percentage</label>
                  <input type="number" name="comm_percentage" class="form-control" value="{{$user->comm_percentage ?? ''}}" min="0" readonly>
               </div>
            </div>
            @if(Auth::user()->roles->first()->title == 'Admin')
               
               <div class="col-md-6" >
                  <div class="form-group ">
                     <label class="form-label" value="hidden" >Active Status</label>
                     <select name="status" class="form-control select2 status" id ="status" disabled>
                        <option value="1" {{ old('status') ? ((old('status') == 1) ? 'selected' : '' ) : ( (isset($user) && $user->status == 1) ? 'selected' : '' ) }} >Active</option>
                        <option value="0" {{ old('status') ? ((old('status') == 0) ? 'selected' : '' ) : ( (isset($user) && $user->status == 0) ? 'selected' : '' ) }} >In-Active</option>
                     </select>
                  </div>                  
               </div>
               <div class="col-md-6" id="inactive-fields" style="display: none;">
                  <div class="form-group">
                     <label class="form-label" for="description">Reason</label>
                     <input type="text" name="description" id="description" value="{{$user->description ?? ''}}" readonly>
                  </div>
               </div>

               <div class="col-md-6">
                  <div class="form-group">
                     <label class="form-label" value="hidden">Vendor Publish Status</label>
                     <select name="vendor_publish_status" class="form-control select2 vendor_publish_status" id="vendor_publish_status" disabled>
                        <option value="" > Select Publish Status</option>
                        <option value="pending" {{$user->vendor_publish_status=='pending' ? 'selected' : ''}}>Pre-approved</option>
                        <option value="approved" {{$user->vendor_publish_status=='approved' ? 'selected' : ''}}>Approved</option>
                        <option value="rejected" {{$user->vendor_publish_status=='rejected' ? 'selected' : ''}}>Rejected</option>
                     </select>
                  </div>
               </div>
            @endif 
         </div>
            <!-- <div class="form-actions" id="add_space">
                <button class="btn btn-success-light mt-3">Save & update</button>
            </div> -->

         {{-- <form method="POST" action="{{ route('supplier',['id' => $vender_id])}}">
            @csrf
            <input type="hidden" value="{{$vendor_profile->original_civil_information}}" name="Civil_Id">
            <input type="hidden" value="{{$vendor_profile->commercial_license}}" name="Commercial License">
            <input type="hidden" value="{{$vendor_profile->signature_approval}}" name="Signature Authorization">
            <input type="hidden" value="{{$vendor_profile->memorandum_of_association}}" name="Articles of Association">
            <input type="hidden" value="{{$vendor_profile->company_bank_account}}" name="Bank Account Letter">
            <input type="hidden" value="{{$vendor_profile->ministy_of_commerce}}" name="Commercial Register">

            <button type="submit" style="float:right;">Pass to myFatoorah</button>
            
         </form> --}}
      </form>
         <!-- <form method="POST" action="{{ route('upload-supplier-documents', $vender_id)}}">
            <input type="hidden" value="{{$vender_id}}" name="vendor_id">
            <input type="hidden" value="{{$user->vendor_type}}" name="vendor_type">
            @csrf
            <input type="hidden" value="{{$vendor_profile->original_civil_information ?? ' '}}" name="Civil_Id">
            <input type="hidden" value="{{$vendor_profile->commercial_license ?? ' '}}" name="Commercial License">
            <input type="hidden" value="{{$vendor_profile->signature_approval ?? ''}}" name="Signature Authorization">
            <input type="hidden" value="{{$vendor_profile->memorandum_of_association ?? ' '}}" name="Articles_of_Association">
            <input type="hidden" value="{{$vendor_profile->company_bank_account ?? ' '}}" name="Bank_Account_Letter">
            <input type="hidden" value="{{$vendor_profile->ministy_of_commerce ?? ' '}}" name="Commercial Register">
            <input type="hidden" value="{{$vendor_profile->payment_certificate ?? ' '}}" name="Payment Certificate">
            <input type="hidden" value="{{$vendor_profile->id_proof ?? ' '}}" name="Id Proof">
            <button type="submit" style="float:right;"> Pass to myFatoorah</button>
         </form> -->
         
         <!-- <form method="POST" action="{{ route('create-supplier',['id' => $vender_id]) }}">
            <input type="hidden" value="{{$vender_id}}" name="vendor_id">
            @csrf
            <button type="submit" style="float:right; margin-right:20px;">Create Supplier</button>
         </form> -->


      <hr>

      <form action="{{ route('dashboard.vendorsettings.store') }}" method="post" enctype="multipart/form-data">
         <input type="hidden" value="1" name="form_no">
         <input type="hidden" value="{{$vender_id}}" name="vendor_id">
         @csrf
         <h3 class="mt-5">Optional Fields</h3>
         <hr>
         <div class="row">
            <div class="col-md-6">
               {{-- <form action="{{ route('upload') }}" method="POST" enctype="multipart/form-data"> --}}
               <form action="{{ route('upload-image') }}" method="POST" enctype="multipart/form-data">
                  <input type="hidden" value="{{$vender_id}}" name="vendor_id">
                  @csrf
                  <div class="form-group">
                     <label> Store Logo </label><br>
                     <input type="file" name="store_logo" id="store_logo" value="{{$user->store_logo}}" accept="image/*" disabled>
                  </div>
                    <div class="col-md-4">
                     <div class="form-group">
                        <img class="vendor_image" id="croppedImage" src="{{url('vendor-shop/'.$user->store_logo)}}" style="height:100px;width:100px;" alt="Cropped image" >
                     </div>
                     <!-- <div>
                        <button type="submit" id="cropButton">Upload</button>
                     </div> -->
                  </div> 
               </form>
            </div>
      
            <div class="col-md-6">
               {{-- <form action="{{ route('uploads') }}" method="POST" enctype="multipart/form-data"> --}}
               <form action="{{ route('uploads-image') }}" method="POST" enctype="multipart/form-data">
                  <input type="hidden" value="{{$vender_id}}" name="vendor_id">
                  @csrf
                  <div class="form-group"> 
                     <label>Store Banner </label><br>
                     <input type="file" name="banner_profile" id="banner_profile" value="{{$user->banner_profile}}" accept="image/*" disabled>
                  </div>

                  <div class="col-md-4">
                     <div class="form-group">
                        {{-- <img class="vendor_image" id="croppedImage" src="{{url('/images/vendor/settings/'.$user->banner_profile)}}" style="height:100px;width:100px;" alt="Cropped image"> --}}
                        <img class="vendor_image" id="croppedImage" src="{{url('vendor-shop/'.$user->banner_profile)}}" style="height:100px;width:100px;" alt="Cropped image">
                     </div>
                     <!-- <div>
                        <button type="submit" id="cropButtons">Upload</button>
                     </div> -->
                  </div>
               </form>
            </div>
         </div>
<br>
         <div class="row">
         
            <div class="col-md-6">
               <div class="form-group">
                  <label class="control-label"> Store Banner Description</label>
                  <textarea class="form-control" id="exampleInputuname_1" name="store_banner_desccription" disabled>{{isset($data['store_banner_desccription']) ? $data['store_banner_desccription'] : '' }}</textarea>
               </div>
            </div>
            
            <div class="col-md-6">
               <div class="form-group">
                  <label class="control-label ">Store url </label>
                  <input type="text" name="store_url" class="form-control " value="{{$user->store_url??''}}" readonly>
               </div>
            </div>
           
            @if($user->active_plan_id == null)
               @if($user->vendor_type == 'company')
               {{-- @if($user->vendor_type == 'company') --}}
                  <div class="col-md-6">
                     <div class="form-group">
                        <label class="control-label">Tax Number</label>
                        <input type="text" class="form-control" name="tax_number" value="{{$vendor_profile->tax_number ??''}}">
                     </div>
                  </div>

                  
            
                  <div class="col-md-6">
                     <div class="form-group">
                        <label class="control-label">Work Email</label>
                        <input type="email" class="form-control" name="work_email" value="{{$vendor_profile->work_email ??''}}" readonly>
                     </div>
                  </div>

                  
               @elseif($user->vendor_type == 'personal')
               {{-- @elseif($user->vendor_type == 'personal') --}}
                  {{-- <div class="col-md-6">
                     <div class="form-group">
                        <label class="form-label">Home Address</label>
                        <input type="text" class="form-control" name="home_address2" value="{{$vendor_profile->home_address ??''}}">
                     </div>
                  </div> --}}

      
                  
               @else
                  <div class="col-md-6">
                     <div class="form-group">
                        <label class="control-label ">Store Name </label>
                        <input type="text" name="store_name" class="form-control " value="{{$user->store_name ??''}}" readonly>
                     </div>
                  </div>
               @endif

               <div class="col-md-6">
                     <div class="form-group">
                        <label class="control-label ">Additional Notes </label>
                        <input type="text" name="label2" class="form-control" value="{{$vendor_profile->label2??''}}" readonly>
                     </div>
                  </div>
         
               @if(Auth::user()->roles->first()->title == 'Admin')
               {{-- <div class="col-md-6">
                  <div class="form-group">
                     <label class="form-label" value="hidden">Subscription Status</label>
                     <select name="subscription_status" class="form-control select2 subscription_status" id="subscription_status">
                        <option value="" > Select Subscription Status</option>
                        <option value="pending" {{$user->subscription_status=='pending' ? 'selected' : ''}}>Pending</option>
                        <option value="success" {{$user->subscription_status=='success' ? 'selected' : ''}}>Success</option>
                     </select>
                  </div>
               </div> --}}
               <div class="col-md-6">
                  <div class="form-group">
                     <label class="form-label" value="hidden">Payment Status</label>
                     <select name="payment_status" class="form-control select2 payment_status" id="payment_status" disabled>
                        <option value="" > Select Payment Status</option>
                        <option value="1" {{ old('payment_status') ? ((old('payment_status') == 1) ? 'selected' : '' ) : ( (isset($user) && $user->payment_status == 1) ? 'selected' : '' ) }} >Approved</option>
                        <option value="0" {{ old('payment_status') ? ((old('payment_status') == 0) ? 'selected' : '' ) : ( (isset($user) && $user->payment_status == 0) ? 'selected' : '' ) }} >Pending</option>
                     </select>
                  </div>
               </div>
            @endif

        



            @elseif($user->venderPlan->business_type == 'company')
            {{-- @if($user->vendor_type == 'company') --}}
               <div class="col-md-6">
                  <div class="form-group">
                     <label class="control-label">Tax Number</label>
                     <input type="text" class="form-control" name="tax_number" value="{{$vendor_profile->tax_number ??''}}" readonly>
                  </div>
               </div>

               
         
               <div class="col-md-6">
                  <div class="form-group">
                     <label class="control-label">Work Email</label>
                     <input type="email" class="form-control" name="work_email" value="{{$vendor_profile->work_email ??''}}" readonly>
                  </div>
               </div>

               
            @elseif($user->venderPlan->business_type == 'personal')
            {{-- @elseif($user->vendor_type == 'personal') --}}
               {{-- <div class="col-md-6">
                  <div class="form-group">
                     <label class="form-label">Home Address</label>
                     <input type="text" class="form-control" name="home_address2" value="{{$vendor_profile->home_address ??''}}" readonly>
                  </div>
               </div> --}}

   
               
            @else
               <div class="col-md-6">
                  <div class="form-group">
                     <label class="control-label ">Store Name </label>
                     <input type="text" name="store_name" class="form-control " value="{{$user->store_name ??''}}" readonly>
                  </div>
               </div>
            @endif

             <div class="col-md-6">
                  <div class="form-group">
                     <label class="control-label ">Additional Notes </label>
                     <input type="text" name="label2" class="form-control" value="{{$vendor_profile->label2??''}}" readonly>
                  </div>
               </div>
            
            @if(Auth::user()->roles->first()->title == 'Admin')
            {{-- <div class="col-md-6">
               <div class="form-group">
                  <label class="form-label" value="hidden">Subscription Status</label>
                  <select name="subscription_status" class="form-control select2 subscription_status" id="subscription_status">
                     <option value="" > Select Subscription Status</option>
                     <option value="pending" {{$user->subscription_status=='pending' ? 'selected' : ''}}>Pending</option>
                     <option value="success" {{$user->subscription_status=='success' ? 'selected' : ''}}>Success</option>
                  </select>
               </div>
            </div> --}}
            <div class="col-md-6">
               <div class="form-group">
                  <label class="form-label" value="hidden">Payment Status</label>
                  <select name="payment_status" class="form-control select2 payment_status" id="payment_status" disabled>
                     <option value="" > Select Payment Status</option>
                     <option value="1" {{ old('payment_status') ? ((old('payment_status') == 1) ? 'selected' : '' ) : ( (isset($user) && $user->payment_status == 1) ? 'selected' : '' ) }} >Approved</option>
                     <option value="0" {{ old('payment_status') ? ((old('payment_status') == 0) ? 'selected' : '' ) : ( (isset($user) && $user->payment_status == 0) ? 'selected' : '' ) }} >Pending</option>
                  </select>
               </div>
            </div>
          @endif 
         </div>
         <!-- <div class="form-actions" id="add_space">
            <button class="btn btn-success-light mt-3">Save & update</button>
         </div> -->
      </form>
   <hr>

      <form action="{{ route('dashboard.vendorsettings.store') }}" method="post" enctype="multipart/form-data">
      <input type="hidden" value="3" name="form_no">
      <input type="hidden" value="{{$vender_id}}" name="vendor_id">
         @csrf
         <input type="hidden" value="{{$vender_id}}" name="vendor_id">
         <div class="row">
            <div class="col-md-12">
               <h4 class="mt-5">Social links</h4>
               <hr>
               <div class="row">
                  <div class="col-md-6">
                     <div class="form-group">
                        <div class="left-inner-addon input-container">
                           <i class="fa fa-instagram"></i>
                           <input type="text" class="form-control" readonly placeholder="instagram" name="instagram" value="{{($data['instagram'])??''}}" />
                        </div>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="form-group">
                        <div class="left-inner-addon input-container">
                           <i class="fa fa-youtube"></i>
                           <input type="text" class="form-control" readonly placeholder="youtube" name="youtube" value="{{($data['youtube'])??''}}" />
                        </div>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="form-group">
                        <div class="left-inner-addon input-container">
                           <i class="fa fa-twitter"></i>
                           <input type="text" class="form-control" readonly placeholder="twitter" name="twitter" value="{{($data['twitter'])??''}}" />
                        </div>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="form-group">
                        <div class="left-inner-addon input-container">
                           <i class="fa fa-linkedin"></i>
                           <input type="text" class="form-control" readonly placeholder="linkedin" name="linkedin" value="{{($data['linkedin'])??''}}" />
                        </div>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="form-group">
                        <div class="left-inner-addon input-container">
                           <i class="fa fa-facebook"></i>
                           <input type="text" class="form-control" readonly placeholder="Facebook" name="facebook" value="{{($data['facebook'])??''}}" />
                        </div>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="form-group">
                        <div class="left-inner-addon input-container">
                           <i class="fa fa-pinterest"></i>
                           <input type="text" class="form-control" readonly placeholder="pinterest" name="pinterest" value="{{($data['pinterest'])??''}}" />
                        </div>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="form-group">
                        <div class="left-inner-addon input-container">
                           <i class="fa fa-snapchat"></i>
                           <input type="text" class="form-control" readonly placeholder="snapchat" name="snapchat" value="{{($data['snapchat'])??''}}" />
                        </div>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="form-group">
                        <div class="left-inner-addon input-container">
                           <i class="fa fa-tiktok"></i>
                           <input type="text" class="form-control" readonly placeholder="tiktok" name="tiktok" value="{{($data['tiktok'])??''}}" />
                        </div>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="form-group">
                        <div class="left-inner-addon input-container">
                           <i class="fa fa-threads"></i>
                           <input type="text" class="form-control" readonly placeholder="threads" name="threads" value="{{($data['threads'])??''}}" />
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <!-- <div class="row">
            <div class="col-md-12">
               <h4 class="mt-5">Selling Areas</h4>
               <hr>
               <div class="row">
                  <div class="col-md-6">
                     <div class="form-group">
                        <label class="control-label ">Select City</label>
                        <select name="citystatecountry[]" id="city" class="form-control select2" multiple>
                           {{-- @php
                           if(!empty($data['citystatecountry'])){
                           $array = json_decode($data['citystatecountry']);
                           }
                           else{
                           $array = [];
                           }
                           @endphp
                           @if(count($stateCity)>0)
                           @foreach($stateCity as $key => $val)
                           <optgroup label="{{$val->state_name}}">
                           @foreach($val->city as $k1 => $v1)
                           <option value="{{$v1->city_id}}" {{isset($data['citystatecountry']) && in_array($v1->city_id,$array) ? 'selected' : ''}}>{{$v1->city_name}}</option>
                           @endforeach
                           @endforeach
                           @endif --}}
                        </select>
                     </div>
                  </div>
               </div>
            </div>
         </div> -->
         <!-- <div class="form-actions" id="add_space">
            <button class="btn btn-success-light mt-3">Save & update</button>
         </div> -->
      </form>

    <form action="{{ route('dashboard.vendor.store') }}" method="post" enctype="multipart/form-data" style="margin-top:20px">
      <input type="hidden" value="5" name="form_no">
      <input type="hidden" value="{{$vender_id}}" name="vendor_id">
         @csrf
         <input type="hidden" value="{{$vender_id}}" name="vendor_id">
         <input type="hidden" name="isTimeUpdate" value="yes">
         <div class="col-md-12">
               <h4> 
                  Store Timing 
               </h4>
               <hr>
            </div>
            <div class="form-group">
               @if(isset($data) && (count($user->vendor_availability)>0))
                   @foreach($user->vendor_availability as $value)
                       <input type="hidden" name="vendor_available_id[]" value="{{ $value->id }}">
   
                       <div class="row">
                           <div class="form-group col-md-3">
                               <div class="form-check">
                                   <label class="form-check-label text-muted">
                                       <input class="form-check-input " type="checkbox" disabled name="weekday[{{$value->week_day}}]" {{ $value->status == 1 ? 'checked' : '' }} value="1"> {{ $week_arr[$value->week_day] }}
                                   </label>
                               </div>
                           </div>
   
                           <div class="form-group col-md-3">
                               <input type="time" readonly name="start_time[{{$value->week_day}}]" class="form-control" value="{{ $value->start_time }}">
                           </div>
   
                           <div class="form-group col-md-3">
                               <input type="time" readonly name="end_time[{{$value->week_day}}]" class="form-control" value="{{ $value->end_time }}">
                           </div>
                       </div>
                   @endforeach
               @else
                   @for($i=1; $i<=7; $i++)
                       <div class="row">
                           <div class="form-group col-md-3">
                               <div class="form-check">
                                   <label class="form-check-label text-muted">
                                       <input class="form-check-input " readonly type="checkbox" name="weekday[{{$i}}]" {{ old('weekday[$i]') ? 'checked' : '' }} value="1"> {{ $week_arr[$i] }}
                                   </label>
                               </div>
                           </div>
   
                           <div class="form-group col-md-3">
                               <input type="time" readonly name="start_time[{{$i}}]" class="form-control" value="09:00">
                           </div>
   
                           <div class="form-group col-md-3">
                               <input type="time" readonly name="end_time[{{$i}}]" class="form-control" value="17:00">
                           </div>
                       </div>
                   @endfor
               @endif
               <!-- <div class="form-actions" id="add_space">
                  <button class="btn btn-success-light mt-3">Save & update</button>
               </div> -->
               </div>
            </div>
      </form>

      <form action="{{ route('dashboard.vendor.store') }}" method="post" enctype="multipart/form-data">
         <input type="hidden" value="4" name="form_no">
         <input type="hidden" value="{{$vender_id}}" name="vendor_id">
         @csrf
         <input type="hidden" value="{{$vender_id}}" name="vendor_id">
         <h4 class="mt-5">Feature Store</h4>
         <hr>
         <div class="row">
            @if(Auth::user()->roles->first()->title == "Admin")
               <div class="col-md-12">
                  <!-- <h4 class="mt-5">Vendor Approval Options</h4>
                  <hr> -->
                  <div class="row">
                  <div class="col-md-4">
                     <div class="form-group">
                        <label class="switch">
                        <input type="checkbox" id="auto-approve" name="" {{ isset($user) && ($user['feature_vendor']) ?  'checked' : '' }} disabled>
                        <span class="slider round" ></span>
                        </label>
                        <label for="scales">Make It Featured Store</label>
                     </div>
                  </div>
                  </div>
               </div>
            @endif
            <!-- <div class="form-actions" id="add_space">
               <button class="btn btn-success-light mt-3">Save & update</button>
            </div> -->
         </div>
      </form>

      <h4 class="mt-5">Verification Details</h4>
         <hr>
         <div class="row">
            @if(Auth::user()->roles->first()->title == "Admin")
               <div class="col-md-12">
                  <!-- <h4 class="mt-5">Vendor Approval Options</h4>
                  <hr> -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label" value="hidden">Verification Type</label>
                                <input type="text" class="form-control" name="verification_type" value="{{$vendor_profile->verification_type ??''}}" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label" value="hidden">Verification Date</label>
                                <input type="text" class="form-control" name="verification_date" value="{{$vendor_profile->verification_date ??''}}" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label" value="hidden">Verification Mode Type</label>
                                <input type="text" class="form-control" name="verification_mode_type" value="{{$vendor_profile->verification_mode_type ??''}}" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label" value="hidden">Verification Mode</label>
                                <input type="text" class="form-control" name="verification_mode" value="{{$vendor_profile->verification_mode ??''}}" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label" value="hidden">Verification Schedule</label>
                                <input type="text" class="form-control" name="verification_schedule" value="{{$vendor_profile->verification_schedule ??''}}" readonly>
                            </div>
                        </div>
                    </div>
               </div>
            @endif
      <div class="modal fade" id="cropImageModal" tabindex="-1" aria-labelledby="cropImageModalLabel" aria-hidden="true">
         <div class="modal-dialog">
             <div class="modal-content">
                 <div class="modal-header">
                     <h5 class="modal-title" id="cropImageModalLabel">Crop Image</h5>
                     <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                 </div>
                 <div class="modal-body">
                     <div class="img-container">
                         <img id="imageToCrop" src="#" alt="Image to crop">
                     </div>
                 </div>
                 <div class="modal-footer">
                     <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                     <button type="button" class="btn btn-primary" id="cropAndUpload">Crop and Upload</button>
                 </div>
             </div>
         </div>
     </div>
   
     <div class="modal fade" id="cropImageModals" tabindex="-1" aria-labelledby="cropImageModalLabels" aria-hidden="true">
      <div class="modal-dialog">
          <div class="modal-content">
              <div class="modal-header">
                  <h5 class="modal-title" id="cropImageModalLabels">Crop Image</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                  <div class="img-containers">
                      <img id="imageToCrops" src="#" alt="Image to crop">
                  </div>
              </div>
              <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                  <button type="button" class="btn btn-primary" id="cropAndUploads">Crop and Upload</button>
              </div>
          </div>
      </div>
  </div>
</div>

{{-- <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog" role="document">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">De-activate Account</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <div class="modal-body">
            <form method="POST" action="{{ url('dashboard/vendor-reject') }}">
            @csrf
           <div class="form-group">
               <label for="message-text" class="col-form-label">Description</label>
               <textarea class="form-control" id="message-text" name="description"></textarea>
               <input type="hidden" name="user_id" value="" id="vendorID">
           </div>
           
         </div>
         <div class="modal-footer">
           <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
           <button type="submit" class="btn btn-primary">Submit</button>
         </div>
       </form>
      </div>
   </div>
 </div> --}}

 <div class="modal fade" id="statusChangeModal" tabindex="-1" role="dialog" aria-labelledby="statusChangeModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
         <div class="modal-content">
               <div class="modal-header">
                     <h5 class="modal-title" id="statusChangeModalLabel">Status Change Confirmation</h5>
                     <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                     </button>
               </div>
               <div class="modal-body">
                     Are you sure you want to change the status?
               </div>
               <div class="modal-footer">
                     <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                     <button type="button" class="btn btn-primary">Confirm</button>
               </div>
         </div>
   </div>
</div>


@endsection
@section('js')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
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
<script src="{{ URL::asset('assets/plugins/chart/Chart.bundle.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/chart/utils.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/wysiwyag/jquery.richtext.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/wysiwyag/wysiwyag.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/summernote/summernote-bs4.js') }}"></script>
<script src="{{ URL::asset('assets/js/summernote.js') }}"></script>
<script src="{{ URL::asset('assets/js/formeditor.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/multipleselect/multi-select.js') }}"></script>

<script src="{{ URL::asset('assets/plugins/datatable/jquery.dataTables.min.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/datatable/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/datatable/datatable.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/datatable/dataTables.responsive.min.js') }}"></script>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.6/cropper.min.js"></script>

<script>
   if (document.getElementById('normal-shipping').checked) {
     $(".normal-shipping").show();
   } else {
     $(".normal-shipping").hide();
   }
   if (document.getElementById('city-shipping').checked) {
     $(".city-shipping").show();
   } else {
     $(".normal-shipping").hide();
   }
   
   function normalShipping() {
     if ($('#normal-shipping').is(":checked"))
       $(".normal-shipping").show();
     else
       $(".normal-shipping").hide();
   }
   
   function cityShipping() {
     if ($('#city-shipping').is(":checked"))
       $(".city-shipping").show();
     else
       $(".city-shipping").hide();
   }
   
   
   
   $(document).ready(function() {
   
   
   
     $('#country').on('change', function() {
   
   
   
       var idCountry = this.value;
   
   
   
       $("#state").html('');
   
   
   
       $.ajax({
   
   
   
         url: "{{url('dashboard/fetch-states')}}",
   
   
   
         type: "POST",
   
   
   
         data: {
   
   
   
           country_id: idCountry,
   
   
   
           _token: '{{csrf_token()}}'
   
   
   
         },
   
   
   
         dataType: 'json',
   
   
   
         success: function(result) {
   
   
   
           $('#state').html('<option value="">Select State</option>');
   
   
   
           $.each(result.states, function(key, value) {
   
   
   
             $("#state").append('<option value="' + value
   
   
   
               .state_id + '">' + value.state_name + '</option>');
   
   
   
           });
   
   
   
           $('#city').html('<option value="">Select City</option>');
   
   
   
   
   
   
   
         }
   
   
   
       });
   
   
   
   
   
   
   
     });
   
   
   
     $('#state').on('change', function() {
   
   
   
       var idState = this.value;
   
   
   
       $("#city").html('');
   
   
   
       $.ajax({
   
   
   
         url: "{{url('dashboard/fetch-cities')}}",
   
   
   
         type: "POST",
   
   
   
         data: {
   
   
   
           state_id: idState,
   
   
   
           _token: '{{csrf_token()}}'
   
   
   
         },
   
   
   
         dataType: 'json',
   
   
   
         success: function(res) {
   
   
   
           $('#city').html('<option value="">Select City</option>');
           $.each(res.cities, function(key, value) {
             $("#city").append('<option value="' + value
               .city_id + '">' + value.city_name + '</option>');
           });
         }
       });
     });
   });

   
</script>

<script>
   function rejectVendor(id){
        $('#vendorID').val(id); 
        if(id!=''){
            $('#vendorModel').modal('show');
        }
        
   }
</script>
<script>
	$(document).ready(function() {

		if ($('#business_type').val() == 'advertisement') {
			$(".pro-variants").show();
         $(".pro-variant").hide();
			$(".pro-single").hide();

		}
		if ($('#business_type').val() == 'company') {
			$(".pro-variants").hide();
         $(".pro-variant").hide();
			$(".pro-single").show();

		}
		if ($('#business_type').val() == 'personal') {
			$(".pro-variant").show();
         $(".pro-variants").hide();
			$(".pro-single").hide();
		}

      if ($('#status').val() == 1) {
			$(".pro-inactive").hide();
		}

      if($('#status').val() == 0){
         $(".pro-inactive").show();
      }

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

		$(document).on('change', '#business_type', function(event) {
			var business_type = $('#business_type').val();
			if (business_type == "advertisement") {
				$('.pro-single').hide();
            $(".pro-variant").hide();
				$(".pro-variants").show();
			} else if (business_type == "company") {
				$('.pro-single').show();
            $(".pro-variant").hide();
				$(".pro-variants").hide();
			} else if (business_type == "personal"){
				$('.pro-single').hide();
				$(".pro-variants").hide();
            $(".pro-variant").show();
			}else{
            $('.pro-single').hide();
				$(".pro-variants").hide();
            $(".pro-variant").hide();
         }
		});

		// $(document).on('change', '#status', function(event) {
		// 	var status = $('#status').val();
		// 	if (status == 1) {
		// 		$('.pro-inactive').hide();
		// 	}else if(status == 0){
  //           $('.pro-inactive').show();
  //        }else{
  //           $('.pro-inactive').hide();
  //        }
		// });

		$(document).on('change', '.vendor_status', function(event) {
			if($(this).val() == 0) {
            rejectVendor({{$user->id}});
         }
		});

      $( document ).ready(function() {
         $( "#status" ).change(function() {
            $('#fileUploadModal').modal('show')
         });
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
    $(document).ready(function() {
        $('#status').on('change', function() {
            if ($(this).val() === '0') {
                $('#inactive-fields').show();
            } else {
                $('#inactive-fields').hide();
            }
        });
    });
</script>


<script type="text/javascript">
   function FillAddressInput() {
      let checkBox = document.getElementById('checkBox');
      let store_address = document.getElementById("store_address");
      let street_1 = document.getElementById("street_1");
      let street_2 = document.getElementById("street_2");
      let zip = document.getElementById("zip");
      let country_id = document.getElementById("country_id");
      // window.alert(store_address.value);
      
      let shipping_address = document.getElementById("shipping_address");
      let shipping_street_1 = document.getElementById("shipping_street_1");
      let shipping_street_2 = document.getElementById("shipping_street_2");
      let shipping_zip = document.getElementById("shipping_zip");
      let country = document.getElementById("country");
      if (checkBox.checked === true) {
         let store_addressValue = store_address.value;
         let street_1Value = street_1.value;
         let street_2Value = street_2.value;
         let zipValue = zip.value;
         let country_idValue = country_id.value;

         shipping_address.value = store_addressValue; 
         shipping_street_1.value = street_1Value; 
         shipping_street_2.value = street_2Value;   
         shipping_zip.value = zipValue;     
         country.value = country_idValue;
      // window.alert(shipping_zip.value);

      } else {
         shipping_address.value = "";
         shipping_street_1.value = ""; 
         shipping_street_2.value = "";     
         shipping_zip.value = "";     
         country.value = "";          
      }
   }
</script>

{{-- <script>
   $(document).ready(function() {
       // Listen for the select input change event
       $('#status').change(function() {
           // Show a Bootstrap modal popup
           $('#statusChangeModal').modal('show');
       });
   });
</script> --}}


<script>
   $(document).ready(function() {
       // Listen for the select input change event
       $('#status').change(function() {
           // Show a Bootstrap modal popup
           $('#statusChangeModal').modal('show');
       });

       // Listen for the "Confirm" button click in the modal
       $('#statusChangeModal').on('click', '.btn-primary', function() {
           // Get the selected status value
           var selectedStatus = $('#status').val();

           // Send an Ajax request to update the user's status
           $.ajax({
               method: 'POST',
               url: '/update-status', // Replace with your Laravel route for status update
               data: {
                   status: selectedStatus,
               },
               success: function(response) {
                   // Handle the success response (e.g., update UI)
                   $('#statusChangeModal').modal('hide'); // Hide the modal
               },
               error: function(error) {
                   // Handle errors if any
               }
           });
       });
   });
</script>

<script>
   const imageInput = document.getElementById('imageInput');
   const cropperContainer = document.getElementById('cropperContainer');
   let cropper;

   imageInput.addEventListener('change', function () {
      const file = this.files[0];
      const reader = new FileReader();

      reader.onload = function (e) {
         const img = document.createElement('img');
         img.src = e.target.result;
         cropperContainer.innerHTML = '';
         cropperContainer.appendChild(img);

         cropper = new Cropper(img, {
               aspectRatio: 1,  // Set the aspect ratio as needed
               viewMode: 1,    // Set the view mode as needed
         });
      };

      reader.readAsDataURL(file);
   });

   // Example using a button to crop and upload
   // const cropButton = document.getElementById('cropButton');

   cropButton.addEventListener('click', function () {
      const croppedCanvas = cropper.getCroppedCanvas();
      if (croppedCanvas) {
         croppedCanvas.toBlob(function (blob) {
               // Create a FormData object and append the blob data
               const formData = new FormData();
               formData.append('croppedImage', blob, 'cropped.jpg');

              // Use fetch to send the image to the server
               fetch('dashboard.vendorsettings.store', {
                  method: 'POST',
                  body: formData
               })
               .then(response => response.json())
               .then(data => {
                  // Handle the server response
                  console.log(data);
               })
               .catch(error => {
                  console.error('Error:', error);
               });
         });
      }
   });

</script>

<script>
   $(document).ready(function() {
    let cropper;
    let croppedImageDataURL;

    // Initialize the Cropper.js instance when the modal is shown
    $('#cropImageModal').on('shown.bs.modal', function() {
        cropper = new Cropper($('#imageToCrop')[0], {
            aspectRatio: 1 / 1,
            viewMode: 1,
            autoCropArea: 0.8,
        });
    });

    // Destroy the Cropper.js instance when the modal is hidden
    $('#cropImageModal').on('hidden.bs.modal', function() {
        cropper.destroy();
        cropper = null;
    });

    // Show the image cropping modal when an image is selected
    $('#store_logo').on('change', function(event) {
        const file = event.target.files[0];
        const fileReader = new FileReader();

        fileReader.onload = function(e) {
            $('#imageToCrop').attr('src', e.target.result);
            $('#cropImageModal').modal('show');
        };

        fileReader.readAsDataURL(file);
    });

    // Handle the "Crop and Upload" button click
    $('#cropAndUpload').on('click', function() {
        croppedImageDataURL = cropper.getCroppedCanvas().toDataURL();
        uploadCroppedImage();
        $('#cropImageModal').modal('hide');
    });

    // Upload the cropped image to the server
    function uploadCroppedImage() {
        const formData = new FormData();
       

        formData.append('_token', $('input[name=_token]').val());
        formData.append('image', dataURLtoFile(croppedImageDataURL, 'cropped-image.png'));
        $.ajax({
            url: '{{ route('upload') }}',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
            if (response.status === 'success') {
               // $('#croppedImage').attr('src', '{{url('/images/vendor/settings/')}}' + response.filename);
               $('#croppedImage').attr( src="{{url('/images/vendor/settings/')}}" + response.filename);
               $('#croppedImage').show();
            }
         },
            error: function(xhr, status, error) {
                // Handle errors
            },
        });
    }

    // Helper function to convert a data URL to a File object
    function dataURLtoFile(dataURL, filename) {
        const arr = dataURL.split(',');
        const mime = arr[0].match(/:(.*?);/)[1];
        const bstr = atob(arr[1]);
        let n = bstr.length;
        const u8arr = new Uint8Array(n);

        while (n--) {
            u8arr[n] = bstr.charCodeAt(n);
        }

        return new File([u8arr], filename, { type: mime });
    }
   });
</script>

<script>
   const imageInput = document.getElementById('imageInput');
   const cropperContainer = document.getElementById('cropperContainer');
   let cropper;

   imageInput.addEventListener('change', function () {
      const file = this.files[0];
      const reader = new FileReader();

      reader.onload = function (e) {
         const img = document.createElement('img');
         img.src = e.target.result;
         cropperContainer.innerHTML = '';
         cropperContainer.appendChild(img);

         cropper = new Cropper(img, {
               aspectRatio: 1,  // Set the aspect ratio as needed
               viewMode: 1,    // Set the view mode as needed
         });
      };

      reader.readAsDataURL(file);
   });

   // Example using a button to crop and upload
   const cropButtons = document.getElementById('cropButtons');

   cropButtons.addEventListener('click', function () {
      const croppedCanvas = cropper.getCroppedCanvas();
      if (croppedCanvas) {
         croppedCanvas.toBlob(function (blob) {
               // Create a FormData object and append the blob data
               const formData = new FormData();
               formData.append('croppedImage', blob, 'cropped.jpg');

              // Use fetch to send the image to the server
               fetch('dashboard.vendorsettings.store', {
                  method: 'POST',
                  body: formData
               })
               .then(response => response.json())
               .then(data => {
                  // Handle the server response
                  console.log(data);
               })
               .catch(error => {
                  console.error('Error:', error);
               });
         });
      }
   });

</script>


<script>
   $(document).ready(function() {
    let cropper;
    let croppedImageDataURL;

    // Initialize the Cropper.js instance when the modal is shown
    $('#cropImageModals').on('shown.bs.modal', function() {
        cropper = new Cropper($('#imageToCrop')[0], {
            aspectRatio: 1 / 1,
            viewMode: 1,
            autoCropArea: 0.8,
        });
    });

    // Destroy the Cropper.js instance when the modal is hidden
    $('#cropImageModals').on('hidden.bs.modal', function() {
        cropper.destroy();
        cropper = null;
    });

    // Show the image cropping modal when an image is selected
    $('#banner_profile').on('change', function(event) {
        const file = event.target.files[0];
        const fileReader = new FileReader();

        fileReader.onload = function(e) {
            $('#imageToCrop').attr('src', e.target.result);
            $('#cropImageModals').modal('show');
        };

        fileReader.readAsDataURL(file);
    });

    // Handle the "Crop and Upload" button click
    $('#cropAndUploads').on('click', function() {
        croppedImageDataURL = cropper.getCroppedCanvas().toDataURL();
        uploadCroppedImage();
        $('#cropImageModals').modal('hide');
    });

    // Upload the cropped image to the server
    function uploadCroppedImage() {
        const formData = new FormData();
        formData.append('_token', $('input[name=_token]').val());
        formData.append('image', dataURLtoFile(croppedImageDataURL, 'cropped-image.png'));
        $.ajax({
            url: '{{ route('uploads') }}',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
            if (response.status === 'success') {
               // $('#croppedImage').attr('src', '{{url('/images/vendor/settings/')}}' + response.filename);
               $('#croppedImage').attr( src="{{url('vendor-shop/')}}" + response.filename);
               // $('#croppedImage').attr( src="{{url('/images/vendor/settings/')}}" + response.filename);
               $('#croppedImage').show();
            }
         },
            error: function(xhr, status, error) {
                // Handle errors
            },
        });
    }

    // Helper function to convert a data URL to a File object
    function dataURLtoFile(dataURL, filename) {
        const arr = dataURL.split(',');
        const mime = arr[0].match(/:(.*?);/)[1];
        const bstr = atob(arr[1]);
        let n = bstr.length;
        const u8arr = new Uint8Array(n);

        while (n--) {
            u8arr[n] = bstr.charCodeAt(n);
        }

        return new File([u8arr], filename, { type: mime });
    }
   });
</script>
<script>
   $(document).ready(function() {
       let cropper;
       let croppedImageDataURL;

       // Initialize the Cropper.js instance when the modal is shown
       $('#cropImageModals').on('shown.bs.modal', function() {
           cropper = new Cropper($('#imageToCrops')[0], {
               aspectRatio: 1 / 1,
               viewMode: 1,
               autoCropArea: 0.8,
           });
       });

       // Destroy the Cropper.js instance when the modal is hidden
       $('#cropImageModals').on('hidden.bs.modal', function() {
           cropper.destroy();
           cropper = null;
       });

       // Show the image cropping modal when an image is selected
       $('#banner_profile').on('change', function(event) {
           const file = event.target.files[0];
           const fileReader = new FileReader();

           fileReader.onload = function(e) {
               $('#imageToCrops').attr('src', e.target.result);
               $('#cropImageModals').modal('show');
           };

           fileReader.readAsDataURL(file);
       });

       // Handle the "Crop and Upload" button click
       $('#cropAndUploads').on('click', function() {
           croppedImageDataURL = cropper.getCroppedCanvas().toDataURL();
           uploadCroppedImage();
           $('#cropImageModals').modal('hide');
       });

       // Upload the cropped image to the server
       function uploadCroppedImage() {
           const formData = new FormData();
           formData.append('_token', $('input[name=_token]').val());
           formData.append('image', dataURLtoFile(croppedImageDataURL, 'cropped-image.png'));
           $.ajax({
               url: '{{ route('uploads') }}',
               method: 'POST',
               data: formData,
               processData: false,
               contentType: false,
               success: function(response) {
                   if (response.status === 'success') {
                     //   $('#croppedImages').attr('src', "{{ url('/images/vendor/settings/') }}" + '/' + response.filename);
                       $('#croppedImages').attr('src', "{{ url('vendor-shop/') }}" + '/' + response.filename);
                       $('#croppedImages').show();
                   }
               },
               error: function(xhr, status, error) {
                   // Handle errors
               },
           });
       }

       // Helper function to convert a data URL to a File object
       function dataURLtoFile(dataURL, filename) {
           const arr = dataURL.split(',');
           const mime = arr[0].match(/:(.*?);/)[1];
           const bstr = atob(arr[1]);
           let n = bstr.length;
           const u8arr = new Uint8Array(n);

           while (n--) {
               u8arr[n] = bstr.charCodeAt(n);
           }

           return new File([u8arr], filename, { type: mime });
       }
   });
</script>
@endsection



