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

                                {{-- <form  method="post" action="{{route('dashboard.roles.store')}}" enctype="multipart/form-data"> --}}
                                    <form  method="post" action=" {{route('dashboard.author.store')}}" enctype="multipart/form-data">
                                    @csrf

                                    <div class="card-body">

                                            <div class="row">

                                                <input type="hidden" name="id" value="">
                                                <input type="hidden" name="id" value="{{ old('id', isset($user) ? $user->id : '') }}">

                                                <div class="col-md-12">

                                                    <div class="form-group">

                                                        <label class="form-label">Name</label>
                                                          
                                                        {{-- <input type="text" class="form-control" name="name" placeholder="Name" value="{{ old('name', isset($user) ? $user->name : '') }}" required> --}}

                                                        <input type="text" class="form-control" name="name" placeholder="Name" value="{{ old('name', isset($user) ? $user->name : '') }}" required>

                                                    </div>

                                                
                                                </div>
                                                
                                                

                                                 <div class="col-md-12">

                                                    <div class="form-group">

                                                        <label class="form-label">Email</label>

                                                        <input type="Email" class="form-control" name="email" placeholder="Email " value="{{ old('email', isset($user) ? $user->email : '') }}" required>

                                                        </select>

                                                    </div>

                                                   

                                                </div>

                                                <div class="col-md-12">

                                                    <div class="form-group">

                                                        <label class="form-label">Phone Number</label>

                                                        <input type="Phone" class="form-control" name="phone" placeholder="Phone Number" value="{{ old('phone', isset($user) ? $user->phone : '') }}" required>

                                                        {{-- </select> --}}

                                                    </div>

                                                   

                                                </div>

                                                 <div class="col-md-12">



                                                    <div class="form-group">



                                                        <label class="form-label">Select Role</label>



                                                        <select name="role" id="role" class="form-control select2">



                                                            @foreach($roles as $id => $role)



                                                                <option value="{{ $id }}" {{ (in_array($id, old('roles', [])) || isset($user) && $user->roles->contains($id)) ? 'selected' : '' }}>{{ $role }}</option>



                                                            @endforeach



                                                        </select>



                                                    </div>



                                                   



                                                </div>
                                                <div class="col-md-12">



                                                    <div class="form-group">
    
    
    
                                                        <label class="form-label">Select Category</label>
    
                                                        <select class="form-control select2" name="category[]" id="category" required  multiple>
    
                                                            @foreach($cat as $category)
                                                            @if($category->level<1)
                                                            <option value ="{{$category->id}}" level="{{ $category->level }}" {{isset($category) && ($category->parent_id == $category->id) ?  'selected' : '' }}>{{$category->title}}</option>
                                                            @endif
                                                            @endforeach
{{-- 
                                                            @foreach($cat as $id => $cat)

                                                                <option value="{{ $id }}" {{ in_array($id,$user->category->pluck('id')->toArray()) ? 'selected' : '' }}>{{ $cat->title }}</option>

                                                            @endforeach --}}
    
                                                        </select>
    
    
    
                                                    </div>
    
    
    
                                                </div>
                                                
                                                <div class="col-md-12">

                                                    <div class="form-group mb-0">
                                            
                                                        <label class="form-label">Description</label>
                                            
                                                        <textarea id="summernote" name="description" value="{{ old('description', isset($user) ? $user->description : '') }}"></textarea>
                                            
                                                    </div>
                                            
                                                </div>

                                                <div class="col-md-12">
                                                    <label class="form-label mt-0">Banner Image</label>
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
                                                        {{-- @if(isset($product->profile_image))
                                                        <input type="file" class="dropify" data-height="300" data-default-file="{{asset('products/feature/'.$product->profile_image)}}" name="profile_image" value="">
                                                        @else
                                                        <input type="file" class="dropify" data-height="300" name="profile_image" value="">
                                                        @endif --}}
                                                        
                                                        <input type="file" class="dropify" data-height="300" data-default-file="" name="profile_image" value="">
                                                        
                                                        {{-- <input type="file" class="dropify" data-height="300" name="profile_image" value=""> --}}
                                                       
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
                                                


                                                <div class="col-md-12">
                                                    <label class="form-label mt-0">Image</label>
                                                    <div class="dropify-wrapper" style="height: 302px;border: 1px solid #cdcdcd;">
                                                       <div class="dropify-message" >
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
                                                       {{-- @if(isset($category->category_image))
                                                       <input type="file" class="dropify" data-height="300" data-default-file="{{asset('category/'.$category->category_image)}}" name="category_image" value="">
                                                       @else
                                                       <input type="file" class="dropify" data-height="300" name="category_image" value="">
                                                       @endif --}}
                                                       <input type="file" class="dropify" data-height="300" data-default-file="" name="banner_profile" value="">
                                                       {{-- <input type="file" class="dropify" data-height="300" name="category_image" value=""> --}}
                                                       <button type="button" class="dropify-clear">Remove</button>
                                                       <div class="dropify-preview">
                                                          <span class="dropify-render">
                                                          </span>
                                                          <div class="dropify-infos"
                                                             >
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
                                            </div>


                                            @if(isset($user->id))
                                                <button class="btn btn-success-light mt-3 " type="submit">Update</button>
                                            @else
                                                <button class="btn btn-success-light mt-3 " type="submit">Save</button>
                                            @endif 
                                            {{-- <button class="btn btn-success-light mt-3 " type="submit">Save</button> --}}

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

