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
                {{-- <li class="breadcrumb-item"><a href="{{ route('dashboard.product.index') }}">Role</a></li>
                @if(isset($role->id))
                    <li class="breadcrumb-item active" aria-current="page">Edit</li>
                @else
                    <li class="breadcrumb-item active" aria-current="page">Add</li>
                @endif --}}
                <li class="breadcrumb-item"><a href="">Address</a></li>
            </ol>
        </div>
    <!-- PAGE-HEADER END -->

@endsection

@section('content')

    <!-- ROW-1 OPEN-->
    <div class="card">
        <form  method="post" action=" {{route('dashboard.address.store')}}" enctype="multipart/form-data" class="basic-form">
            @csrf
            <div class="card-body">
                <div class="row">
                    <input type="hidden" name="id" value="">
                    <input type="hidden" name="id" value="{{ old('id', isset($user) ? $user->id : '') }}">


                    <!-- <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">First Name</label>
                            <input type="text" class="form-control @error('first_name')
                              is-invalid
                             @enderror" name="first_name" placeholder="First Name" value="{{ old('first_name', isset($user) ? $user->first_name : '') }}" required>
                        </div>
                        <span class="text-danger">
                        @error('first_name')
                            {{ $message }}
                        @enderror
                        </span>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Last Name</label>
                            <input type="text" class="form-control @error('last_name')
                              is-invalid
                             @enderror" name="last_name" placeholder="Last Name" value="{{ old('last_name', isset($user) ? $user->last_name : '') }}" required>
                        </div>
                        <span class="text-danger">
                        @error('last_name')
                            {{ $message }}
                        @enderror
                        </span>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control @error('email')
                              is-invalid
                             @enderror" name="email" placeholder="Email" value="{{ old('email', isset($user) ? $user->email : '') }}" required>
                        </div>
                        <span class="text-danger">
                        @error('email')
                            {{ $message }}
                        @enderror
                        </span>
                    </div> -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Town</label>
                            <input type="text" class="form-control @error('town')
                              is-invalid
                             @enderror" name="town" placeholder="Town" value="{{ old('town', isset($user) ? $user->town : '') }}" required>
                        </div>
                        <span class="text-danger">
                        @error('town')
                            {{ $message }}
                        @enderror
                        </span>
                    </div> 
                    <!-- <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Phone</label>
                            <input type="number" id="phone" class="form-control @error('phone')
                              is-invalid
                             @enderror" name="phone" placeholder="Phone" value="{{ old('phone', isset($user) ? $user->phone : '') }}" required>
                        </div>
                        <span class="text-danger" id="phoneError">
                        @error('phone')
                            {{ $message }}
                        @enderror
                        </span>
                    </div> -->
                    <!-- <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Address</label>
                            <input type="text" class="form-control @error('address')
                              is-invalid
                             @enderror" name="address" placeholder="Address" value="{{ old('address', isset($user) ? $user->address : '') }}" required>
                        </div>
                        <span class="text-danger">
                        @error('address')
                            {{ $message }}
                        @enderror
                        </span>
                    </div> -->
                      {{-- <input type="hidden" name="country_name" id="country_name">
                      <input type="hidden" name="state_name" id="state_name">
                      <input type="hidden" name="city_name" id="city_name"> --}}

                    <div class="col-md-6">
                        <div class="form-group">
                             <label class="form-label">Country</label>
                               <select id="country-dropdown" class="form-control @error('country_id')
                                   is-invalid
                                  @enderror" 
                                  name="country_id" >
                                    <option value="">Select Country</option>
                                    @foreach($countries as $id => $country)
                                        <option value="{{ $id }}"   {{ isset($user) ? ($user->country == $country ? 'selected' : '') : (old('country') == $country ? 'selected' : '') }}>
                            {{ $country }}</option>
                                    @endforeach
                               </select>
                        </div>
                        <span class="text-danger">
                        @error('country_id')
                            {{ $message }}
                        @enderror
                        </span>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                               <label class="form-label">State</label>
                               <select class="form-control @error('state_id')
                                   is-invalid
                                  @enderror" name="state_id" id="state-dropdown" >
                                    <option value="">Select State</option>
                                  @if ($user ?? '' )
                                    @foreach($states as $id => $state)
                                        <option value="{{ $id }}"   {{ isset($user) ? ($user->state == $state ? 'selected' : '') : (old('state') == $state ? 'selected' : '') }}>
                                          {{ $state }}</option>
                                    @endforeach
                                  @endif
                                </select>
                        </div>
                        <span class="text-danger">
                        @error('state_id')
                            {{ $message }}
                        @enderror
                        </span>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">City</label>
                                   <select class="form-control @error('city_id')
                                   is-invalid
                                  @enderror" name="city_id" id="city-dropdown"  >
                                       <option value="">Select City</option>
                                        @if ($user ?? '' )
                                    @foreach($cities as $id => $city)
                                        <option value="{{ $id }}"   {{ isset($user) ? ($user->city == $city ? 'selected' : '') : (old('state') == $city ? 'selected' : '') }}>
                                          {{ $city }}</option>
                                    @endforeach
                                  @endif
                                    </select>

                        </div>
                        <span class="text-danger">
                        @error('city_id')
                            {{ $message }}
                        @enderror
                        </span>
                    </div>
                      <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Zip code</label>
                            <input type="number" min="1" class="form-control @error('zip_code')
                              is-invalid
                             @enderror" name="zip_code" placeholder="Zip code" value="{{ old('address', isset($user) ? $user->zip_code : '') }}">
                        </div>
                        <span class="text-danger">
                        @error('zip_code')
                            {{ $message }}
                        @enderror
                        </span>
                    </div>
                      <!-- <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Town</label>
                            <input type="text" class="form-control @error('town')
                              is-invalid
                             @enderror" name="town" placeholder="Town" value="{{ old('town', isset($user) ? $user->town : '') }}" >
                        </div>
                        <span class="text-danger">
                        @error('town')
                            {{ $message }}
                        @enderror
                        </span>
                    </div> -->
                      <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Instruction</label>
                            <input type="text" class="form-control @error('instructione')
                              is-invalid
                             @enderror" name="instruction" placeholder="Instruction" value="{{ old('instruction', isset($user) ? $user->instruction : '') }}" >
                        </div>
                        <span class="text-danger">
                        @error('instruction')
                            {{ $message }}
                        @enderror
                        </span>
                    </div>
                   
                </div>
                @if(isset($user->id))
                    <button class="btn buttons mt-3 " type="submit">Update</button>
                @else
                    <button class="btn buttons mt-3 " type="submit">Save</button>
                @endif 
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

