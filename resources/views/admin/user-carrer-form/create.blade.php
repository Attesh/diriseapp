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
                                    <li class="breadcrumb-item"><a href="">Auth</a></li>

                                    

                                </ol>

                            </div>

                        

                        <!-- PAGE-HEADER END -->

@endsection



@section('content')

                        <!-- ROW-1 OPEN-->

                                <div class="card">

                                
                                    <form  method="post" action=" {{route('dashboard.vender-plan.store')}}" enctype="multipart/form-data">
                                    @csrf

                                    <div class="card-body">

                                            <div class="row">

                                                <input type="hidden" name="id" value="">
                                                <input type="hidden" name="id" value="{{ old('id', isset($user) ? $user->id : '') }}">


                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="form-label">Title</label>
                                                        <input type="text" class="form-control" name="title" placeholder="Title" required>
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label class="form-label">Business Type</label>
                                                            <select name="business_type" class="form-control select2 business_type" id="business_type" required>
                                                                <option value="advertisement" {{isset($vendor) && ($vendor->business_type == "advertisement") ? 'selected' : ''}}>Advertisement</option>
                                                                <option value="company" {{isset($vendor) && ($vendor->business_type == "company") ? 'selected' : ''}}>Company</option>
                                                                <option value="personal" {{isset($vendor) && ($vendor->business_type == "personal") ? 'selected' : ''}}>Personal</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="form-label">Amount</label>
                                                        <input type="number" class="form-control" name="amount" placeholder="Amout" step="any" required>
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label class="form-label">Currency</label>
                                                            <select name="currency" class="form-control select2 currency" id="currency" required>
                                                                <option value="kwd" {{isset($vendor) && ($vendor->currency == "kwd") ? 'selected' : ''}}>KWD</option>
                                                                <option value="dollar" {{isset($vendor) && ($vendor->currency == "dollar") ? 'selected' : ''}}>Dollar</option>
                                                                <option value="pound" {{isset($vendor) && ($vendor->currency == "pound") ? 'selected' : ''}}>Pound</option>
                                                                <option value="rs" {{isset($vendor) && ($vendor->currency == "rs") ? 'selected' : ''}}>Rupees</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label class="form-label">Plan Validity</label>
                                                            <select name="validity" class="form-control select2 validity" id="validity" required>
                                                                <option value="15" {{isset($vendor) && ($vendor->validity == "15") ? 'selected' : ''}}>Trial</option>
                                                                <option value="30" {{isset($vendor) && ($vendor->validity == "30") ? 'selected' : ''}}>1 Month</option>
                                                                <option value="90" {{isset($vendor) && ($vendor->validity == "90") ? 'selected' : ''}}>3 Month</option>
                                                                <option value="180" {{isset($vendor) && ($vendor->validity == "180") ? 'selected' : ''}}>6 Month</option>
                                                                <option value="365" {{isset($vendor) && ($vendor->validity == "365") ? 'selected' : ''}}>1 Year</option>
                                                                <option value="730" {{isset($vendor) && ($vendor->validity == "730") ? 'selected' : ''}}>2 Years</option>
                                                                <option value="1095" {{isset($vendor) && ($vendor->validity == "1095") ? 'selected' : ''}}>3 Years</option>
                                                                <option value="1460" {{isset($vendor) && ($vendor->validity == "1460") ? 'selected' : ''}}>4 Years</option>
                                                                <option value="1825" {{isset($vendor) && ($vendor->validity == "1825") ? 'selected' : ''}}>5 Years</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                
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

    });

</script>

@endsection

