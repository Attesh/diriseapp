@extends('layouts.vertical-menu.master')

@section('css')

<link href="{{ URL::asset('assets/plugins/summernote/summernote-bs4.css')}}" rel="stylesheet">

<link href="{{ URL::asset('assets/plugins/wysiwyag/richtext.css')}}" rel="stylesheet">

<style> .note-placeholder {

    display: none !important;

}
.alert.alert-danger,.alert-success {

    font-size: 14px;
    padding: 8px;
    margin: 21px 21px 0px 21px;
}
</style>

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

                                    @if(Session::has('error'))
                                        <div class="alert alert-danger">
                                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                                            {{ Session::get('error')}}
                                        </div>
                                    @elseif(Session::has('success'))
                                      <div class="alert alert-success">
                                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                                            {{ Session::get('success')}}
                                      </div>
                                    @endif

                                <form  method="post" action="{{route('dashboard.store-city')}}" enctype="multipart/form-data">

                                    @csrf

                                    <div class="card-body">

                                        <div class="row">

                                            <input type="hidden" name="id" value="{{ isset($blogcat) ? $blogcat->id : '' }}">

                                              <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="form-label">Country</label>
                                                      <select  id="country" name="country" class="form-control">
                                                          <option value="">Select Country</option>
                                                          @foreach ($countries as $country)
                                                          <option value="{{$country->id}}"{{(isset($data['country']) && $data['country']== $country->id)? 'selected' :''}}>
                                                              {{$country->name}}
                                                          </option>
                                                          @endforeach
                                                     </select>
                                                </div>
                                              </div>

                                            <div class="col-md-6">

                                                <div class="form-group">

                                                    <label class="form-label">State</label>
                                                   <select id="state" name="state" class="form-control">
                                                      
                                                    </select>

                                                </div>

                                            </div>

                                             <div class="col-md-6">

                                                <div class="form-group">

                                                    <label class="form-label">City</label>

                                                    <input type="text" class="form-control" name="city" placeholder="City" value="" required>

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

<script type="text/javascript">
      $(document).ready(function () {
            $('#country').on('change', function () {
                var idCountry = this.value;
                $("#state").html('');
                $.ajax({
                    url: "{{url('dashboard/fetch-states')}}",
                    type: "POST",
                    data: {
                        country_id: idCountry,
                        _token: '{{csrf_token()}}'
                    },
                    dataType: 'json',
                    success: function (result) {
                        $('#state').html('<option value="">Select State</option>');
                        $.each(result.states, function (key, value) {
                            $("#state").append('<option value="' + value
                                .state_id + '">' + value.state_name + '</option>');
                        });
                        $('#city').html('<option value="">Select City</option>');

                    }
                });

            });

            $('#state').on('change', function () {
                var idState = this.value;
                $("#city").html('');
                $.ajax({
                    url: "{{url('dashboard/fetch-cities')}}",
                    type: "POST",
                    data: {
                        state_id: idState,
                        _token: '{{csrf_token()}}'
                    },
                    dataType: 'json',
                    success: function (res) {
                        $('#city').html('<option value="">Select City</option>');
                        $.each(res.cities, function (key, value) {
                            $("#city").append('<option value="' + value
                                .city_id + '">' + value.city_name + '</option>');
                        });
                    }
                });
            });
        });
</script>


@endsection

