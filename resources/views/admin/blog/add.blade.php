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

                                    <h1 class="page-title"></h1>

                                <ol class="breadcrumb">

                                    <li class="breadcrumb-item"><a href="">Blogs</a></li>

                                    

                                </ol>

                            </div>

                        

                        <!-- PAGE-HEADER END -->

@endsection



@section('content')

                        <!-- ROW-1 OPEN-->

                            <div class="card">

                                
                                <form  method="post" action=" {{route('dashboard.blogs.store')}}" enctype="multipart/form-data">
                                    @csrf

                                    <div class="card-body">

                                            <div class="row">

                                                <input type="hidden" name="id" value="">
                                                <input type="hidden" name="id" value="{{ old('id', isset($blogs) ? $blogs->id : '') }}">


                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="form-label">Title</label>
                                                        <input type="text" class="form-control" name="title" placeholder="Title" value="{{ old('title', isset($blogs) ? $blogs->title : '') }}" required>
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">

                                                        <label class="form-label">Blog Type</label>
                                                        <div class="col-md-6">
                                                                <select name="type" class="form-control select2 type" id="type">
                                                                    <option value="" > Select Blog Type </option>
                                                                    <option value="how to" {{isset($blogs) && ($blogs->type == "how to") ? 'selected' : ''}}>How to</option>
                                                                    <option value="article" {{isset($blogs) && ($blogs->type == "article") ? 'selected' : ''}}>Article</option>
                                                                </select>   
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                {{-- <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="form-label">Content</label>
                                                        <input type="text" class="form-control" name="content" placeholder="Content" value="{{ old('content', isset($blogs) ? $blogs->content : '') }}" required>
                                                    </div>
                                                </div> --}}
                                                <div class="col-md-12">

                                                    <div class="form-group mb-0">
                                            
                                                        <label class="form-label">Content</label>
                                            
                                                        <div id="summernote" required><?php echo isset($blogs) ? $blogs->content : '' ?></div>
                                            
                                                    </div>
                                            
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                       <label class="form-label">Image</label>
                                                       <input type="file" class="form-control" name="blog_image" placeholder="Image" value="{{isset($blogs) ? $blogs->blog_image : ''}}" >
                                                    </div>
                                                </div>
                                                @if(isset($blogs) && !empty($blogs->blog_image))
                                                <div class="col-md-3">
                                                    <div class="mt-3"> 
                                                        <span class="pip" data-title="">
                                                            <img src="{{url('blog-image',$blogs->blog_image)}}" alt="" width="150" height="100">
                                                        </span>
                                                    </div>
                                                </div>
                                                @endif

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="form-label">Video</label>
                                                        <input type="file" class="form-control" name="blog_video" placeholder="Video" value="{{ isset($blogs) ? $blogs->blog_video : '' }}" accept="video/*">
                                                    </div>
                                                </div>
                                                
                                                @if(isset($blogs) && $blogs->blog_video)
                                                <div class="col-md-3">
                                                    <div class="mt-3"> 
                                                        <span class="pip" data-title="">
                                                            <video controls width="150" height="100">
                                                                <source src="{{ url('blog-image', $blogs->video) }}" type="video/mp4">
                                                                Your browser does not support the video tag.
                                                            </video>
                                                        </span>
                                                    </div>
                                                </div>
                                                @endif

                                                
                                                @if(isset($blogs->id))
                                                <button class="btn btn-success-light mt-3 " type="submit">Update</button>
                                                @else
                                                <button class="btn btn-success-light mt-3 " type="submit">Save</button>
                                                @endif
                                            </div>
                                            
                                            
                                            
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