<script>
    const phoneInput = document.getElementById("phone");
    const afterSalesPriceInput = document.getElementById("afterSalesPrice");
    const errorMessage = document.getElementById("phoneError");
 
    phoneInput.addEventListener("input", function() {
        const max = 14;
        const min = 6;
        var value = phoneInput.value.replace(/[^0-9]/g, '');
        phoneInput.value = value;
        const phoneValue = phoneInput.value();
        if (phoneValue > max) {
            // Display error message and disable form submission
            errorMessage.textContent = "The phone may not be greater than 14 characters.";
            phoneInput.value = ""; // Clear the input field
            phoneInput.focus(); // Put focus on the input field
        } 
        else if(phoneValue < min){
            errorMessage.textContent = "The phone may not be less than 6 characters.";
            phoneInput.value = ""; // Clear the input field
            phoneInput.focus(); // Put focus on the input field
        }
        else {
            // Clear error message
            errorMessage.textContent = "";
        }
    });
</script>



<script>
$(document).ready(function() {
    $('.basic-form').validate();
    var selectedCountryId = $('select[name="country_id"]').val();
    var selectedStateId = $('select[name="state_id"]').val();
    var selectedCityId = $('select[name="city"]').val();

    
    $('select[name="country_id"]').on('change', function() {
        var countryId = $(this).val();
        getStates(countryId);
    });

   
    $('select[name="state_id"]').on('change', function() {
        var stateId = $(this).val();
        getCities(stateId);
    });

   
    getStates(selectedCountryId);

 
    getCities(selectedStateId);

    
    function getStates(selectedCountryId) {
        $.ajax({
            url: '/get-states/' + selectedCountryId,
            type: "GET",
            dataType: "json",
            success: function(data) {
                $('select[name="state_id"]').empty();
                $('select[name="state_id"]').append('<option value="">Select State</option>');
                $.each(data, function(key, value) {
                    var selectedAttr = key == selectedStateId ? 'selected' : '';
                    $('select[name="state_id"]').append('<option value="' + key + '" ' + selectedAttr + '>' + value + '</option>');
                });
            }
        });
    }

   
    function getCities(selectedStateId) {
        $.ajax({
            url: '/get-cities/' + selectedStateId,
            type: "GET",
            dataType: "json",
            success: function(data) {
                $('select[name="city_id"]').empty();
                $('select[name="city_id"]').append('<option value="">Select City</option>');
                $.each(data, function(key, value) {
                    var selectedAttr = key == selectedCityId ? 'selected' : '';
                    $('select[name="city_id"]').append('<option value="' + key + '" ' + selectedAttr + '>' + value + '</option>');
                });
            }
        });
    }
});



</script>



@endsection

