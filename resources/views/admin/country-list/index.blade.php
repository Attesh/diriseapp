@extends('layouts.vertical-menu.master')
@section('css')
<link href="{{ URL::asset('assets/plugins/datatable/dataTables.bootstrap4.min.css')}}" rel="stylesheet">
<link href="{{ URL::asset('assets/plugins/select2/select2.min.css')}}" rel="stylesheet">
@endsection
@section('page-header')
<!-- PAGE-HEADER -->
<div class="phead">
    <div class="ptitle">
        <h1 class="page-title">{{$title}}</h1>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">{{$title}}</a></li>
            <li class="breadcrumb-item active" aria-current="page">List</li>
        </ol>
    </div>
    <div class="addnew-ele">
        <a href="{{ route('dashboard.country-list-add') }}" class="btn btn-info-light ">Add New</a>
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
                        <form method="get" class="page-number">
                            <select id="pagination" name="paginate" class="form-control select2">
                                <option value="10" {{ isset($_GET['paginate']) && ($_GET['paginate'] == 10) ? 'selected':''}}>10</option>
                                <option value="20" {{ isset($_GET['paginate']) && ($_GET['paginate'] == 20) ? 'selected':''}}>20</option>
                                <option value="30" {{ isset($_GET['paginate']) && ($_GET['paginate'] == 30) ? 'selected':''}}>30</option>
                                <option value="50" {{ isset($_GET['paginate']) && ($_GET['paginate'] == 40) ? 'selected':''}}>30</option>
                                @if(isset($_GET['page']))<input type="hidden" name="page" value="{{$_GET['page']}}">@endif
                                <input type="submit" name="" style="display:none;">
                        </form>
                        <form>
                            <div class="search_bar d-flex">
                                <input type="" class="form-control" id="search" name="search" value="{{ (request()->get('search') != null) ? request()->get('search') : ''}}" placeholder="Search"></input>
                                <button type="submit" class="form-control src-btn"><i class="angle fe fe-search"></i></button>
                            </div>
                        </form>
                    </div>
                    <table id="" class="table table-striped table-bordered text-nowrap w-100">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th class="wd-15p">Name</th>
                                <th class="wd-15p">Url</th>
                                <th class="wd-15p">Icon</th>
                                <th class="wd-15p">State/Province</th>
                                <th class="wd-15p">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(isset($coutries) && count($coutries)>0)
                            @foreach($coutries as $key => $item)
                            <tr>
                                <td>{{ $item->id ?? '' }}</td>
                                <td>{{ $item->name ?? '' }}</td>
                                <td>{{ $item->url ?? '' }}</td>
                                <td>@if(isset($item->icon)) <img src="{{$item->icon}}" width="35">@endif</td>
                                <td><a class="btn btn-sm btn-secondary-light" href="{{url('dashboard/states-list')}}/{{$item->id}}">View List</a></td>
                                <td>
                                    @can('coupon_edit')
                                    <a class="btn btn-sm btn-secondary" href="{{ route('dashboard.country-list-edit', $item->id) }}"><i class="fa fa-edit"></i> </a>
                                    @endcan
                                    @can('coupon_delete')
                                    <form action="{{ route('dashboard.country-list-delete', $item->id) }}" method="POST" onsubmit="return confirm('Are you sure');" style="display: inline-block;">

                                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                        <button type="submit" class="btn btn-sm btn-danger" value=""><i class="fa fa-trash"></i></button>
                                    </form>
                                    @endcan
                                </td>
                            </tr>
                            @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
                <div id="pagination"></div>
            </div>
            <!-- TABLE WRAPPER -->
        </div>
        <!-- SECTION WRAPPER -->
    </div>
</div>
<!-- ROW-1 CLOSED -->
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
            console.log($form);
        });
    });
</script>
@endsection