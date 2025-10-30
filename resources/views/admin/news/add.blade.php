@extends('layouts.vertical-menu.master')
@section('css')
<style>
 	.note-placeholder {
    	display: none !important;
	}
</style>

<link href="{{ URL::asset('assets/plugins/summernote/summernote-bs4.css')}}" rel="stylesheet">
<link href="{{ URL::asset('assets/plugins/wysiwyag/richtext.css')}}" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;1,100;1,200;1,300;1,400;1,500;1,600&display=swap" rel="stylesheet">
@endsection
@section('page-header')

<!-- PAGE-HEADER -->
<div>
	<h1 class="page-title">{{$title}}</h1>
	<ol class="breadcrumb">
		<li class="breadcrumb-item"><a href="{{ route('dashboard.news.index') }}">News & Blogs</a></li>
		 @if(isset($news->id))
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
	<div class="card-body">
		<form method="POST" action="{{ route('dashboard.news.store') }}" enctype="multipart/form-data">
			@csrf
			<div class="row">
				<input type="hidden" name="id" value="{{isset($news) ? $news->id : ''}}">
				<div class="col-md-6">
					<div class="form-group">
						<label class="form-label">Title</label>
						<input type="text" class="form-control" name="title" placeholder="Title" value="{{isset($news) ? $news->title : ''}}">
					</div>
				</div>

				<div class="col-md-6">
					<div class="form-group">
					   <label>Select File:</label>
					   <input type="file" name="file" class="form-control"/>
					</div>

					<div class="col-md-4">
						<div class="form-group">
							@if(isset($news->file))
							<img class="vendor_image" src="{{url('news/image/'.$news->file)}}"
							style="height:100px;width:100px;" alt="image">
							@else
							@endif
						</div>
					</div>
					{{-- @if(isset($news->file) && !empty($news->file))
					<div class="col-md-6 form-group pt-4">
						<a href="{{url('news/image/'.$news->file)}}"
							download>{{$news->file}}</a>
					</div>
					@endif --}}
				</div>

				<div class="col-md-6">
					<div class="form-group">
					   <label>File Type</label>
						<select name="file_type" class="form-control select2 file_type" id="file_type">
							<option value="" > Select File Type </option>
							<option value="image" {{isset($news) && ($news->file_type == "image") ? 'selected' : ''}}>Image</option>
							<option value="video" {{isset($news) && ($news->file_type == "video") ? 'selected' : ''}}>Video</option>
						</select>   
					</div>
				</div>
				
				<div class="col-md-12">
					<h3 class="card-title">Description</h3>
				</div>

				<div class="card-body">
					<input type="hidden" name="discription" value="{{isset($news) ? $news->discription : ''}}">
					<div id="summernote"></div>
				</div>
			</div>

			

			@if(isset($news->id))
				<button class="btn btn-success-light mt-3 " type="submit">Update</button>
			@else
				<button class="btn btn-success-light mt-3 " type="submit">Save</button>
			@endif
		</form>
	</div>
</div>	

@endsection

@section('js')

<script src="{{ URL::asset('assets/plugins/chart/Chart.bundle.js') }}"></script>

<script src="{{ URL::asset('assets/plugins/chart/utils.js') }}"></script>

<script src="{{ URL::asset('assets/plugins/wysiwyag/jquery.richtext.js') }}"></script>

<script src="{{ URL::asset('assets/plugins/wysiwyag/wysiwyag.js') }}"></script>

<script src="{{ URL::asset('assets/plugins/summernote/summernote-bs4.js') }}"></script>

<script src="{{ URL::asset('assets/js/summernote.js') }}"></script>

<script src="{{ URL::asset('assets/js/formeditor.js') }}"></script>

<script>     
 // $('document').ready(function() {
 //     $('.note-codable').attr('name', 'body')
 //     .html('{{old('body')}}');
 //  });

</script>
<script>     
 $('document').ready(function() {
    $('.note-codable').attr('name', 'discription');
    var pre_editor_val = $('input[name="discription"]').val();
    $('textarea[name="discription"]').val(pre_editor_val);
    $('.note-editable.card-block').html(pre_editor_val);
    $('button[type="submit"]').click(function(editor_val){
        if(!jQuery('.codeview').lenght){
            var editor_val = $('.note-editable.card-block').html();
            $('textarea[name="discription"]').val(editor_val);
        }
    });
  });
</script>
@endsection