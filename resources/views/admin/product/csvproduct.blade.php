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
                        <div class="card-body">
                            <div class="form-group  float-right">
                                <label for="checkAll" class="form-label">
                                Select all
                                    <input type="checkbox" id="checkAll">
                                <button type="button" id="deleteSelected" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i> </button></label>
                            </div>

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
                                    <form class="d-flex">
                                        @if(Auth::user()->roles->first()->title == 'Admin')
                                            <select class="form-control vendor ml-1" name="vendor">
                                                <option value="">Select Vendor</option>
                                                @foreach($all_vendors as $valu)
                                                    <option value="{{$valu->id}}" {{ isset($_GET['vendor']) && ($_GET['vendor'] == $valu->id) ? 'selected':''}}>{{$valu->first_name ?? $valu->email}}</option>
                                                @endforeach
                                            </select>
                                        @endif

                                        {{-- <input type="" class="form-control ml-1 " id="search" name="search" value="{{ (request()->get('search') != null) ? request()->get('search') : ''}}" placeholder="Search Products"></input> --}}
                                        <button type="submit" class="form-control ml-1 btn btn-primary" >Submit</button>
                                        {{-- <a class="form-control ml-1 src-btn" href="{{ route('dashboard.search-filter') }}"><i class="angle fe fe-rotate-ccw"></i></a> --}}
                                    
                                    </form>
                                </div>
                            
                            </div>
                            <table id="" class="table table-striped table-bordered text-nowrap w-100">

                                <thead>

                                    <tr>

                                        <th  class="wd-10p">Id</th>

                                        <th class="wd-15p">File</th>

                                        @if(Auth::user()->roles->first()->title == 'Admin')
                                        <th class="wd-15p">Vendor Name</th>
                                        @endif
                                
                                        <th class="wd-15p">Action</th>

                                    </tr>

                                </thead>

                                <tbody>

                                @if(count($product)>0)

                                    @foreach($product as $key => $item)

                                    <tr>

                                        <td>
                                        <input type="checkbox" >
                                            {{$item->id ?? '' }}</td>

                                        <td>{{$item->csv_file ?? '-' }}</td>

                                        @if(Auth::user()->roles->first()->title == 'Admin')
                                            <td>{{$item->user->first_name ?? '-' }}</td>
                                        @endif

                                        <td>
                                            {{-- <a data-toggle="tooltip" title="Download" class="btn btn-sm buttons" href="{{ url("product/csv-file/".$item->csv_file) }}"><i class="fa fa-download"></i> </a> --}}

                                            <a data-toggle="tooltip" title="Download" class="btn btn-sm buttons" href="{{ url('product/csv-file/' . $item->csv_file) }}">
                                                <i class="fa fa-download"></i>
                                            </a>
                                            

                                            @can('product_delete')

                                                <form action="{{ route('dashboard.product.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Are you sure');" style="display: inline-block;">

                                                    <input type="hidden" name="_method" value="DELETE">

                                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">

                                                    <button  data-toggle="tooltip" title="Delete" type="submit" class="btn btn-sm btn-danger" value="{{ trans('global.delete') }}"><i class="fa fa-trash"></i></button>

                                                </form>

                                            @endcan 

                                        </td>

                                    </tr>

                                    @endforeach

                                @endif

                                    

                                </tbody>

                            </table>

                        </div>
                        <div id="pagination">{{{ $product->links() }}}</div>
                    </div>

                    <!-- TABLE WRAPPER -->

                </div>

                <!-- SECTION WRAPPER -->

            </div>

@endsection

@section('js')

<script src="{{ URL::asset('assets/plugins/datatable/jquery.dataTables.min.js') }}"></script>

<script src="{{ URL::asset('assets/plugins/datatable/dataTables.bootstrap4.min.js') }}"></script>

<script src="{{ URL::asset('assets/plugins/datatable/datatable.js') }}"></script>

<script src="{{ URL::asset('assets/plugins/datatable/dataTables.responsive.min.js') }}"></script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

@endsection