@extends('layouts.vertical-menu.master')
@section('css')
<link href="{{ URL::asset('assets/plugins/ion.rangeSlider/css/ion.rangeSlider.css')}}" rel="stylesheet">
<link href="{{ URL::asset('assets/plugins/ion.rangeSlider/css/ion.rangeSlider.skinSimple.css')}}" rel="stylesheet">
<link href="{{ URL::asset('assets/plugins/bootstrap-daterangepicker/daterangepicker.css')}}" rel="stylesheet" />
<link href="{{ URL::asset('assets/plugins/date-picker/spectrum.css')}}" rel="stylesheet" />
<link href="{{ URL::asset('assets/plugins/fileuploads/css/fileupload.css')}}" rel="stylesheet" />
<link href="{{ URL::asset('assets/plugins/multipleselect/multiple-select.css')}}" rel="stylesheet" />
<link href="{{ URL::asset('assets/plugins/select2/select2.min.css')}}" rel="stylesheet" />
<link href="{{ URL::asset('assets/plugins/time-picker/jquery.timepicker.css')}}" rel="stylesheet" />

<link rel="stylesheet"href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.3.0/font/bootstrap-icons.css" />
    
<link href="{{ URL::asset('assets/plugins/datatable/dataTables.bootstrap4.min.css')}}" rel="stylesheet">

<style>
    .p-viewer
    {
        right: 8px;
        float: right;
        margin-top: -31px;
        position: relative;
        z-index: 1;
        cursor:pointer;
    }
    .btn-color{
      background-color:#014E70;
    }
</style>

@endsection
@section('page-header')
<!-- PAGE-HEADER -->
<div>
   <h1 class="page-title">{{$title}}</h1>
   <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard.product.index') }}">user</a></li>
      @if(isset($user->id))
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

               <form   method="post" action="{{route('dashboard.users.store')}}" id="form" enctype="multipart/form-data" onsubmit ="return validationpassword()">
                  @csrf
                  <div class="card-body">

                        <input type="hidden" name="id" value="{{ old('id', isset($user) ? $user->id : '') }}">

                           <div class="row">
                              <div class="col-md-6">
                                 <div class="form-group">
                                    <label class="form-label">Name</label>
                                    <input type="text"  class="form-control" name="name" id="name" placeholder="First Name" value="{{ old('name', isset($user) ? $user->name : '') }}"  title="Please Enter A String Value"  required>
                                 </div>
                              </div>

                              <div class="col-md-6">
                                 <div class="form-group">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="Email" value="{{ old('email', isset($user) ? $user->email : '') }}" required>
                                    @error('email')
                                    <span class="invalid-feedback form-invalid fw-bold" role="alert">
                                       {{ $message }}
                                    </span>
                                    @enderror
                                    </select>
                                 </div>
                              </div>
                           </div>

                        {{--  <div class="col-md-6">
                                    <div class="form-group">
                                       <label class="form-label">Last Name</label>
                                       <input type="text" class="form-control" name="last_name" placeholder="Last Name" value="{{ old('last_name', isset($user) ? $user->last_name : '') }}" required>
                                    </div>
                              </div> --}}

                              
                                 <!-- <div class="col-md-6">
                                    <div class="form-group">
                                       <label class="form-label">Password</label>
                                       <input type="password" class="form-control" id = "password" name="password" placeholder="Password" value="{{ old('password', isset($user) ? $user->password : '') }}" required>
                                       <span class="p-viewer"><i class="bi bi-eye-slash" id="togglePassword"></i></span>
                                       <span id = "message" style="color:red"></span>
                           
                                    </div>
                                 </div> -->
                              <div class="row">
                                 <div class="col-md-6">
                                    <div class="form-group">
                                       <label class="form-label">Select Role</label>
                                       <select name="role[]" id="role" class="form-control select2" >
                                          @foreach($roles as $id => $role)
                                                <option value="{{ $id }}" {{ (in_array($id, old('role', [])) || isset($user) && $user->roles->contains($id)) ? 'selected' : '' }}>{{ $role }}</option>
                                          @endforeach
                                       </select>
                                    </div>
                                 </div>
                                 <div class="col-md-6">
                                    <div class="form-group">
                                       <label class="form-label">Country Code</label>
                                       <input type="country_code" class="form-control"  name="country_code" placeholder="country code" value="{{ old('country_code', isset($user) ? $user->country_code : '') }}" required>
                                    </div>
                                 </div>
                              </div>

                              <div class="row">
                                 <div class="col-md-6">
                                    <div class="form-group">
                                       <label class="form-label">Phone number</label>
                                       <input type="phone" class="form-control"  name="phone" placeholder="phone number" value="{{ old('phone', isset($user) ? $user->phone : '') }}" required>
                                    </div>
                                 </div>
                                 <div class="col-md-6">
                                    <div class="form-group">
                                       <label class="form-label">Store Name</label>
                                       <input type="store_name" class="form-control"  name="store_name" placeholder="country code" value="{{ old('store_name', isset($user) ? $user->store_name : '') }}" required>
                                    </div>
                                 </div>
                              </div>
                     @if(isset($user->id))
                              <button class="btn text-white mt-3 btn-color" type="submit">Update</button>
                           @else
                              <button class="btn text-white mt-3 btn-color" type="submit">Save</button>
                           @endif
                  </div>
               </form>
            </div>                  

