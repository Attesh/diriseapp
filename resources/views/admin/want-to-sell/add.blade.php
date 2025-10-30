@extends('layouts.vertical-menu.master')
@section('css')
<link href="{{ URL::asset('assets/plugins/summernote/summernote-bs4.css')}}" rel="stylesheet">
<link href="{{ URL::asset('assets/plugins/wysiwyag/richtext.css')}}" rel="stylesheet">
<style> .note-placeholder {
   display: none !important;
   }
   .class-for-margin{
   margin-bottom:50px
   }
</style>
@endsection
@section('page-header')
<!-- PAGE-HEADER -->
<div>
   <h1 class="page-title">{{$title}}</h1>
   <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard.product.index') }}">Want To Sell</a></li>
      <li class="breadcrumb-item active" aria-current="page">Edit</li>
   </ol>
</div>
<!-- PAGE-HEADER END -->
@endsection
@section('content')
<div class="card">
   <?php $content = json_decode($homepage_content->content); ?>
   <div class="card-body">
      @if(Session::has('sussus'))
      <div class="alert alert-success alert-dismissible fade show "role="alert" {{ Session::get('alert-class', 'alert-success') }}>{{ Session::get('sussus') }}
      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
      <span aria-hidden="true">&times;</span>
      </button>
   </div>
   @endif
   <form method="POST" action="{{ route('dashboard.want-to-sell.store') }}" enctype="multipart/form-data">
      @csrf
      <div class="row">
         <div class="col-12">
            <input type="hidden" name="content" value="{{ isset($content->content) ? $content->content : '' }}">
            <input type="hidden" name="id" value="{{ isset($homepage) ? $homepage->id : '' }}">
            <div class="row">
               <div class="col-md-12">
                  <label class="form-label"> WHY SELL ON DIRISE</label> 
                  <hr>
               </div>
               <div class="col-md-12">
                  <button type ="button" class="btn btn-success btn-sm float-right btn-add" id="btn-add" name="btn-add" >+</button>
               </div>
            </div>
            <div class="append-silder">
               @if(isset($content->slider) && !empty($content->slider))
                   <?php $i = 0; ?>
                   @foreach($content->slider as $key => $val)
                       <div class="row slider-content mt-2 class-for-margin">

                           <div class="col-md-6">
                              <label class="form-label">Title</label>
                              <input type="text" class="form-control" name="slider_image[{{$i}}][title]" value="{{ isset($val->title) ? $val->title : '' }}" placeholder="Title" required>
                           </div>
                           <div class="col-md-4">
                              <div class="row">
                                 <div class="col-md-6">
                                    <label class="form-label">Logo</label> 
                                    <input type="file" class="form-control" name="slider_image[{{$i}}][logo]" value="" placeholder="Logo" >
                                    <input type="hidden" name="slider_image[{{$i}}][logo]" value="{{ isset($val->logo) ? $val->logo : ''}}">
                                 </div>
                                 {{-- <div class="col-md-6">
                                    @isset($val->logo)
                                        <img src="{{ url('img/slider/' . $val->logo) }}" style="border-radius: 9px;" height="100%">
                                    @else
                                        <p>No logo available</p>
                                    @endisset
                                </div> --}}
                                 <div class="col-md-6">
                                    {{-- <img src="{{url('img/slider/'.$val->logo)}}"  style="border-radius: 9px;" height="100%">  --}}
                                    @if(isset($val->logo) &&
                                    !empty($val->logo))
                                    <div class="col-md-6">
                                        <a href="{{url('img/slider/'.$val->logo)}}" download>{{$val->logo}}</a>
                                    </div>
                                    @endif
                                 </div>
                              </div>
                           </div>
                           <div class="col-md-6">
                                 <label class="form-label">Description</label>
                                 <input type="text" class="form-control" name="slider_image[{{$i}}][url]" value="{{ isset($val->url) ? $val->url : '' }}" placeholder="Description" required>
                                 @if($key > 0)
                                    <button type="button" class="btn btn-danger btn-sm float-right btn-remove mt-2">-</button>
                                 @endif
                           </div>

                       </div>
                       <?php $i++; ?>
                   @endforeach
               @else
                   <div class="row">
                        <div class="col-md-6">
                              <label class="form-label">Title</label>
                              <input type="text" class="form-control" name="slider_image[0][title]" value="" placeholder="Title" required>
                        </div>
                        <div class="col-md-6">
                           <label class="form-label">Logo</label>
                           <input type="file" class="form-control" name="slider_image[0][logo]" value="" placeholder="logo" >
                        </div>
                        <div class="col-md-6">
                              <label class="form-label">Description</label>
                              <input type="text" class="form-control" name="slider_image[0][url]" value="" placeholder="Description" required>
                        </div>
                   </div>
               @endif
           </div>

            {{-- <div class="append-fees"> --}}
               <div class="row">
                  <div class="col-md-12">
                     <label class="form-label"> BEST FEES TO START</label> 
                     <hr>
                  </div>
                  <div class="col-md-12">
                     <button type ="button" class="btn btn-success btn-sm float-right btn-added" id="btn-added" name="btn-added" >+</button>
                  </div>
               </div>
               <div class="append-fees">
                  @if(isset($content->slider_fees) && !empty($content->slider_fees))
                  <?php $i = 0; ?>
                  @foreach($content->slider_fees as $key => $val)
                     <div class="row slider-content mt-2 class-for-margin">
                        <div class="col-md-6">
                           <label class="form-label"> Fees</label>
                           <input type="text" class="form-control" name="slider_charges[{{$i}}][fees]" value="{{ isset($val->fees) ? $val->fees : '' }}" placeholder="Fees">
                           <input type="hidden" name="fees" value="{{ isset($content->fees) ? $content->fees : '' }}">
                        </div>

                        <div class="col-md-6">
                           <label class="form-label">Fees For</label> 
                           <input type ="text" class="form-control" name="slider_charges[{{$i}}][fees_for]"  placeholder="Fees For" value="{{isset($val->fees_for) ? $val->fees_for: ''}}">
                        </div>
         
                        <div class="col-md-6">
                           <label class="form-label">Title</label> 
                           <input type ="text" class="form-control" name="slider_charges[{{$i}}][fees_title]"  placeholder="Title" value="{{isset($val->fees_title) ? $val->fees_title: ''}}">
                        </div>
                        <div class="col-md-6">
                           <label class="form-label">Content</label> 
                           <input type ="text" class="form-control" name="slider_charges[{{$i}}][fees_content]" value="{{isset($val->fees_content) ? $val->fees_content: ''}}" placeholder="Content" required>
                        </div>
                        @if($key > 0)
                           <button type="button" class="btn btn-danger btn-sm float-right btn-remove mt-2">-</button>
                        @endif
                     </div>
                  <?php $i++; ?>
                  @endforeach
                  @else
                     <div class="row row-content mt-3">
                        <div class="col-md-6">
                           <label class="form-label"> Fees</label>
                           <input type="text" class="form-control" name="slider_charges[0][fees]" value="" placeholder="Fees">
                        </div>

                        <div class="col-md-6">
                           <label class="form-label">Fees For</label> 
                           <input type ="text" class="form-control" name="slider_charges[0][fees_for]"  placeholder="Fees For" value="">
                        </div>
         
                        <div class="col-md-6">
                           <label class="form-label">Title</label> 
                           <input type ="text" class="form-control" name="slider_charges[0][fees_title]"  placeholder="Title" value="">
                        </div>
                        <div class="col-md-6">
                           <label class="form-label">Content</label> 
                           <input type ="text" class="form-control" name="slider_charges[0][fees_content]" value="" placeholder="Content" required>
                        </div>
                     </div>
                  @endif
               {{-- </div> --}}
            {{-- </div> --}}
           
         </div>
      </div>
      @if(isset($homepage->id))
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
   $('document').ready(function() {
   
      $('.note-codable').attr('name', 'content');
   
      var pre_editor_val = $('input[name="content"]').val();
   
      $('textarea[name="content"]').val(pre_editor_val);
   
      $('.note-editable.card-block').html(pre_editor_val);
   
      $('button[type="submit"]').click(function(editor_val){
   
          if(!jQuery('.codeview').lenght){
   
              var editor_val = $('.note-editable.card-block').html();
   
   
   
              $('textarea[name="content"]').val(editor_val);
   
          }
   
   
   
      });
   
    });
   
