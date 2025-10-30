@extends('layouts.vertical-menu.master')
@section('css')
<link href="{{ URL::asset('assets/plugins/datatable/dataTables.bootstrap4.min.css')}}" rel="stylesheet">
<link href="{{ URL::asset('assets/plugins/select2/select2.min.css')}}" rel="stylesheet">
@endsection
@section('page-header')
                        <!-- PAGE-HEADER -->
                        <div class="phead">
                        <div class="ptitle">
                            <h1 class="page-title">Terms & Conditions</h1>
                            <ol class="breadcrumb">
                                {{-- <li class="breadcrumb-item"><a href="#">Page</a></li> --}}
                                {{-- <li class="breadcrumb-item active" aria-current="page">List</li> --}}
                            </ol>
                        </div>
                        {{-- <div class="addnew-ele">
                                <a href="{{ route('dashboard.pages.create') }}" class="btn btn-info-light ">
                                    {{$buton_name}}
                                </a>
                            </div>

                    </div> --}}

                            <div>
                                
                            </div>
                        
                        <!-- PAGE-HEADER END -->
@endsection

@section('content')
    <div class="container">
        {!! $data->content ??'' !!}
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
    });
</script>
@endsection

