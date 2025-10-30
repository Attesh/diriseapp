@extends('layouts.vertical-menu.master')
@section('css')
<link href="{{ URL::asset('assets/plugins/summernote/summernote-bs4.css')}}" rel="stylesheet">
<link href="{{ URL::asset('assets/plugins/wysiwyag/richtext.css')}}" rel="stylesheet">

<style> .note-placeholder {
    display: none !important;
}</style>

@endsection

@section('page-header')
    <!-- PAGE-HEADER -->
        <div>
            <h1 class="page-title">{{$title}}</h1>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard.coupon.index') }}">tax</a></li>
                @if(isset($tax->id))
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
            <form  method="post" action="{{route('dashboard.faq.store')}}" enctype="multipart/form-data">
                @csrf
                <div class="card-body">
                    <div class="row">
                        <input type="hidden" name="id" value="{{ isset($faq) ? $faq->id : '' }}">
                        <input type="hidden" name="description" value="{{ isset($faq) ? $faq->description : '' }}">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Title</label>
                                <input type="text" class="form-control" name="title" placeholder="Title" value="{{ old('title', isset($faq) ? $faq->title : '') }}" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Title (Arabic)</label>
                                <input type="text" class="form-control" name="arab_title" placeholder="Title" value="{{ old('title', isset($faq) ? $faq->arab_title : '') }}" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Status</label>
                                <select class="form-control select2" name="status" required>
                                    <option value="1" {{ isset($faq) && ($faq->status == 1) ? 'selected' : ''}}>Active</option>
                                    <option value="0" {{ isset($faq) && ($faq->status == 0) ? 'selected' : ''}}>Pending</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" id="summernote1" name="description">{{ isset($faq) ? $faq->description : '' }}</textarea>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">Description (Arabic)</label>
                                    <textarea class="form-control" id="" rows="5" name="arab_description">{{ isset($faq) ? $faq->arab_description : '' }}</textarea>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">Type</label>
                                <select class="form-control" name="type" required>
                                    <option value="">--choose an option--</option>
                                    <option class="text-dark "value="faq"  {{isset($faq) && $faq->type=="faq"?'selected':''}} >&nbsp;&nbsp;Faq
                                    </option>
                                    <option class="text-dark "value="terms"  {{isset($faq) && $faq->type=="terms"?'selected':''}} >&nbsp;&nbsp;Terms
                                    </option>
                                    <option class="text-dark "value="return_policy"  {{isset($faq) && $faq->type=="return_policy"?'selected':''}} >&nbsp;&nbsp;Return-policy
                                    </option>
                                    <option class="text-dark "value="privacy_policy"  {{isset($faq) && $faq->type=="privacy_policy"?'selected':''}} >&nbsp;&nbsp;Privacy-policy
                                    </option>
                                </select>
                            </div>
                        </div>

                        
                    </div>

                    @if(isset($tax->id))
                        <button class="btn btn-success-light mt-3 " type="submit">Update</button>
                    @else
                        <button class="btn btn-success-light mt-3 " type="submit">Save</button>
                    @endif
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


<script>
$(document).ready(function() {
    for (let i = 1; i <= 2; i++) {
        $(`#summernote${i}`).summernote({
            placeholder: `Content ${i}`,
            tabsize: 2,
            height: 200
        });
    }

    $('#myForm').on('submit', function() {
        for (let i = 1; i <= 2; i++) {
            $(`input[name="content${i}"]`).val($(`#summernote${i}`).summernote('code'));
        }
    });
});
</script>
<script>     
 $('document').ready(function() {
    $('.note-codable').attr('name', 'description');
    var pre_editor_val = $('input[name="description"]').val();
    $('textarea[name="description"]').val(pre_editor_val);
    $('.note-editable.card-block').html(pre_editor_val);
    $('button[type="submit"]').click(function(editor_val){
        if(!jQuery('.codeview').lenght){
            var editor_val = $('.note-editable.card-block').html();
            $('textarea[name="description"]').val(editor_val);
        }
    });
  });

function codegenrate() {
    var rnd = Math.floor(Math.random() * 10000);
    document.getElementById('genrate_code').value = 'COUP'+rnd;
}

</script>
@endsection



