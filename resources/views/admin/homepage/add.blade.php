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
      <li class="breadcrumb-item"><a href="{{ route('dashboard.product.index') }}">Home page</a></li>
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
      <div class="alert alert-success alert-dismissible fade show "role="alert" {{ Session::get('alert-class', 'alert-success') }}">{{ Session::get('sussus') }}
      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
      <span aria-hidden="true">&times;</span>
      </button>
   </div>
   @endif
   <form method="POST" action="{{ route('dashboard.homepage.store') }}" enctype="multipart/form-data">
      @csrf
      <div class="row">
         <div class="col-12">
            <input type="hidden" name="content" value="{{ isset($content) ? $content->content : '' }}">
            <input type="hidden" name="id" value="{{ isset($homepage) ? $homepage->id : '' }}">
            <div class="form-group">
               <label class="form-label">Title</label>
               <input type="text" class="form-control" name="title" placeholder="Title" value="{{isset($homepage) ? $homepage->title : '' }}" required>
            </div>
         </div>
         <div class="col-12">
            <label class="form-label">Content</label> 
            <?php
               ?>
            <div id="summernote">{{isset($content) ? $content->content : '' }}</div>
         </div>
         <div class="col-12">
            <div class="row">
               <div class="col-md-12">
                  <label class="form-label"> Main Slider Images</label> 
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
               <div class="row slider-content mt-2 class-for-margin cloned-row">
                  <div class="col-md-6">
                     <div class="row">
                        <div class="col-md-4">
                           <label class="form-label">Slider Image</label> 
                           <input type="file" class="form-control" name="slider_image[{{$i}}][image]" value="" placeholder="image" >
                           <input type="hidden" name="slider_image[{{$i}}][image_prev]" value="{{ isset($val->image)?$val->image:''}}">
                        </div>
                        <div class="col-md-8">
                           <img src="{{url('img/slider/'.$val->image)}}"  style="border-radius: 9px;" height="100px" >
                        </div>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="row">
                        <div class="col-md-4">
                           <label class="form-label">Responsive Image</label> 
                           <input type="file" class="form-control" name="slider_image[{{$i}}][banner_mobile]" value="" placeholder="banner_mobile" >
                           <input type="hidden" name="slider_image[{{$i}}][banner_mobile_prev]" value="{{ isset($val->banner_mobile)?$val->banner_mobile:''}}">
                        </div>
                        <div class="col-md-8">
                           <img src="{{url('img/slider/'.$val->banner_mobile)}}"  style="border-radius: 9px;" height="100px"> 
                        </div>
                     </div>
                  </div>
               
                  <!-- Dark Mode Slider Image -->
                  <div class="col-md-6 mt-2 ">
                     <div class="row">
                        <div class="col-md-4">
                           <label class="form-label">Dark Mode Slider Image</label> 
                           <input type="file" class="form-control" name="slider_image[{{$i}}][dark_image]" value="" placeholder="image" >
                           <input type="hidden" name="slider_image[{{$i}}][dark_image_prev]" value="{{ isset($val->dark_image)?$val->dark_image:''}}">
                        </div>
                        @if(!empty($val->dark_image))
                        <div class="col-md-8">
                           <img src="{{url('img/slider/'.$val->dark_image)}}"  style="border-radius: 9px;" height="100px" >
                        </div>
                        @endif
                     </div>
                  </div>
                  
                  <!-- Dark Mode Responsive Image -->
                  <div class="col-md-6 mt-2">
                     <div class="row">
                        <div class="col-md-4">
                           <label class="form-label">Dark Mode Responsive Image</label> 
                           <input type="file" class="form-control" name="slider_image[{{$i}}][dark_banner_mobile]" value="" placeholder="banner_mobile" >
                           <input type="hidden" name="slider_image[{{$i}}][dark_banner_mobile_prev]" value="{{ isset($val->dark_banner_mobile)?$val->dark_banner_mobile:''}}">
                        </div>
                        @if(!empty($val->dark_banner_mobile))
                        <div class="col-md-8">
                           <img src="{{url('img/slider/'.$val->dark_banner_mobile)}}"  style="border-radius: 9px;" height="100px"> 
                        </div>
                        @endif
                     </div>
                  </div>

                    <div class="col-md-12">
                            <button type ="submit" class="btn btn-danger btn-sm float-right btn-delete remove-row" id="btn-delete" name="btn-delete" >-</button>
                        </div>
                  <div class="col-md-6">
                     <label class="form-label">Url</label> 
                     <input type ="text" class="form-control" name="slider_image[{{$i}}][id]" value="{{isset($val->id) ? $val->id : ''}}" placeholder="Id" required>
                  </div>
                  {{-- <div class="col-md-6">
                     <label class="form-label">Url</label> 
                     <input type ="text" class="form-control" name="slider_image[{{$i}}][url]" value="{{isset($val->url) ? $val->url : ''}}" placeholder="url" required>
                  </div> --}}
                  <div class="col-md-6">
                     <label class="form-label">Alt tag</label> 
                     <input type ="text" class="form-control" name="slider_image[{{$i}}][slider_alt]"  placeholder="alt tag" value="{{isset($val->slider_alt) ? $val->slider_alt : '' }}">
                  </div>
               </div>
               <?php $i++; ?>
               @endforeach
               @else
               <div class="row">
                  <div class="col-md-6">
                     <label class="form-label">Slider Image</label> 
                     <input type="file" class="form-control" name="slider_image[0][image]" value="" placeholder="image" >
                     <input type="hidden" name="slider_image[0][image_prev]" value="">
                  </div>
                  <div class="col-md-6">
                     <label class="form-label">Responsive Image</label> 
                     <input type="file" class="form-control" name="slider_image[0][banner_mobile]" value="" placeholder="image" >
                     <input type="hidden" name="slider_image[0][banner_mobile_prev]" value="">
                  </div>

                  <!-- //dark mode -->
                  <div class="col-md-6">
                     <label class="form-label">Dark Mode Slider Image</label> 
                     <input type="file" class="form-control" name="slider_image[0][dark_image]" value="" placeholder="image" >
                     <input type="hidden" name="slider_image[0][dark_image_prev]" value="">
                  </div>
                  <div class="col-md-6">
                     <label class="form-label">Dark Mode Responsive Image</label> 
                     <input type="file" class="form-control" name="slider_image[0][dark_banner_mobile]" value="" placeholder="image" >
                     <input type="hidden" name="slider_image[0][dark_banner_mobile_prev]" value="">
                  </div>

                  <div class="col-md-6">
                     <label class="form-label">Url</label> 
                     <input type ="text" class="form-control" name="slider_image[0][id]" value="" placeholder="url" required>
                  </div>
                  <div class="col-md-6">
                     <label class="form-label">Alt tag</label> 
                     <input type ="text" class="form-control" name="slider_image[{{$i}}][slider_alt]"  placeholder="alt tag" value="{{isset($val->slider_alt) ? $val->slider_alt : '' }}">
                  </div>
               </div>
               @endif
            </div>
         </div>

                     
         <div class="col-12 mt-5">
            <label class="form-label"> Middle Banner Image</label> 
            <hr>
            <div class="row">
               {{-- <div class="col-md-2">
               </div> --}}
               <div class="col-md-6">
                  <label class="form-label"> Middle Banner</label> 
                  <input type ="file" class="form-control" name="banner_img" value="" placeholder="banner image" >
                  <input type="hidden" name="banner_img_prev" value="{{isset($content->banner_img) ? $content->banner_img: ''}}">
               </div>
               <div class="col-md-4">
                  @if(!empty($content->banner_img))
                  <img src="{{url('img/slider/'.$content->banner_img)}}"  width="100%">
                  @endif
               </div>
            </div>
            <!-- dark mode middle banner -->
            <div class="row mt-3">
               <div class="col-md-6">
                  <label class="form-label">Dark Mode Middle Banner</label> 
                  <input type ="file" class="form-control" name="dark_banner_img" value="" placeholder="banner image" >
                  <input type="hidden" name="dark_banner_img_prev" value="{{isset($content->dark_banner_img) ? $content->dark_banner_img: ''}}">
               </div>
               <div class="col-md-4">
                  @if(!empty($content->dark_banner_img))
                  <img src="{{url('img/slider/'.$content->dark_banner_img)}}"  width="100%">
                  @endif
               </div>
            </div>
            <div class="row">
               <div class="col-md-6">
                  <label class="form-label">Middle Banner Alt tag</label> 
                  <input type ="text" class="form-control" name="sale_banner_alt_tag"  placeholder="alt tag" value="{{isset($content->sale_banner_alt_tag) ? $content->sale_banner_alt_tag: ''}}">
               </div>
               <div class="col-md-6">
                  <label class="form-label">Middle Banner Url</label> 
                  <input type ="text" class="form-control" name="sale_banner_url" value="{{isset($content->sale_banner_url) ? $content->sale_banner_url: ''}}" placeholder="url" required>
               </div>
            </div>
         </div>


         <div class="col-12 mt-5">
            <label class="form-label"> Bottom Banner Image</label> 
            <hr>
            <div class="row">
               {{-- <div class="col-md-2"> --}}
                  {{-- </div> --}}
               <div class="col-md-6">
                  <label class="form-label"> Bottom Banner</label> 
                  <input type ="file" class="form-control" name="categorybanner_img" value="" placeholder="bottom banner image" >
                  <input type="hidden" name="categorybanner_img_prev" value="{{isset($content->categorybanner_img) ? $content->categorybanner_img: ''}}">
               </div>
               <div class="col-md-4">
                  @if(!empty($content->categorybanner_img))
                  <img src="{{url('img/slider/'.$content->categorybanner_img)}}"  width="100%">
                  @endif
               </div>
            </div>

            <!-- dark mode bottom image -->
            <div class="row">
               <div class="col-md-6">
                  <label class="form-label">Dark Mode Bottom Banner</label> 
                  <input type ="file" class="form-control" name="dark_categorybanner_img" value="" placeholder="bottom banner image" >
                  <input type="hidden" name="dark_categorybanner_img_prev" value="{{isset($content->dark_categorybanner_img) ? $content->dark_categorybanner_img: ''}}">
               </div>
               <div class="col-md-4">
                  @if(!empty($content->dark_categorybanner_img))
                  <img src="{{url('img/slider/'.$content->dark_categorybanner_img)}}"  width="100%">
                  @endif
               </div>
            </div>
            <div class="row">
               <div class="col-md-6">
                  <label class="form-label">Bottom Banner Alt tag</label> 
                  <input type ="text" class="form-control" name="category_banner_alt_tag"  placeholder="alt tag" value="{{isset($content->category_banner_alt_tag) ? $content->category_banner_alt_tag: ''}}">
               </div>
               <div class="col-md-6">
                  <label class="form-label">Bottom Banner Url</label> 
                  <input type ="text" class="form-control" name="category_banner_url" value="{{isset($content->category_banner_url) ? $content->category_banner_url: ''}}" placeholder="url" required>
               </div>
            </div>
         </div>
         <!-- <div class="col-6 mt-5">
            <label class="form-label">New Products Url</label> 
            <input type="text" class="form-control" name="new_product_url" placeholder="url" value="{{($data['new_product_url'])??''}}" >
         </div> -->
         <!-- <div class="col-6 mt-5">
            <label class="form-label">Best Seller Url</label> 
            <input type="text" class="form-control" name="best_seller_url" placeholder="url" value="{{($data['best_seller_url'])??''}}" >
         </div> -->
         <div class="col-6">
            <label class="form-label">Meta title</label> 
            <input type="text" class="form-control" name="page_title" placeholder="Title" value="{{($data['Pagemeta_title'])??''}}" >
         </div>
         <div class="col-6">
            <label class="form-label">Meta Deatils</label> 
            <textarea type="text" class="form-control" name="page_details" row="20" placeholder="Title" value="">{{($data['Pagemeta_details'])??''}}</textarea>
         </div>
      </div>
      @if(isset($homepage->id))
      <button class="btn buttons mt-3 " type="submit">Update</button>
      @else
      <button class="btn buttons mt-3 " type="submit">Save</button>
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
   $(document).ready(function(){
    var clonedRows = document.querySelectorAll('.cloned-row');
   	//$i = 1;
   
   	$(".btn-add").click(function () {
   
   		$i = jQuery('.slider-content').length;
   
   
   
   		var html = '<div class="row slider-content mt-3 cloned-row">'+
   							'<div class="col-md-6">'+
                           '<label class="form-label">Slider Image</label> '+
   								'<input type="file" class="form-control" name="slider_image['+$i+'][image]" value="" placeholder="image">'+
                           '<input type="hidden" name="slider_image['+$i+'][image_prev]" value="">'+
   							'</div>'+

                        '<div class="col-md-6">'+
                           '<label class="form-label">Responsive Image</label> '+
   									'<input type="file" class="form-control" name="slider_image['+$i+'][banner_mobile]" value="" placeholder="image">'+
                              '<input type="hidden" name="slider_image['+$i+'][banner_mobile_prev]" value="">'+
   							'</div>'+
                        //dark mode
                    
                        '<div class="col-md-6">'+
                           '<label class="form-label">Dark Mode Slider Image</label> '+
   								'<input type="file" class="form-control" name="slider_image['+$i+'][dark_image]" value="" placeholder="image">'+
                           '<input type="hidden" name="slider_image['+$i+'][dark_image_prev]" value="">'+
   							'</div>'+
                       
                        '<div class="col-md-6">'+
                           '<label class="form-label">Dak Mode Responsive Image</label> '+
   									'<input type="file" class="form-control" name="slider_image['+$i+'][dark_banner_mobile]" value="" placeholder="image">'+
                              '<input type="hidden" name="slider_image['+$i+'][dark_banner_mobile_prev]" value="">'+
   							'</div>'+
   
   							'<div class="col-md-6">'+
                           '<label class="form-label">Url</label> '+
   								'<input type ="text" class="form-control" name="slider_image['+$i+'][id]" value="" placeholder="url">'+
   							'</div>'+

                        '<div class="col-md-6">'+
                           '<label class="form-label">Alt tag</label> ' +
                           '<input type ="text" class="form-control" name="slider_image['+$i+'][slider_alt]"  placeholder="alt tag" value="">' +
                        '</div>' +
                        ' <div class="col-md-12 mt-2">'+
                         
                            '<button type ="submit" class="btn btn-danger btn-sm float-right btn-delete remove-row" id="btn-delete" name="btn-delete" >-</button>'+
                         
                        '</div>'+
   					'</div>';
   			$(".append-silder").append(html);

   	});
   
     $(document).on('click', '.remove-row', function () {
        $(this).closest('.cloned-row').remove();
        updateIndexes();
        
    });
   
   function updateIndexes() {
    $('.cloned-row').each(function(index) {
        $(this).find('input, select').each(function() {
            var nameAttr = $(this).attr('name');
            if (nameAttr) {
                var newNameAttr = nameAttr.replace(/\[\d+\]/g, '[' + index + ']');
                $(this).attr('name', newNameAttr);
            }
        });
    });
   }
   
   
   
   });
   
   
   
   
   
   
   
</script>
@endsection