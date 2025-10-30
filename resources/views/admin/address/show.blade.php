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
<link href="{{ URL::asset('assets/css/custom.css') }}" rel="stylesheet" />

@endsection

@section('page-header')

    <!-- PAGE-HEADER -->
        <div>
            {{-- <h1 class="page-title">{{$title}}</h1> --}}
            <h1 class="page-title"></h1>
            <ol class="breadcrumb">
               <li class="breadcrumb-item"><a href="{{ route('dashboard.address.index') }}">Address</a></li>
            </ol>
        </div>
    <!-- PAGE-HEADER END -->

@endsection

@section('content')

    <!-- ROW-1 OPEN-->
    <div class="card">
        <form  class="basic-form">
          
            <div class="card-body">
                <div class="row">
                    <input type="hidden" name="id" value="">
                    <input type="hidden" name="id" value="{{ old('id', isset($user) ? $user->id : '') }}">


                    <!-- <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">First Name</label>
                            <input type="text" class="form-control" name="first_name" placeholder="First Name" value="{{ $data->first_name }}" readonly required>
                        </div>
                        
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Last Name</label>
                            <input type="text" class="form-control" name="last_name" placeholder="Last Name" value="{{ $data->last_name }}" readonly required>
                        </div>
                        
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" placeholder="Email" value="{{ $data->email }}" readonly required>
                        </div>
                        
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Phone</label>
                            <input type="tel" class="form-control" name="phone" placeholder="Phone" value="{{  $data->phone }}" readonly required>
                        </div>
                       
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Address</label>
                            <input type="text" class="form-control" name="address" placeholder="Address" value="{{ $data->address}}" readonly required>
                        </div>
                        
                    </div> -->
                     

                    <div class="col-md-6">
                        <div class="form-group">
                             <label class="form-label">Country</label>
                               <select id="country-dropdown" class="form-control" 
                                  name="country"  disabled>
                                   <option value="{{ $data->country }}">
                            {{  $data->country }}</option>
                                  
                               </select>
                        </div>
                        
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                               <label class="form-label">State</label>
                               <select class="form-control" name="state" id="state-dropdown" disabled>
                                <option value="{{ $data->state }}">
                                          {{ $data->state }}</option>
                                  
                                </select>
                        </div>
                       
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">City</label>
                                   <select class="form-control" name="city" disabled id="city-dropdown">
                                       <option value="{{ $data->city }}">
                                          {{ $data->city }}</option>
                                   </select>

                        </div>
                        
                    </div>
                      <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Zip code</label>
                            <input type="number" min="1" class="form-control" name="zip_code" placeholder="Zip code" value="{{ $data->zip_code }}" disabled>
                        </div>
                       
                    </div>
                      <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Town</label>
                            <input type="text" class="form-control" name="town" placeholder="Town" value="{{ $data->town }}"disabled>
                        </div>
                    </div>
                      <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Instruction</label>
                            <input type="text" class="form-control" name="instruction" placeholder="Instruction" value="{{ $data->instruction }}" disabled>
                        </div>
                      
                    </div>
                   
                </div>
             
            </div>
        </form>
    </div>                  

@endsection

@section('js')

<script src="{{ URL::asset('assets/plugins/bootstrap-daterangepicker/moment.min.js') }}"></script>

<script src="{{ URL::asset('assets/plugins/bootstrap-daterangepicker/daterangepicker.js') }}"></script>


<script src="{{ URL::asset('assets/plugins/fileuploads/js/fileupload.js') }}"></script>

<script src="{{ URL::asset('assets/plugins/fileuploads/js/file-upload.js') }}"></script>

<script src="{{ URL::asset('assets/plugins/input-mask/jquery.maskedinput.js') }}"></script>

<script src="{{ URL::asset('assets/plugins/multipleselect/multiple-select.js') }}"></script>

<script src="{{ URL::asset('assets/plugins/multipleselect/multi-select.js') }}"></script>

<script src="{{ URL::asset('assets/plugins/select2/select2.full.min.js') }}"></script>


<script src="{{ URL::asset('assets/js/form-elements.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/summernote/summernote-bs4.js') }}"></script>
<script src="{{ URL::asset('assets/js/summernote.js') }}"></script>

<script src="{{ URL::asset('assets/js/jquery.validate.min.js') }}"></script>

{{-- <script>

    $(document).ready(function() {

          $('#dataTable').DataTable();

    });

</script> --}}






@endsection