<!-- ROW-1 OPEN-->
{{-- <div class="card">
   <form  method="post" action="{{route('dashboard.users.store')}}" enctype="multipart/form-data">
      @csrf
      <div class="card-body">
         <input type="hidden" name="id" value="{{ old('id', isset($user) ? $user->id : '') }}">
         <div class="row">
            <div class="col-md-6">
               <div class="form-group">
                  <label class="form-label">First Name</label>
                  <input type="text" class="form-control" name="first_name" placeholder="First Name" value="{{ old('first_name', isset($user) ? $user->first_name : '') }}" required>
               </div>
            </div>
            <div class="col-md-6">
               <div class="form-group">
                  <label class="form-label">Last Name</label>
                  <input type="text" class="form-control" name="last_name" placeholder="Last Name" value="{{ old('last_name', isset($user) ? $user->last_name : '') }}" required>
               </div>
            </div>
            <div class="col-md-6">
               <div class="form-group">
                  <label class="form-label">Email</label>
                  <input type="email" class="form-control" name="email" placeholder="Last Name" value="{{ old('email', isset($user) ? $user->email : '') }}" required>
               </div>
            </div>
            <div class="col-md-6">
               <div class="form-group">
                  <label class="form-label">Password</label>
                  <input type="password" class="form-control" name="password" placeholder="Password" value="" >
               </div>
            </div>
            <div class="col-md-12">
               <div class="form-group">
                  <label class="form-label">Bio</label>
                  <textarea type="text" class="form-control" name="bio" placeholder="bio" value="" >{{isset($user) ? $user->bio : ''}}</textarea>
               </div>
            </div>
            <div class="col-md-6">
               <div class="form-group">
                  <label class="form-label">Profile image</label>
                  <input type="file" class="form-control" name="profile_image" placeholder="bio" value="{{isset($user) ? $user->profile_image : ''}}" >
               </div>
            </div>
            @if(isset($user) && !empty($user->profile_image))
            <div class="col-md-6">
            <div class="mt-3"> <span class="pip" data-title="">
                                      <img src="{{url('user-profile',$user->profile_image)}}" alt="" width="150" height="100">
                                  </span>
               </div>
            </div>
            @endif
            <div class="col-md-6">
               <div class="form-group">
                  <label class="form-label">Business banner</label>
                  <input type="file" class="form-control" name="business_banner" placeholder="bio" value="{{isset($user) ? $user->business_banner : ''}}" >
               </div>
            </div>
            @if(isset($user) && !empty($user->business_banner))
            <div class="col-md-6">
            <div class="mt-3"> <span class="pip" data-title="">
                <img src="{{url('user-profile',$user->business_banner)}}" alt="" width="150" height="100">
                   </span>
                 </div>
            </div>
            @endif
            <div class="col-md-6 mt-2">
               <div class="form-group">
                  <label class="form-label">Select Role</label>
                  <select name="role" id="role" class="form-control select2">
                  @foreach($roles as $id => $role)
                  <option value="{{ $id }}" {{ (in_array($id, old('roles', [])) || isset($user) && $user->roles->contains($id)) ? 'selected' : '' }}>{{ $role }}</option>
                  @endforeach
                  </select>
               </div>
            </div>
            <div class="col-md-6 mt-2">
               <div class="form-group">
                  <label class="form-label">Select Category</label>
                  <select name="category_id" id="" class="form-control">
                  <option>Select category</option>
                  @foreach($category as $id => $val)
                  <option value="{{ $val->id }}" {{ isset($user) && $user->category_id == $val->id ? 'selected' : '' }}>{{ $val->title }}</option>
                  @endforeach
                  </select>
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
</div> --}}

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
<script>
   $(document).ready(function() {
   
   
   
         $('#dataTable').DataTable();
   
   
   
   });
   
   
   
   
</script>

<script>
  document.getElementById('form').addEventListener('submit', function(event) {
    event.preventDefault(); // Prevent form submission

    var fullName = document.getElementById('name').value.trim();
    var firstName = '';
    var lastName = '';

    // Split the full name into first name and last name
    var nameParts = fullName.split(' ');
    if (nameParts.length > 0) {
      firstName = nameParts[0];
      middleName = nameParts[1];
      lastName = nameParts[2];
      // lastName = nameParts.slice(1).join(' '); // Join remaining parts as the last name
    }

    // Use the first name and last name as needed
    console.log('First Name:', firstName);
    console.log('middle Name:', middleName);
    console.log('last Name:', lastName);

    // Additional validation or form submission logic can be added here

    // Finally, submit the form
    this.submit();
  });
</script>

    

@endsection






{{-- 
@endsection --}}


