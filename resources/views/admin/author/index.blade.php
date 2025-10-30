@extends('layouts.vertical-menu.master')
@section('css')
<style type="text/css">
    .permission-span{
          max-width: 100%;
    width: 75%;
    text-align: justify;
    line-height: 30px;
    }
</style>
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
                                <li class="breadcrumb-item"><a href="#">Author</a></li>
                                <li class="breadcrumb-item active" aria-current="page">List</li>
                            </ol>
                        </div>
                        <div class="addnew-ele">
                            {{-- <a href="{{ route('dashboard.roles.create') }}" class="btn btn-info-light ">
                            {{$buton_name}}
                            </a> --}}
                            <a href="{{ route('dashboard.author.create') }}" class="btn btn-info-light ">
                                Add New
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
                           
                            @endif
                            
                            
                            @if(Session::has('delete'))
                            <div class="alert alert-danger alert-dismissible fade show "role="alert" {{ Session::get('alert-class', 'alert-success') }}">{{ Session::get('delete') }}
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
                                                   <form method="get" class="page-number"  >
                                                      <select id="pagination" name="paginate"class="form-control select2">

                                                        <option value="10" {{ isset($_GET['paginate']) && ($_GET['paginate'] == 10) ? 'selected':''}}>10</option>

                                                        <option value="20" {{ isset($_GET['paginate']) && ($_GET['paginate'] == 20) ? 'selected':''}}>20</option>

                                                        <option value="30" {{ isset($_GET['paginate']) && ($_GET['paginate'] == 30) ? 'selected':''}}>30</option>

                                                        <option value="40" {{ isset($_GET['paginate']) && ($_GET['paginate'] == 40) ? 'selected':''}}>40</option>

                                                   @if(isset($_GET['page']))<input type="hidden" name="page" value="{{$_GET['page']}}">@endif

                                                   <input type="submit" name="" style="display:none;">

                                               </form>
                                               </div>
                                            <div class="d-flex">
                                              {{-- <a href="{{route('dashboard.export-users')}}"  class="form-control src-btn"><i class="fa fa-download" aria-hidden="true"></i></a> --}}
                                              
                                               <form>

                                                  <div class="search_bar d-flex">  

                                                   <input type="" class="form-control" id="search" name="search" value="{{ (request()->get('search') != null) ? request()->get('search') : ''}}" placeholder="Search"></input>

                                                  <button type="submit" class="form-control src-btn" ><i class="angle fe fe-search"></i></button>

                                                   <a class="form-control src-btn" href="{{ route('dashboard.author.index') }}"><i class="angle fe fe-rotate-ccw"></i></a>

                                              </div>

                                          </form> 
                                      </div>
                                    </div>
                                        {{-- <div class="table-responsive">
                                            <div class="paging-section">
                                           <form method="get" class="page-number"  >
                                                      <select id="pagination" name="paginate"class="form-control select2">
                                                        <option value="10" {{ isset($_GET['paginate']) && ($_GET['paginate'] == 10) ? 'selected':''}}>10</option>
                                                        <option value="20" {{ isset($_GET['paginate']) && ($_GET['paginate'] == 20) ? 'selected':''}}>20</option>
                                                        <option value="30" {{ isset($_GET['paginate']) && ($_GET['paginate'] == 30) ? 'selected':''}}>30</option>
                                                        <option value="50" {{ isset($_GET['paginate']) && ($_GET['paginate'] == 40) ? 'selected':''}}>30</option>
                                                        <option value="10">10</option>
                                                        <option value="20">20</option>
                                                        <option value="30">30</option>
                                                        <option value="50">30</option>
                                                   @if(isset($_GET['page']))<input type="hidden" name="page" value="{{$_GET['page']}}">@endif
                                                  <input type="hidden" name="page" value="">
                                                   <input type="submit" name="" style="display:none;">
                                               </form>
                                                
                                                <div id="pagination"></div>
                                               </div>
                                        </div> --}}

                                            <table id="page-length-option" class="table table-striped table-bordered w-100">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th class="wd-15p">Name</th>
                                                        <th class="wd-15p">Email</th>
                                                        {{-- <th class="wd-15p">Number</th> --}}
                                                        <th class="wd-15p">Roles</th>
                                                        <th class="wd-15p">Category</th>
                                                        {{-- <th class="wd-15p">Banner Profile</th>
                                                        <th class="wd-15p">Profile</th>  --}}
                                                        <th class="wd-15p">Action</th>
                                                    </tr>
                                                </thead>
                                                {{-- <tbody>
                                                {{-- @if(count($roles)>0) --}}
                                                {{-- @php 
                                                dd($users);
                                                @endphp --}}
                                                    @foreach($users as $key => $item)
                                                        <tr>
                                                            <td>{{ $item->id ?? '' }}</td>
                                                            {{-- <td>{{ $item->title ?? '' }}</td> --}}
                                                            <td>{{ $item->name ?? '' }}</td>
                                                            <td>{{ $item->email ?? '' }}</td>
                                                            <td>  
                                                                @foreach($item->roles as $key => $item1)

                                                                <span class="badge badge-info">{{ $item1->title }}</span>
    
                                                            @endforeach
                                                        </td>
                                                           
                                                            <td>  
                                                                
                                                                @foreach($item->category as $key => $item1)

                                                                <span class="badge badge-info">{{ $item1->title }},</span>
    
                                                            @endforeach 
                                                            
                                                        </td>
                                                          
                                                            {{-- <td><img src="{{url('public\user-profile').'/'.$item->profile_image}}" alt="" style="height:50px"></td>
                                                            <td><img src="{{url('public\user-profile').'/'.$item->profile_image }}" alt="" style="height:50px"></td> --}}
                                                            {{-- <td>{{ $item->phone ?? '' }}</td> --}}
                                                            {{-- <td> {{ $item->description ?? '' }}</td>
                                                            <td>{{ $item->profile_image ?? '' }}</td> --}}
                                                            {{-- <td><img src="{{url('profile_image').'/'.$item->profile_image}}" alt="" style="height:50px"></td> --}}
                                                            
                                                            


                                                            {{-- <td class="permission-span">
                                                            @foreach($item->permissions as $key => $item1)
                                                                <span class="badge badge-info">{{ $item1->title }}</span>
                                                            @endforeach
                                                            </td> --}}
                                                            <td>
                                                               
                                                                 {{-- @can('role_edit')
                                                                 <a class="btn btn-sm btn-secondary" href="{{ route('dashboard.roles.edit', $item->id) }}"><i class="fa fa-edit"></i> </a>
                                                                 @endcan--}}

                                                                 <a class="btn btn-sm btn-secondary" href="{{ route('dashboard.author.edit', $item->id) }}"><i class="fa fa-edit"></i> </a>
                                                                    <form action="{{ route('dashboard.author.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Are you sure');" style="display: inline-block;">
                                                                        <input type="hidden" name="_method" value="DELETE">
                                                                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                                                        <button type="submit" class="btn btn-sm btn-danger" value=""><i class="fa fa-trash"></i></button>
                                                                    </form>
                                                                
                                                                
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                {{-- @endif --}}
                                                </tbody> 
                                            </table>
                                        </div>
                                         {{-- <div id="pagination">{{{ $roles->links() }}}</div> --}}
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
    console.log( $form);
  });
});
</script>
@endsection
 