@section('content')
<div class="content-wrapper">
    <div class="form-group">
        <label class="mt-2"> Store Timing </label>
           @if(isset($data) && (count($data->vendor_availability)>0))
                @foreach($data->vendor_availability as $value)
                    <input type="hidden" name="vendor_available_id[]" value="{{ $value->id }}">
                    <div class="row">
                        <div class="form-group col-md-3">
                            <div class="form-check">
                                <label class="form-check-label text-muted">
                                    <input class="form-check-input " type="checkbox" name="weekday[{{$value->week_day}}]" {{ $value->status == 1 ? 'checked' : '' }} value="1"> {{ $week_arr[$value->week_day] }}
                                </label>
                            </div>
                        </div>

                        <div class="form-group col-md-3">
                            <input type="time" name="start_time[{{$value->week_day}}]" class="form-control" value="{{ $value->start_time }}">
                        </div>

                        <div class="form-group col-md-3">
                            <input type="time" name="end_time[{{$value->week_day}}]" class="form-control" value="{{ $value->end_time }}">
                        </div>
                    </div>
                @endforeach
            @else
                @for($i=1; $i<=7; $i++)
                    <div class="row">
                        <div class="form-group col-md-3">
                            <div class="form-check">
                                <label class="form-check-label text-muted">
                                    <input class="form-check-input " type="checkbox" name="weekday[{{$i}}]" {{ old('weekday[$i]') ? 'checked' : '' }} value="1"> {{ $week_arr[$i] }}
                                </label>
                            </div>
                        </div>

                        <div class="form-group col-md-3">
                            <input type="time" name="start_time[{{$i}}]" class="form-control" value="09:00">
                        </div>

                        <div class="form-group col-md-3">
                            <input type="time" name="end_time[{{$i}}]" class="form-control" value="17:00">
                        </div>
                    </div>
                @endfor
            @endif
    </div>
</div>
@endsection