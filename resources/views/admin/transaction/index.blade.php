@extends('layouts.vertical-menu.master')
@section('css')
<link href="{{ URL::asset('assets/plugins/datatable/dataTables.bootstrap4.min.css')}}" rel="stylesheet">
<link href="{{ URL::asset('assets/plugins/select2/select2.min.css')}}" rel="stylesheet">
<style type="text/css">
    .d-flex form {
        margin-right: 10px;
    }
</style>
@endsection
@section('page-header')
{{-- PAGE-HEADER --}}
<div>
    <h1 class="page-title">{{$title}}</h1>
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="#">Transaction</a></li>
        <li class="breadcrumb-item active" aria-current="page">List</li>
    </ol>
</div>
{{-- PAGE-HEADER END --}}
@endsection
@section('content')
<!-- ROW-1 OPEN -->
@if(Auth::user()->roles->first()->title == 'Admin')
<div class="row">
    <div class="col-md-12 col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <div class="paging-section">
                        <div class="d-flex">
                            <form method="get" class="page-number">
                                <select id="pagination" name="paginate" class="form-control select2">
                                    <option value="10" {{ isset($_GET['paginate']) && ($_GET['paginate'] == 10) ? 'selected':''}}>10</option>
                                    <option value="20" {{ isset($_GET['paginate']) && ($_GET['paginate'] == 20) ? 'selected':''}}>20</option>
                                    <option value="30" {{ isset($_GET['paginate']) && ($_GET['paginate'] == 30) ? 'selected':''}}>30</option>
                                    <option value="40" {{ isset($_GET['paginate']) && ($_GET['paginate'] == 40) ? 'selected':''}}>40</option>
                                    @if(isset($_GET['page']))<input type="hidden" name="page" value="{{$_GET['page']}}">@endif
                                    <input type="submit" name="" style="display:none;">
                            </form>
                        </div>
                    </div>
                    <table id="" class="table table-striped table-bordered text-nowrap w-100">
                        <thead>
                            <tr>
                                <th class="wd-15p">ID</th>
                                <th class="wd-15p">User ID</th>
                                <th class="wd-15p">Transaction ID</th>
                                <th class="wd-15p">Plan</th>
                                <th class="wd-15p">Amount</th>
                                <th class="wd-15p">status</th>
                                <th class="wd-15p">date</th>
                                {{-- <th>action</th> --}}
                            </tr>
                        </thead>
                        <tbody>

                            @if(count($order)>0)
                            @foreach($order as $key => $item)
                            <tr>
                                <td> {{ $item->id ?? '' }}</td>
                                <td>#0{{ $item->user_id ?? '' }}</td>
                                <td> {{ $item->tap_payment_id ?? '-'}} </td>
                                <td> {{ $item->planId->business_type ?? ''}} </td>
                                <td> {{ $item->amount ?? ''}} </td>
                                <td> {{ $item->status ?? '' }}</td>
                                <td> {{ $item->created_at ?? '' }}</td>
                            </tr>
                            @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
                <div id="pagination">{{{ $order->links() }}}</div>
            </div>
            <!-- TABLE WRAPPER -->
        </div>
        <!-- SECTION WRAPPER -->
    </div>
</div>
@elseif(Auth::user()->roles->first()->title == 'Vendor')
<div class="row">
    <div class="col-md-12 col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <div class="paging-section">
                        <form method="get">
                            <h6>show</h6>
                            <select id="pagination" name="paginate" class="form-control select2">
                                <option value="10" {{ isset($_GET['paginate']) && ($_GET['paginate'] == 10) ? 'selected':''}}>10</option>
                                <option value="20" {{ isset($_GET['paginate']) && ($_GET['paginate'] == 20) ? 'selected':''}}>20</option>
                                <option value="30" {{ isset($_GET['paginate']) && ($_GET['paginate'] == 30) ? 'selected':''}}>30</option>
                                <option value="40" {{ isset($_GET['paginate']) && ($_GET['paginate'] == 40) ? 'selected':''}}>40</option>
                            </select>
                            @if(isset($_GET['page']))<input type="hidden" name="page" value="{{$_GET['page']}}">@endif
                            <input type="submit" name="" style="display:none;">
                        </form>
                    </div>
                    <table id="" class="table table-striped table-bordered text-nowrap w-100">
                        <thead>
                            <tr>
                                <th class="wd-15p">ID</th>
                                <th class="wd-15p">Transaction ID</th>
                                <th class="wd-15p">Plan ID</th>
                                <th class="wd-15p">Amount</th>
                                <th class="wd-15p">status</th>
                                <th class="wd-15p">date</th>
                                
                            </tr>
                        </thead>
                        <tbody>

                            @if(count($order)>0)
                            @foreach($order as $key => $item)
                            <tr>
                                <td>#0{{ $item->id ?? '' }}</td>
                                <td> {{ $item->tap_payment_id ?? ''}}</td>
                                <td> {{ $item->planId->business_type ?? ''}}</td>
                                <td> {{ $item->amount ?? ''}} </td>
                                <td> {{ $item->status ?? ''}} </td>
                                <td> {{ $item->created_at ?? '' }}</td>

                            </tr>
                            @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
                <div id="pagination">{{{ $order->links() }}}</div>
            </div>
            <!-- TABLE WRAPPER -->
        </div>
        <!-- SECTION WRAPPER -->
    </div>
</div>
@endif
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

        });

        $('#filter-status').on('change', function() {
            $('#filter-submit').submit();
        });
        $(".price").change(function() {
            $('#price-select').submit();
        });
        $("#date-select").change(function() {
            var startDate = document.getElementById("date-select").value;
            var endDate = new Date();

            if ((Date.parse(endDate) < Date.parse(startDate))) {
                alert('You can not select date after Today');
                document.getElementById("date-select").value = "";
                return false;
            }
            $('#datee').submit();
        });
    });
</script>
@endsection