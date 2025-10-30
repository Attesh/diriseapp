@extends('layouts.vertical-menu.master')

@section('css')
<style>
.paging-section {
    display: flex!important;
    justify-content: space-between;
    margin: 13px 0px;
}
.d-flex form{
    margin-right: 10px;
}
</style>

<link href="{{ URL::asset('assets/plugins/datatable/dataTables.bootstrap4.min.css')}}" rel="stylesheet">

<link href="{{ URL::asset('assets/plugins/select2/select2.min.css')}}" rel="stylesheet">


@endsection

@section('page-header')
    <!-- PAGE-HEADER -->
        <div class="phead">
            <div class="ptitle">
                <h1 class="page-title">{{$title}}</h1>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Product</a></li>
                    {{-- <li class="breadcrumb-item active" aria-current="page">List</li> --}}
                </ol>
            </div>
            <div class="row">
            {{-- <div class="addnew-ele"> --}}

                {{-- <a href="{{route('dashboard.export-product')}}"  class="btn btn-info-light" style="margin-right: 6px;">Sample CSV</i></a> --}}
                <a href="/csv/sample-csv.xlsx" download class="btn  buttons" style="margin-right: 6px;">Sample CSV</a>

                {{-- <a href="{{route('dashboard.export-product')}}"  class="form-control src-btn"><i class="fa fa-download" aria-hidden="true"></i></a> --}}



                @if(Auth::user()->roles->contains('title' , 'Vendor' ) ||Auth::user()->roles->contains('title' , 'User'))
                <button type="submit" class="btn  buttons" data-toggle="modal" data-target="#exampleModal" style="margin-right: 6px;">Upload CSV</i></button>
                @endif
                {{-- <button type="submit" class="form-control src-btn" data-toggle="modal" data-target="#exampleModal"><i class="fa fa-upload" aria-hidden="true"></i></button> --}}
                {{-- <a href="{{ route('dashboard.category.create') }}" class="btn btn-info-light "> --}}
                 <a href="{{ route('dashboard.product.create') }}" class="btn  buttons"> 
                {{$buton_name}}
                </a>
            </div>
        </div>
    <!-- PAGE-HEADER END -->

@endsection

@section('content')

<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

    <div class="modal-dialog" role="document">

        <div class="modal-content">

            <form action ="{{ route('dashboard.import-product') }}" method="post" enctype="multipart/form-data"> 
                @csrf

                <div class="modal-body">

                    <label class="form-label">Import product</label>
                    <input type="file" class="form-control" name="importfile" value="" required>

                </div>
               

                <div class="modal-footer">

                    <button type="submit" class="btn buttons">Import</button>

                </div>

            </form>

        </div>

    </div>

</div>
  
@endsection

@section('js')

<script src="{{ URL::asset('assets/plugins/datatable/jquery.dataTables.min.js') }}"></script>

<script src="{{ URL::asset('assets/plugins/datatable/dataTables.bootstrap4.min.js') }}"></script>

<script src="{{ URL::asset('assets/plugins/datatable/datatable.js') }}"></script>

<script src="{{ URL::asset('assets/plugins/datatable/dataTables.responsive.min.js') }}"></script>


<script type="text/javascript">
$(document).ready(function() {
    $('#pagination').on('change', function() {
        var $form = $(this).closest('form');
        //$form.submit();
        $form.find('input[type=submit]').click();
        console.log( $form);
    });

    $(".status").change(function() {
        $('#stausform').submit();
    });
    $(".category").change(function() {
        $('#categoryform').submit();
    });
    $(".vendor").change(function() {
        $('#vendorform').submit();
    });
});
</script>
@endsection