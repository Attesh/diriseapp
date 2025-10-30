@extends('layouts.vertical-menu.master')

@section('css')

<link href="{{ URL::asset('assets/plugins/datatable/dataTables.bootstrap4.min.css')}}" rel="stylesheet">

<link href="{{ URL::asset('assets/plugins/select2/select2.min.css')}}" rel="stylesheet">
<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.13.0/css/all.css">

@endsection
@section('content')


                        <!-- ROW-1 OPEN-->

                            <!-- ROW-1 OPEN -->
                            @if(Session::has('sussus'))
                            <div class="alert alert-success alert-dismissible fade show "role="alert" {{ Session::get('alert-class', 'alert-success') }}>{{ Session::get('sussus') }}
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            {{-- <p id="autohide" class="alert {{ Session::get('alert-class', 'alert-success') }}">{{ Session::get('sussus') }}</p> --}}
                            @endif
                            @if(Session::has('delete'))
                            <div class="alert alert-danger alert-dismissible fade show "role="alert" {{ Session::get('alert-class', 'alert-success') }}>{{ Session::get('delete') }}
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            {{-- <p id="autohide" class="alert {{ Session::get('alert-class', 'alert-success') }}">{{ Session::get('sussus') }}</p> --}}
                            @endif

                            <div class="row">

                            <div class="col-md-12 col-lg-12">

                                <div class="card">

                                    <div class="card-body">
                                        <form action="{{url('dashboard/buy-plan')}}" method="POST">
                                            @csrf
                                        <section id="pricing" class="pricing-content section-padding">
                                            <div class="container">					
                                                <div class="section-title text-center">
                                                    <h3><b>BUSINESS TYPE PLAN</b></h3>
                                                </div>				
                                                <div class="row text-center">									
                                                  <div class="col-lg-4 col-sm-6 col-xs-12 wow fadeInUp" style="{{ $user->vendor_type == 'advertisement' ? 'display:block' : 'display:none' }}" data-wow-duration="1s" data-wow-delay="0.1s" data-wow-offset="0" style="visibility: visible; animation-duration: 1s; animation-delay: 0.1s; animation-name: fadeInUp;">
                                                    {{-- <div class="col-lg-4 col-sm-6 col-xs-12 wow fadeInUp" style="{{ $user->vendorPlan->business_type == 'advertisement' ? 'display:block' : 'display:none' }}" data-wow-duration="1s" data-wow-delay="0.1s" data-wow-offset="0" style="visibility: visible; animation-duration: 1s; animation-delay: 0.1s; animation-name: fadeInUp;"> --}}
                                                        <div class="pricing_design">
                                                            <div class="single-pricing">
                                                                <div class="price-head">		
                                                                    <!-- <h3>Advertisement</h3> -->
                                                                    <h3>Showcasing Cloud Space</h3>
                                                                   <hr>
                                                                </div>
                                                                <ul>
                                                                    @foreach($advertisement as $item)
                                                                    <div class="row" style=" @if(Auth::user()->active_plan_id == $item['id'] )  color: #014e70;font-weight: 700; @endif ">
                                                                        <div class="col-6">
                                                                            <input type="radio" id="{{$item['id']}}" class="redio" name="plan_id" value="{{$item['id']}}" @if(Auth::user()->active_plan_id == $item['id']) Checked disabled @endif>
                                                                            <label for="{{$item['id']}}"   ><b>{{$item['label']}} @if(Auth::user()->active_plan_id == $item['id']) (Active) @endif</b></label>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            {{$item['amount']}} {{$item['currency']}} 
                                                                        </div>

                                                                    </div>
                                                                    @endforeach
                                                                    
                                                                </ul>
                                                                
                                                                
                                                            </div>
                                                        </div>
                                                    </div><!--- END COL -->	
                                                    <div class="col-lg-4 col-sm-6 col-xs-12 wow fadeInUp" style="{{ $user->vendor_type == 'advertisement' || $user->vendor_type == 'personal' ? 'display:block' : 'display:none' }}" data-wow-duration="1s" data-wow-delay="0.2s" data-wow-offset="0" style="visibility: visible; animation-duration: 1s; animation-delay: 0.2s; animation-name: fadeInUp;">
                                                        <div class="pricing_design">
                                                            <div class="single-pricing">
                                                              {{-- @if(Auth::user()->active_plan_id != null && (Auth::user()->vendor_type == 'advertisement' || Auth::user()->vendor_type == 'personal'))
                                                                {{$personal_discount.'% OFF'}} --}}
                                                                <button type="button" style=" background-color: white;color: black;border-radius: 28px;border: none;">@if(Auth::user()->active_plan_id != null && (Auth::user()->vendor_type == 'advertisement' || Auth::user()->vendor_type == 'personal'))
                                                                {{-- <button type="button" style="border-radius: 50px; background-color: white;color: black;padding: 8px 46px 8px 46px;font-size: 10px;font-weight: 600;font-family: inherit;border-radius: 28px;border: none;">@if(Auth::user()->active_plan_id != null && (Auth::user()->vendor_type == 'advertisement' || Auth::user()->vendor_type == 'personal')) --}}
                                                                  {{$personal_discount.'% OFF'}}</button>
                                                              @endif
                                                                <div class="price-head">		
                                                                    <h3>Cloud Office Space</h3>

                                                                    <hr>
                                                                </div>
                                                                <ul>
                                                                    @foreach($personal as $item)
                                                                    <div class="row" style=" @if(Auth::user()->active_plan_id == $item['id'])  color: #014e70;font-weight: 700; @endif ">
                                                                        <div class="col-6">
                                                                            <input type="radio" id="{{$item['id']}}" class="redio" name="plan_id" value="{{$item['id']}}" @if(Auth::user()->active_plan_id == $item['id']) Checked disabled @endif><label for="{{$item['id']}}"   ><b>{{$item['label']}} @if(Auth::user()->active_plan_id == $item['id']) (Active) @endif</b></label>
                                                                        </div>
                                                                        {{-- <div class="col-6">
                                                                            {{$item['amount']}} {{$item['currency']}} 
                                                                        </div> --}}

                                                                        <div class="col-6">
                                                                          <strike>{{$item['amount']}} {{$item['currency']}} </strike> &nbsp;&nbsp; {{$item['amount'] - ($item['amount'] * $personal_discount)/100}} {{$item['currency']}}
                                                                        </div>

                                                                    </div>
                                                                    @endforeach
                                                                </ul>
                                                                
                                                                
                                                            </div>
                                                        </div>
                                                    </div><!--- END COL -->	
                                                    <div class="col-lg-4 col-sm-6 col-xs-12 wow fadeInUp" style="{{ $user->vendor_type == 'advertisement' || $user->vendor_type == 'personal' || $user->vendor_type == 'company' ? 'display:block' : 'display:none' }}" data-wow-duration="1s" data-wow-delay="0.3s" data-wow-offset="0" style="visibility: visible; animation-duration: 1s; animation-delay: 0.3s; animation-name: fadeInUp;">
                                                        <div class="pricing_design">
                                                            <div class="single-pricing">
                                                              {{-- <button type="button" style="border-radius: 50px; background-color: white;color: black;padding: 8px 46px 8px 46px;font-size: 10px;font-weight: 600;font-family: inherit;border-radius: 28px;border: none;">@if(Auth::user()->active_plan_id != null && (Auth::user()->vendor_type == 'advertisement' || Auth::user()->vendor_type == 'personal')) --}}
                                                              <button type="button" style="border-radius: 50px; background-color: white;color: black;border-radius: 28px;border: none;">@if(Auth::user()->active_plan_id != null && (Auth::user()->vendor_type == 'advertisement' || Auth::user()->vendor_type == 'personal'))
                                                              {{-- <button type="button" style="border-radius: 50px; background-color: white;color: black;padding: 8px 46px 8px 46px;font-size: 10px;font-weight: 600;font-family: inherit;border-radius: 28px;border: none;">@if(Auth::user()->active_plan_id != null && (Auth::user()->vendor_type == 'advertisement' || Auth::user()->vendor_type == 'personal')) --}}
                                                                {{$company_discount.'% OFF'}}</button>
                                                              

                                                              @endif
                                                                <div class="price-head">		
                                                                    <h3>Enterprise Cloud Space</h3>
                                                                    <hr>
                                                                </div>
                                                                <ul>
                                                                    @foreach($company as $item)
                                                                    <div class="row" style=" @if(Auth::user()->active_plan_id == $item['id'])  color: #014e70;font-weight: 700; @endif ">
                                                                        <div class="col-6">
                                                                            <input type="radio" id="{{$item['id']}}" class="redio" name="plan_id" value="{{$item['id']}}" @if(Auth::user()->active_plan_id == $item['id']) Checked disabled @endif><label for="{{$item['id']}}"  f ><b>{{$item['label']}} @if(Auth::user()->active_plan_id == $item['id']) (Active) @endif</b></label>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <strike>{{$item['amount']}} {{$item['currency']}} </strike> &nbsp;&nbsp; {{$item['amount'] - ($item['amount'] * $company_discount)/100}} {{$item['currency']}}
                                                                        </div>

                                                                    </div>
                                                                    @endforeach
                                                                </ul>
                                                              
                                                                
                                                            </div>
                                                        </div>
                                                    </div><!--- END COL -->			  
                                                </div><!--- END ROW -->
                                            </div><!--- END CONTAINER -->
                                           
                                                <div class="row">
                                                    <div class="col-md-9 mx-auto p-4 payment-container">
                                                        @foreach($paymentMethods as $item)
                                                          <div class="payment-radio-container">
                                                          <input type="radio" id="payment-radio4{{$item['PaymentMethodId']}}" name="payment_method" class="redio_btn" value="{{$item['PaymentMethodId']}}">
                                                          <label for="payment-radio4{{$item['PaymentMethodId']}}" class="pplogo-container">
                                                            <img class="img-fluid" alt="PayUmoney"src="{{$item['ImageUrl'] ?? ''}}">
                                                          </label>
                                                        </div>
                                                        @endforeach
                                                          </div>
                                                </div>
                                            <div class="row"> 
                                                    <div class="col-12" style="
                                                    text-align: center;
                                                    margin-top: 38px;
                                                "> <button type="submit" style="background-color: #014e70;color: white;padding: 8px 46px 8px 46px;font-size: 16px;font-weight: 600;font-family: inherit;border-radius: 28px;border: none;">Buy Plan</button> </div>
                                              
                                            </div>
                                        </section>
                                      
                                    </form>
                                       
                                    </div>


                                </div>


                            </div>
                           

                        </div>


