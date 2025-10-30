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
                                    {{-- <li class="breadcrumb-item"><a href="">Auth</a></li> --}}

                                    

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
                                                        <label class="form-label">First Name</label>
                                                        <input type="text" class="form-control" name="first_name" placeholder="First Name" value={{$user->first_name}} readonly>
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="form-label">Last Name</label>
                                                        <input type="text" class="form-control" name="last_name" placeholder="Last Name" value={{$user->last_name}} readonly>
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="form-label">Email</label>
                                                        <input type="email" class="form-control" name="email" placeholder="Email" value={{$user->email}} readonly>
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="form-label">Phone Number</label>
                                                        <input type="number" class="form-control" name="amount" placeholder="Amout" value={{$user->phone}} readonly>
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Resume</label>
                                                        <input type="file" class="form-control" name="resume" readonly>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            @if(isset($user->resume))
                                                            {{-- <img class="vendor_image" src="{{url('resume'.$user->resume)}}"
                                                            style="height:100px;width:100px;" alt="image"> --}}
                                                            @else
                                                            @endif
                                                        </div>
                                                    </div>
                                                    @if(isset($user->resume) &&
                                                    !empty($user->resume))
                                                    <div class="col-md-6 form-group pt-4">
                                                        <a href="{{url('resume/'.$user->resume)}}"
                                                            download>{{$user->resume}}</a>
                                                    </div>
                                                    @endif
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="form-label">Message</label>
                                                        <input type="text" class="form-control" name="message" placeholder="Message" value={{$user->message}} readonly>
                                                    </div>
                                                </div>
                                                
                                                
                                            </div>
                                            
                                            @if(isset($user->id))
                                                {{-- <button class="btn btn-success-light mt-3 " type="submit">Update</button> --}}
                                                <a style="margin-top:20px;" class="btn btn-success" href="{{ url()->previous() }}">
                                                    Back
                                                </a>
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