</script>
<script>
   $(document).ready(function() {
 // Add button click event handler
      $i = jQuery('.slider-content').length;
      $(".btn-add").click(function () {
         var $newInput = $('<div class="row slider-content mt-3">' +
                              '<div class="col-md-6">' +
                                 '<input type="text" class="form-control" name="slider_image['+$i+'][title]" value="" placeholder="Title">' +
                              '</div>' +

                              '<div class="col-md-4">'+
                                 '<input type="file" class="form-control" name="slider_image['+$i+'][image]" value="" placeholder="image">'+
                              '</div>'+

                              '<div class="col-md-6">' +
                                 '<input type="text" class="form-control" name="slider_image['+$i+'][url]" value="" placeholder="Description">' +
                              '</div>' +
                              '<button type="button" class="btn btn-danger btn-sm float-right btn-remove mt-2">-</button>' +
                           '</div>');
         $(".append-silder").append($newInput);
         $(".append-silder .row:last-child .col-md-6:nth-child(n+3)").css("margin-top", "10px");
         $(".append-slider .row:last-child .btn-remove").css("font-size", "inherit").css("padding", "0.25rem 0.5rem");

      });

      // Add click event handler to remove button
      $(document).on("click", ".btn-remove", function () {
         $(this).closest(".slider-content").remove();
      });
   });

   $(document).ready(function(){   
   	$(".btn-added").click(function () {
   
   		$i = jQuery('.row-content').length;

   		var html = '<div class="row row-content mt-3">'+
   							'<div class="col-md-6">'+
   								'<input type="text" class="form-control" name="slider_charges['+$i+'][fees]" value="" placeholder="Fees">'+
   							'</div>'+
   
   							'<div class="col-md-6">'+  
   								'<input type ="text" class="form-control" name="slider_charges['+$i+'][fees_for]"  placeholder="Fees For" value="">'+
   							'</div>'+

   							'<div class="col-md-6">'+  
   								'<input type ="text" class="form-control" name="slider_charges['+$i+'][fees_title]"  placeholder="Title" value="">'+
   							'</div>'+

   							'<div class="col-md-6">'+  
   								'<input type ="text" class="form-control" name="slider_charges['+$i+'][fees_content]" value="" placeholder="Content">'+
   							'</div>'+
                        '<button type="button" class="btn btn-danger btn-sm float-right btn-remove mt-2">-</button>' +
   					'</div>';
   			$(".append-fees").append(html);
            $(".append-fees .row:last-child .col-md-6:nth-child(n+3)").css("margin-top", "10px");
            $(".append-fees .row:last-child .btn-remove").css("font-size", "inherit").css("padding", "0.25rem 0.5rem");

   			//$i++;
   	}); 
      $(document).on("click", ".btn-remove", function () {
         $(this).closest(".row-content").remove();
      });
   });
</script>
@endsection