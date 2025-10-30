@extends('layouts.vertical-menu.master')

@section('css')

<link href="{{ URL::asset('assets/plugins/datatable/dataTables.bootstrap4.min.css')}}" rel="stylesheet">

<link href="{{ URL::asset('assets/plugins/select2/select2.min.css')}}" rel="stylesheet">

@endsection

@section('page-header')

<div class="phead">
    <div class="ptitle">
        <h1 class="page-title">{{$title}}</h1>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">User</a></li>
            <li class="breadcrumb-item active" aria-current="page">List</li>
        </ol>
    </div>
</div>

@endsection
@section('content')

@if(Session::has('sussus'))
<div class="alert alert-success alert-dismissible fade show " role="alert" {{
    Session::get('alert-class', 'alert-success' ) }}">{{ Session::get('sussus') }}
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>

@endif
@if(Session::has('delete'))
<div class="alert alert-danger alert-dismissible fade show " role="alert" {{ Session::get('alert-class', 'alert-success'
    ) }}>{{ Session::get('delete') }}
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
@endif
<div class="row">
    <div class="col-md-12 col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <div class="paging-section">
                        <div class="d-flex">
                            <form method="get" class="page-number">
                                <select id="pagination" name="paginate" class="form-control select2">
                                    <option value="10" {{ isset($_GET['paginate']) && ($_GET['paginate']==10)
                                        ? 'selected' : '' }}>10</option>
                                    <option value="20" {{ isset($_GET['paginate']) && ($_GET['paginate']==20)
                                        ? 'selected' : '' }}>20</option>
                                    <option value="30" {{ isset($_GET['paginate']) && ($_GET['paginate']==30)
                                        ? 'selected' : '' }}>30</option>
                                    <option value="40" {{ isset($_GET['paginate']) && ($_GET['paginate']==40)
                                        ? 'selected' : '' }}>40</option>
                                    @if(isset($_GET['page']))<input type="hidden" name="page"
                                        value="{{$_GET['page']}}">@endif
                                    <input type="submit" name="" style="display:none;">
                            </form>
                        </div>
                        <div class="d-flex">
                            <a href="{{route('dashboard.export-users')}}" class="form-control src-btn"><i
                                    class="fa fa-download" aria-hidden="true"></i></a>
                            <form>
                                <div class="search_bar d-flex">
                                    <input type="" class="form-control" id="search" name="search"
                                        value="{{ (request()->get('search') != null) ? request()->get('search') : ''}}"
                                        placeholder="Search"></input>
                                    <button type="submit" class="form-control src-btn"><i
                                            class="angle fe fe-search"></i></button>
                                    <a class="form-control src-btn" href="{{ route('dashboard.users.index') }}"><i
                                            class="angle fe fe-rotate-ccw"></i></a>
                                </div>
                            </form>
                        </div>
                    </div>
                    <table id="" class="table table-striped table-bordered text-nowrap w-100">
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th class="wd-15p">Name</th>
                                <th class="wd-15p">Email</th>
                                <th class="wd-15p">Roles</th>
                                <th class="wd-15p">Status</th>
                                <th class="wd-15p">Address</th>
                                <th class="wd-15p">Registration Date</th>
                                <th class="wd-15p">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $key => $item)
                            <tr>
                                <td>{{ $item->id ?? '' }}</td>
                                <td>{{ $item->first_name ?? $item->last_name }}</td>
                                <td>{{ $item->email ?? '' }}</td>
                                <td>
                                    @foreach($item->roles as $key => $item1)
                                    <span class="badge badge-info">{{ $item1->title }}</span>
                                    @endforeach
                                </td>
                                <td>
                                    @if($item->block == 0)
                                    <span class=" tag tag-blue">Active</span>
                                    @else
                                    <span class=" tag tag-red">Blocked</span>
                                    @endif
                                </td>
                                <td>{{ $item->address ?? '' }}</td>
                                <td>{{ $item->created_at ?? '' }}</td>

                                <td>

                                    @can('permission_edit')
                                    <!-- Edit Button -->
                                    <a class="btn btn-sm btn-secondary"
                                        href="{{ route('dashboard.users.edit', $item->id) }}">
                                        <i class="fa fa-edit"></i>
                                    </a>

                                    <!-- Check if the user is blocked or not -->
                                    @if($item->block == 0)
                                    <!-- Block button (if user is active) -->
                                    <a class="btn btn-sm btn-warning"
                                        href="{{ route('dashboard.user-block', $item->id) }}" title="Block User">
                                        <i class="fa fa-ban"></i>
                                    </a>
                                    @else
                                    <!-- Unblock button (if user is blocked) -->
                                    <a class="btn btn-sm btn-success"
                                        href="{{ route('dashboard.user-block', $item->id) }}" title="Unblock User">
                                        <i class="fa fa-ban"></i>
                                    </a>
                                    @endif

                                    @endcan

                                    @can('permission_delete')
                                    <form action="{{ route('dashboard.users.destroy', $item->id) }}" method="POST"
                                        onsubmit="return confirm('Are you sure?');" style="display: inline-block;">
                                        @method('DELETE')
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                    @endcan
                                </td>
                            </tr>
                            @empty

                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div id="pagination">{{{ $users->links() }}}</div>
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
    $(document).ready(function () {

        $('#pagination').on('change', function () {

            var $form = $(this).closest('form');

            //$form.submit();

            $form.find('input[type=submit]').click();

            console.log($form);

        });

    });

</script>

@endsection