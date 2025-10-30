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
		 {{-- @if(isset($news->id))
            <li class="breadcrumb-item active" aria-current="page">Edit</li>
        @else
            <li class="breadcrumb-item active" aria-current="page">Add</li>
        @endif --}}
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
						<input type="text" class="form-control" name="title" placeholder="Title" value="{{isset($news) ? $news->title : ''}}" disabled>
					</div>
				</div>


				<div class="col-md-6">
					<div class="form-group">
					   <label>Select File:</label>
					   <input type="file" name="file" class="form-control" disabled>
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
						<select name="file_type" class="form-control select2 file_type" id="file_type" disabled>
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
					<input type="hidden" name="discription" value="{{isset($news) ? $news->discription : ''}}" disabled>
					<div id="summernote"></div>
				</div>
			</div>
			{{-- @if(isset($news->id))
				<button class="btn btn-success-light mt-3 " type="submit">Update</button>
			@else
				<button class="btn btn-success-light mt-3 " type="submit">Save</button>
			@endif --}}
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







<!-- <!DOCTYPE html>







<html>







<head>







	<meta charset="utf-8">







	<title></title>







</head>







<body>







<table style="max-width: 600px;box-shadow: 0 8px 24px #e5e4e6; margin: 0px auto; height:  80px; background: #fff; width: 100%;">







			<tbody>







				<tr>







					<th style=" vertical-align: middle;text-align: center;  height:  80px;">







				 		<img src="https://beta.wasilonline.net/dashboard/assets/images/brand/logo-3.png" style="max-width: 140px; cursor: default;">







					</th>







				</tr>







			







				<tr>







					<th style="background:#0baf4d;padding: 30px;">







						<h5 style="font-size: 16px; font-family: 'Raleway', sans-serif; font-weight: 600; text-align: center; color: #fff; margin: 0;">Hello From Jimmy Smith</h5>







						<h2 style="font-size: 34px; text-align: center; font-family: 'Raleway', sans-serif; font-weight: 800;  color: #fff;margin: 0;">Thanks For Your Order!</h2>







					</th>







					







				</tr>















				<tr>







					<th style="padding:40px 40px 0px 40px;">







						<h5 align="left" style="margin: 0px;font-size: 16px; font-family: 'Raleway', sans-serif; font-weight: 600;">Hi There!</h5>







						<h6  align="left" style="font-size: 15px; font-family: 'Raleway', sans-serif; font-weight: 400; color:#4c4c53; line-height: 20px;  margin: 20px 0px;">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Quis ipsum suspendisse ultrices gravida. Risus commodo viverra </h6>







						<p style="border-collapse: collapse; border-bottom: 1px solid #eaedf1;"></p>







					</th>







					







				</tr>







				<tr>







					<th style="padding:0px 40px;">







						<h3 style=" margin: 10px 0px;font-size: 30px; font-family: 'Raleway', sans-serif; font-weight: 800; color:#2b2e3e;">Order Details</h3>























					</th>







					







				</tr>















				















				<tr>







					<td style="padding: 0px 40px;">







				<table  style=" width: 100%; border-collapse: collapse;   margin: 0 auto;">







				    <thead>







				        <tr>







				        <th  style=" align:right; ">







							<h4  align="left" style="font-size: 16px; font-family: 'Raleway', align:right; sans-serif; font-weight: 500; color:#8b8b8b; margin: 10px 0px; margin: 0px; "> <i>Order number: 1</i></h4>







						</th>







						<th style=" align:right; ">







							<h4   align="right"style=" align: right;font-size: 16px; font-family: 'Raleway', sans-serif; font-weight: 500; color:#8b8b8b; margin: 10px 0px;"> <i>order date: Jan 18,2022</i></h4>







						</th>















				        </tr>







				    </thead>







			







				</table>















				</td>







				</tr>







				







				<tr>







				<td style="padding: 0px 40px;">







				<table class="tab"  style=" width: 100%; border-collapse: collapse; border-bottom: 1px solid #eaedf1; border-top: 1px solid #eaedf1;  margin: 0 auto; ">







				    <thead>















				        <tr style=" border-collapse: collapse;border-bottom: 1px solid #eaedf1; ">







				            <th><h4 align="left" style="font-size: 16px;margin: 10px 0px;  font-family: 'Raleway', sans-serif; font-weight: 800;   color: #4c4c53; " > Product</h4></th>







				            <th><h4 align="center" style="font-size: 16px; margin: 10px 0px; font-family: 'Raleway', sans-serif; font-weight: 800;   color: #4c4c53;"> Quantity</h4></th>







				            <th><h4 align="right" style="font-size: 16px; margin: 10px 0px; font-family: 'Raleway', sans-serif; font-weight: 800;   color: #4c4c53;"> Price</h4></th>







				        </tr>







				    </thead>







				    <tbody >







				        <tr style="border-collapse: collapse;border-bottom: 1px solid #eaedf1; ">
				            <td><h6 style="font-size: 15px; font-family: 'Raleway', sans-serif; font-weight: 400; color:#4c4c53; margin: 10px 0px;">A Study in Scariet </h6></td>
				            <td><h6 align="center"style="font-size: 15px; font-family: 'Raleway', sans-serif; font-weight: 400; color:#4c4c53; margin: 10px 0px; align: center;">1 </h6></td>
				            <td>
				            	<h6 align="right" style="font-size: 15px; font-family: 'Raleway', sans-serif; font-weight: 400; color:#4c4c53;  align: right; margin: 10px 0px;">$10</h6>
				            </td>
				        </tr>
				          <tr style="border-collapse: collapse;border-bottom: 1px solid #eaedf1;">
				            <td><h6 style="font-size: 15px;margin: 10px 0px;font-family: 'Raleway', sans-serif; font-weight: 400; color:#4c4c53;  ">The Hound Of the Baskervilles </h6></td>
				            <td><h6 align="center" style="font-size: 15px; font-family: 'Raleway', sans-serif; font-weight: 400; color:#4c4c53; margin: 10px 0px; align: center;">1 </h6></td>
				            <td>
				            	<h6 align="right" style="font-size: 15px; font-family: 'Raleway', sans-serif; font-weight: 400; color:#4c4c53;  align: right; margin: 10px 0px;">$10</h6>
				            </td>
				        </tr>
				         <tr style="border-collapse: collapse;border-bottom: 1px solid #eaedf1;">
				            <td><h6 style="font-size: 16px;margin: 10px 0px; font-family: 'Raleway', sans-serif; font-weight: 800; color:#4c4c53;  ">Subtotal:</h6></td>
				            <td><h6 align="center" style="font-size: 15px; font-family: 'Raleway', sans-serif; font-weight: 800; color:#4c4c53;margin: 10px 0px;  align: center;"></h6></td>
				            <td>
				            	<h6 align="right" style="font-size: 15px; font-family: 'Raleway', sans-serif; font-weight: 400; color:#4c4c53;  align: right; margin: 10px 0px;">$20</h6>
				            </td>
				        </tr>
				         <tr>
				            <td style=""><h6 style="font-size: 16px; font-family: 'Raleway', sans-serif; font-weight: 800; color:#4c4c53;margin: 10px 0px;  ">total:</h6></td>
				            <td style=""><h6 align="center"style="font-size: 15px; font-family: 'Raleway', sans-serif; font-weight: 800; color:#4c4c53;  align: center;"></h6></td>
				            <td style="">
				            	<h6 align="right"style="font-size: 15px; font-family: 'Raleway', sans-serif; font-weight: 400; color:#4c4c53;  align: right; margin: 10px 0px;">$20</h6>
				            </td>
				        </tr>
				    </tbody>
				</table>
				</td>
			</tr>
				<tr>
					<th style=" padding:0px 40px 0px 40px;">
						<h2 style="margin: 0px; margin: 20px 0px;font-size: 30px; font-family: 'Raleway', sans-serif; font-weight: 800; color:#2b2e3e;">Billing Address</h2>
						<h6 align="left" style="font-size: 15px; font-family: 'Raleway', sans-serif; font-weight: 400; color:#4c4c53; margin:10px 0px;  ">Sherlock Holmes Detectives Ltd.</h6>
						<h6  align="left" style="font-size: 15px; font-family: 'Raleway', sans-serif; font-weight: 400; color:#4c4c53; margin:10px 0px; ">221B Baker Street London </h6>
						<h6 align="left" style="font-size: 15px; font-family: 'Raleway', sans-serif; font-weight: 400; color:#4c4c53; margin:10px 0px; ">London</h6>
						<h6 align="left" style="font-size: 15px; font-family: 'Raleway', sans-serif; font-weight: 400; color:#4c4c53; margin:10px 0px; ">NW1 6XE</h6>
						<h6 align="left" style="font-size: 15px; font-family: 'Raleway', sans-serif; font-weight: 400; color:#4c4c53; margin:10px 0px; ">987-654-3210 </h6>
						<h6 align="left" style="font-size: 15px; font-family: 'Raleway', sans-serif; font-weight: 400; color:#4c4c53; margin:10px 0px; ">info@gmail.com</h6>
					</th>
				</tr>
			</tbody>
		</table>
</body>
</html> -->