@endsection

@section('js')

<script src="{{ URL::asset('assets/plugins/datatable/jquery.dataTables.min.js') }}"></script>

<script src="{{ URL::asset('assets/plugins/datatable/dataTables.bootstrap4.min.js') }}"></script>

<script src="{{ URL::asset('assets/plugins/datatable/datatable.js') }}"></script>

<script src="{{ URL::asset('assets/plugins/datatable/dataTables.responsive.min.js') }}"></script>

<script type="text/javascript">

$(document).ready(function() {

  $('#pagination').on('change', function() {

    var $form = $(this).closest('form');

    //$form.submit();

    $form.find('input[type=submit]').click();

    console.log( $form);

  });

});

</script>
<style>
    .row {
    display: flex;
    flex-wrap: wrap;
    margin-right: -0.75rem;
    margin-left: -0.75rem;
    text-align: start;
}
    .pricing-content{position:relative;}
.pricing_design{
    position: relative;
    /* margin: 0px 15px; */
}
.pricing_design .single-pricing{
    /* background:#014e70; */
    padding: 60px 13px;
    border-radius:30px;
    box-shadow: 0 10px 40px -10px rgba(0,64,128,.2);
    /* position: relative; */
    z-index: 1;
}
.pricing_design .single-pricing:before{
    content: "";
    background-color: #fff;
    width: 100%;
    height: 100%;
    border-radius: 18px 18px 190px 18px;
    border: 1px solid #eee;
    position: absolute;
    bottom: 0;
    right: 0;
    z-index: -1;
}
.price-head{}
.price-head h2 {
	margin-bottom: 20px;
	font-size: 26px;
	font-weight: 600;
}
.price-head h1 {
	font-weight: 600;
	margin-top: 30px;
	margin-bottom: 5px;
}
.price-head span{}

