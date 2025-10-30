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
                                <li class="breadcrumb-item active" aria-current="page">List</li>
                            </ol>
                        </div>
                        <div class="addnew-ele">
                            <a href="{{ route('dashboard.giveaway.create') }}" class="btn btn-info-light ">
                            {{$buton_name}}
                            </a>
                        </div>
                    </div>

                        

                        <!-- PAGE-HEADER END -->

@endsection

@section('content')


        <!-- ROW-1 OPEN-->

            <!-- ROW-1 OPEN -->
            @if(Session::has('sussus'))
            <div class="alert alert-success alert-dismissible fade show "role="alert" {{ Session::get('alert-class', 'alert-success') }}">{{ Session::get('sussus') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            {{-- <p id="autohide" class="alert {{ Session::get('alert-class', 'alert-success') }}">{{ Session::get('sussus') }}</p> --}}
            @endif


            @if(Session::has('delete'))
            <div class="alert alert-danger alert-dismissible fade show "role="alert" {{ Session::get('alert-class', 'alert-success') }}">{{ Session::get('delete') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            {{-- <p id="autohide" class="alert {{ Session::get('alert-class', 'alert-success') }}">{{ Session::get('sussus') }}</p> --}}
            @endif
            <div class="row">

            <div class="col-md-12 col-lg-12">

                <div class="card">
                    <div class="card-body">

                    <div class="table-responsive">
                        <div class="paging-section">
                            <div class="d-flex">
                                <form method="get" class="page-number">
                                    <select id="pagination" name="paginate"class="form-control select2">
                                        <option value="10" {{ isset($_GET['paginate']) && ($_GET['paginate'] == 10) ? 'selected':''}}>10</option>
                                        <option value="20" {{ isset($_GET['paginate']) && ($_GET['paginate'] == 20) ? 'selected':''}}>20</option>
                                        <option value="30" {{ isset($_GET['paginate']) && ($_GET['paginate'] == 30) ? 'selected':''}}>30</option>
                                        <option value="40" {{ isset($_GET['paginate']) && ($_GET['paginate'] == 40) ? 'selected':''}}>40</option>
                                        @if(isset($_GET['page']))<input type="hidden" name="page" value="{{$_GET['page']}}">@endif
                                        <input type="submit" name="" style="display:none;">
                                    </select>
                                </form> 
                            </div>
                            
                            <div class="d-flex">
                                <!-- <button type="submit" class="form-control src-btn" data-toggle="modal" data-target="#exampleModal"><i class="fa fa-upload" aria-hidden="true"></i></button>
                                <a href="{{route('dashboard.export-product')}}"  class="form-control src-btn"><i class="fa fa-download" aria-hidden="true"></i></a> -->

                                <form class="d-flex">
                                    @if(Auth::user()->roles->first()->title == 'Admin')
                                        <select class="form-control vendor ml-1" name="vendor">
                                            <option value="">Select Vendor</option>
                                            @foreach($all_vendors as $valu)
                                                <option value="{{$valu->id}}" {{ isset($_GET['vendor']) && ($_GET['vendor'] == $valu->id) ? 'selected':''}}>{{$valu->first_name ?? $valu->email}}</option>
                                            @endforeach
                                        </select>
                                    @endif
                                    
                                <!-- </form> -->
                                <!-- <form id="categoryform"> -->
                                    <select class="form-control category ml-1" name="category">
                                        <option value="">Select Category</option>
                                        @foreach($category as $val)
                                        <option value="{{$val->id}}" {{ isset($_GET['category']) && ($_GET['category'] == $val->id) ? 'selected':''}}>{{$val->title}}</option>
                                        @endforeach
                                    </select>
                                <!-- </form> -->
                                <!-- <form id="stausform"> -->
                                    <select class="form-control status ml-1" name="status">
                                        <option value="">Status</option>
                                        <option value="pending">Pending</option>
                                        <option value="publish">Publish</option>
                                    </select>
                                <!-- </form> -->
                                <!-- <form> -->
                                        <input type="" class="form-control ml-1 " id="search" name="search" value="{{ (request()->get('search') != null) ? request()->get('search') : ''}}" placeholder="Search Products"></input>
                                        <button type="submit" class="form-control ml-1 btn btn-primary" >Submit</button>
                                        <a class="form-control ml-1 src-btn" href="{{ route('dashboard.product.index') }}"><i class="angle fe fe-rotate-ccw"></i></a>
                                
                                </form>
                            </div>
                            
                                </div>
                            <table id="" class="table table-striped table-bordered text-nowrap w-100">

                                <thead>

                                    <tr>

                                        <th  class="wd-10p">Id</th>

                                        <th class="wd-15p">Product Name</th>

                                        @if(Auth::user()->roles->first()->title == 'Admin')
                                        <th class="wd-15p">Produc Name</th>
                                        @endif
                                        <!-- <th class="wd-15p">Price</th> -->

                                        <th class="wd-20p">Category</th>
                                        <th class="wd-20p">Serial Number</th>

                                        <!-- <th class="wd-20p">Status</th> -->

                                        <!-- <th class="wd-20p">image</th> -->

                                        <th class="wd-15p">Action</th>

                                    </tr>

                                </thead>
                                @foreach($giveaway as $value)
                                <tbody>
                                    <tr>
                                        <td>{{$loop->iteration}}</td>
                                        <td>{{$value->product_name}}</td>
                                        <td>{{$value->vendorCategory->name ?? ''}}</td>
                                        <td>{{$value->serial_number}}</td>
                                        <td>
                                        @can('product_edit')

                                        <a data-toggle="tooltip" title="Edit" class="btn btn-sm btn-secondary" href="{{ route('dashboard.giveaway.edit', $value->id) }}"><i class="fa fa-edit"></i> </a>

                                        @endcan 
                                        
                                        <form action="{{ route('dashboard.giveaway.destroy', $value->id) }}" method="POST" onsubmit="return confirm('Are you sure');" style="display: inline-block;">

                                            <input type="hidden" name="_method" value="DELETE">

                                            <input type="hidden" name="_token" value="{{ csrf_token() }}">

                                            <button  data-toggle="tooltip" title="Delete" type="submit" class="btn btn-sm btn-danger" value="{{ trans('global.delete') }}"><i class="fa fa-trash"></i></button>

                                        </form>

                                        
                                    </tr>
                                    @endforeach 
                                </tbody>

                            </table>

                        </div>
                        
                    </div>

                    <!-- TABLE WRAPPER -->

                </div>

                <!-- SECTION WRAPPER -->

            </div>

        </div>

                <!-- ROW-1 CLOSED -->
                
<!-- Modal -->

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

                    <button type="submit" class="btn btn-primary">Import</button>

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