@extends('layouts.vertical-menu.master')
@section('css')
< type="text/css">
    .permission-span {
        max-width: 100%;
        width: 75%;
        text-align: justify;
        line-height: 30px;
    }
</style>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

<link href="{{ URL::asset('assets/plugins/datatable/dataTables.bootstrap4.min.css')}}" rel="stylesheet">
<link href="{{ URL::asset('assets/plugins/select2/select2.min.css')}}" rel="stylesheet">
@endsection
@section('page-header')
<!-- PAGE-HEADER -->
<div class="phead">
    <div class="ptitle">
        {{-- <h1 class="page-title">{{$title}}</h1> --}}
        <h1 class="page-title"></h1>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Vendor</a></li>
            <li class="breadcrumb-item active" aria-current="page">List</li>
        </ol>
    </div>


</div>
<!-- PAGE-HEADER END -->
@endsection
@section('content')

<div class="modal fade" id="vendorModel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Vendor reject</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ url('dashboard/vendor-reject') }}">
                    @csrf
                    <div class="form-group">
                        <label for="message-text" class="col-form-label">Description</label>
                        <textarea class="form-control" id="message-text" name="description"></textarea>
                        <input type="hidden" name="user_id" value="" id="vendorID">
                    </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn buttons">Submit</button>
            </div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="vendorBatchModel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Vendor Batch Reject</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ url('dashboard/vendor-batch-reject') }}">
                    @csrf
                    <div class="form-group">
                        <label for="message-text" class="col-form-label">Description</label>
                        <textarea class="form-control" id="message-text" name="description"></textarea>
                        <input type="hidden" name="user_id" value="" id="vendorBatchID">
                    </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn buttons">Submit</button>
            </div>
            </form>
        </div>
    </div>
</div>


@if(Session::has('sussus'))
    <div class="alert alert-success alert-dismissible fade show " role="alert" {{ Session::get('alert-class', 'alert-success') }}">{{ Session::get('sussus') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>

@endif


@if(Session::has('delete'))
    <div class="alert alert-danger alert-dismissible fade show " role="alert" {{ Session::get('alert-class', 'alert-success') }}">{{ Session::get('delete') }}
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

                                    <option value="10" {{ isset($_GET['paginate']) && ($_GET['paginate'] == 10) ? 'selected' : ''}}>10</option>

                                    <option value="20" {{ isset($_GET['paginate']) && ($_GET['paginate'] == 20) ? 'selected' : ''}}>20</option>

                                    <option value="30" {{ isset($_GET['paginate']) && ($_GET['paginate'] == 30) ? 'selected' : ''}}>30</option>

                                    <option value="40" {{ isset($_GET['paginate']) && ($_GET['paginate'] == 40) ? 'selected' : ''}}>40</option>

                                    @if(isset($_GET['page']))<input type="hidden" name="page"
                                    value="{{$_GET['page']}}">@endif

                                    <input type="submit" name="" style="display:none;">

                            </form>
                        </div>
                        <div class="d-flex">
                            <form method="get" class="d-flex">
                                <select id="filter-status" name="vendor_publish_status"
                                    class="form-control ml-1 select2">
                                    <option value="">Select Status</option>
                                    <option value="pending" {{ (request()->get('vendor_publish_status') == 'pending') ? 'selected' : '' }}>Pending</option>
                                    <option value="approved" {{ (request()->get('vendor_publish_status') == 'approved') ? 'selected' : '' }}>Approved</option>
                                    <option value="rejected" {{ (request()->get('vendor_publish_status') == 'rejected') ? 'selected' : '' }}>Rejected</option>
                                </select>
                                <input type="" class="form-control ml-1" id="search" name="search"
                                    value="{{ (request()->get('search') != null) ? request()->get('search') : ''}}"
                                    placeholder="Search"></input>
                                <button type="submit" class="form-control ml-1 buttons">Submit</button>
                                {{-- <button type="submit" class="form-control src-btn"><i
                                        class="angle fe fe-search"></i></button> --}}
                                <a class="form-control src-btn" href="{{ route('dashboard.vendor.index') }}"><i
                                        class="angle fe fe-rotate-ccw"></i></a>
                            </form>
                        </div>
                    </div>

                    <table id="vendor-table" class="table table-striped table-bordered w-100">
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Store Name</th>
                                <th>Owner Name</th>
                                <th>Email</th>
                                <th>Phone No.</th>
                                <th>Status</th>
                                <th>Category</th>
                                <th>Address</th>
                                <th>Store Address</th>
                                <th>Registration Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $item)
                                <tr>
                                    <td>{{ $item->id ?? '' }}</td>
                                    <td>{{ $item->store_name }}</td>
                                    <td>{{ $item->name ?? $item->first_name }}</td>
                                    <td>{{ $item->email ?? '' }}</td>
                                    <td>{{ $item->phone_country_code . '' . $item->phone ?? '-' }}</td>
                                    <td>
                                        @if($item->vendor_publish_status == 'pending')
                                            <span class="tag tag-blue">Pending</span>
                                        @elseif($item->vendor_publish_status == 'approved')
                                            <span class="tag tag-azure">Approved</span>
                                        @elseif($item->vendor_publish_status == 'rejected')
                                            <span class="tag tag-indigo">Rejected</span>
                                        @endif
                                    </td>
                                    <td>{{ $item->vendor_type ?? '' }}</td>
                                    <td>{{ $item->vendor_profile->home_address ?? '' }}</td>
                                    <td>{{ $item->store_address ?? '' }}</td>
                                    <td>{{ $item->created_at ?? '' }}</td>
                                    <td>
                                        <a class="btn btn-sm buttons"
                                            href="{{ route('dashboard.vendor.show', $item->id) }}"><i
                                                class="fa fa-eye"></i></a>
                                        <a class="btn btn-sm buttons"
                                            href="{{ route('dashboard.vendor.edit', $item->id) }}"><i
                                                class="fa fa-edit"></i></a>
                                        <form action="{{ route('dashboard.vendor.destroy', $item->id) }}" method="POST"
                                            onsubmit="return confirm('Are you sure');" style="display: inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"><i
                                                    class="fa fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
                <div id="pagination">{{{ $users->links() }}}</div>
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
<script>

    function rejectVendor(id) {
        $('#vendorID').val(id);
        if (id != '') {
            $('#vendorModel').modal('show');
        }

    }
    function rejectBatch(id) {
        $('#vendorBatchID').val(id);
        if (id != '') {
            $('#vendorBatchModel').modal('show');
        }

    }
</script>
<script src="{{ URL::asset('assets/plugins/datatable/jquery.dataTables.min.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/datatable/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/datatable/datatable.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/datatable/dataTables.responsive.min.js') }}"></script>

<!-- jQuery Library -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
    $(document).ready(function () {
        $('#vendor-table').DataTable({
            "paging": true,
            "lengthChange": true,
            "searching": false,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": true,
            "pageLength": 10, // Default pagination length
            "lengthMenu": [10, 20, 30, 40], // Custom pagination options
            "language": {
                "search": "Filter records:",
                "paginate": {
                    "next": "Next",
                    "previous": "Previous"
                }
            }
        });
    });
</script>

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