.single-pricing ul{list-style:none;margin-top: 30px;}
.single-pricing ul li {
	line-height: 36px;
}
.single-pricing ul li i {
	background: #554c86;
	color: #fff;
	width: 20px;
	height: 20px;
	border-radius: 30px;
	font-size: 11px;
	text-align: center;
	line-height: 20px;
	margin-right: 6px;
}
.pricing-price{}
label {
    margin-left: 7px;
}
.price_btn {
	background: #554c86;
	padding: 10px 30px;
	color: #fff;
	display: inline-block;
	margin-top: 20px;
	border-radius: 2px;
	-webkit-transition: 0.3s;
	transition: 0.3s;
}
.price_btn:hover{background:#0aa1d6;}
a{
text-decoration:none;    
}

.section-title {
    margin-bottom: 60px;
}
.text-center {
    text-align: center!important;
    /* display: flex; */
    justify-content: center;
    
}

.section-title h2 {
    font-size: 45px;
    font-weight: 600;
    margin-top: 0;
    position: relative;
    text-transform: capitalize;
}
.main-container 
{
 
  display: flex;
  align-items: center;
  justify-content: center;
  flex-direction: column;
}

.main-container h2 
{
  margin: 0 0 80px 0;
  color: #555;
  font-size: 30px;
  font-weight: 300;
}

.radio-buttons 
{
  width: 100%;
  margin: 0 auto;
  text-align: center;
}

.custom-radio input 
{
  display: none;
}

.radio-btn 
{
  margin: 10px;
  width: 128px;
  height: 166px;
  border: 3px solid transparent;
  display: inline-block;
  border-radius: 10px;
  position: relative;
  text-align: center;
  box-shadow: 0 0 20px #c3c3c367;
  cursor: pointer;
}

.radio-btn > i {
  color: #ffffff;
  background-color: #FFDAE9;
  font-size: 20px;
  position: absolute;
  top: -15px;
  left: 50%;
  transform: translateX(-50%) scale(2);
  border-radius: 50px;
  padding: 3px;
  transition: 0.5s;
  pointer-events: none;
  opacity: 0;
}

.radio-btn .hobbies-icon 
{
  position: absolute;
  top: 52%;
    left: 54%;
  transform: translate(-50%, -50%);
}
.radio-btn .hobbies-icon img
{
  display:block;
  width:100%;
  margin-bottom:20px;
  
}
.radio-btn .hobbies-icon i 
{
  color: #FFDAE9;
  line-height: 80px;
  font-size: 60px;
}

.radio-btn .hobbies-icon h3 
{
  color: #555;
  font-size: 18px;
  font-weight: 300;
  text-transform: uppercase;
  letter-spacing:1px;
}

.custom-radio input:checked + .radio-btn 
{
  border: 2px solid #FFDAE9;
}

.custom-radio input:checked + .radio-btn > i 
{
  opacity: 1;
  transform: translateX(-50%) scale(1);
}


.payment-container {
  display: flex;
  flex-flow: row wrap;
  justify-content: center;
}
.payment-container > .payment-radio-container {

  padding: 0.5rem;
}
.redio_btn {
  display: none;
}
.redio_btn:not(:disabled) ~ .pplogo-container {
  cursor: pointer;
  
}
.redio_btn:disabled ~ .pplogo-container {
  color: #2251fc;
  border-color: #2251fc;
  box-shadow: none;
  cursor: not-allowed;
}


.redio_btn:not(:disabled) ~ .pplogo-container {
    cursor: pointer;
}
.pplogo-container {
    height: 76px;
    display: flex;
    justify-content: canter;
    align-items: center;
    width:90px;
    background: white;
    border: 2px solid #014e70;
    border-radius: 20px;
    padding: 1rem;
    //: ;
    margin-bottom: 1rem;
    box-shadow: 0px 3px 10px -2px rgba(34, 81, 252, 0.5);
    position: relative;
}
.redio_btn:checked + .pplogo-container {
  //background: #2251fc;
  color: white;
  box-shadow: 0px 0px 20px rgba(34, 81, 252, 0.75);
}
.redio_btn:checked + .pplogo-container::after {
    content: "\f058";
    font-family: "Font Awesome 5 Free";
    color: #014e70;
    border: 1px solid #014e70;
    font-size: 31px;
    font-weight: 100;
    position: absolute;
    top: -24px;
    left: 49%;
    transform: translateX(-50%);
    height: 39px;
    width: 39px;
    line-height: 39px;
    text-align: center;
    border-radius: 50%;
    background: white;
   box-shadow: 0px 2px 5px -2px rgba(0, 0, 0, 0.25);
}
p {
  font-weight: 900;
}
@media only screen and (max-width: 700px) {
  section {
    flex-direction: column;
  }
}

</style>
@endsection

 