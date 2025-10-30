@extends('layouts.vertical-menu.master')
@section('css')
<link href="{{ URL::asset('assets/plugins/summernote/summernote-bs4.css')}}" rel="stylesheet">
<link href="{{ URL::asset('assets/plugins/wysiwyag/richtext.css')}}" rel="stylesheet">
<style> 
    .note-placeholder {
        display: none !important;
    }
</style>

@endsection

@section('page-header')
    <!-- PAGE-HEADER -->
        <div>
            <h1 class="page-title">{{$title}}</h1>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard.pages.index') }}">Page</a></li>
            </ol>
        </div>
    <!-- PAGE-HEADER END -->
@endsection

@section('content')
    <!-- ROW-1 OPEN-->
            <div class="card">
            <form  method="post" action="{{route('dashboard.pages.store')}}" enctype="multipart/form-data">
                @csrf
                <div class="card-body">
                    <form  method="post" action="{{route('dashboard.pages.store')}}" enctype="multipart/form-data">
                        <div class="row">
                            <input type="hidden" name="id" value="{{ isset($page) ? $page->id : '' }}" required>
                            <input type="hidden" name="content" value="{{ isset($page) ? $page->content : '' }}">
                            <div class="col-md-12">
                                {{-- <div class="form-group">
                                    <label class="form-label">Title</label>
                                    <input type="text" class="form-control" name="title" placeholder="Title" value="{{ old('title', isset($page) ? $page->title : '') }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Title(Arabic)</label>
                                    <input type="text" class="form-control" name="arab_title" placeholder="Title" value="{{ old('title', isset($page) ? $page->arab_title : '') }}" required>
                                </div> --}}

                                {{-- <label class="form-label">Content</label>
                                <div id="summernote" required></div>
                                </div> --}}
                                <div class="col-12">

                                    <label class="form-label">Content</label> 
    
                                    <textarea id="editor1" name="content" value=""><?php echo isset($page) ? $page->content : '' ?></textarea>
    
                                </div>
                            </div>

                            <div class="col-12">

                                <label class="form-label">Content(Arabic)</label> 

                                <textarea id="editor" name="arab_content" value=""><?php echo isset($page) ? $page->arab_content : '' ?></textarea>

                            </div>


                        <div class="col-12">
                            <label class="form-label">Meta title</label> 
                            <input type="text" class="form-control" name="page_title" placeholder="Title" value="{{($data['Pagemeta_title'])??''}}" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Meta keywords</label> 
                            <textarea type="text" class="form-control" name="page_keywords" row="20" placeholder="keywords" value="" required>{{($data['Pagemeta_keywords'])??''}}</textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Meta Deatils</label> 
                            <textarea type="text" class="form-control" name="page_details" row="20" placeholder="Title" value="" required>{{($data['Pagemeta_details'])??''}}</textarea>
                        </div>
                    </div>
                </div>
                </form>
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

<script src="https://cdn.ckeditor.com/4.16.2/standard/ckeditor.js"></script>

<script>

	CKEDITOR.replace( 'editor1' );
	CKEDITOR.replace( 'editor' );

</script>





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



@endsection



