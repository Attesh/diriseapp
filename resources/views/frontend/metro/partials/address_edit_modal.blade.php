<form class="form-default" role="form" action="{{ route('addresses.update', $address_data->id) }}" method="POST">
    @csrf
    <div class="p-3">
        <!-- Address -->
        <div class="row">
            <div class="col-md-2">
                <label>{{ translate('Address')}}<span class="text-danger">*</span></label>
            </div>
            <div class="col-md-10">
                <textarea id="eplaceName" class="form-control mb-3 rounded-0" placeholder="{{ translate('Your Address')}}" rows="2" name="address" required>{{ $address_data->address }}</textarea>
            </div>
        </div>

        <!-- Phone -->
        <div class="row">
            <div class="col-md-2">
                <label>{{ translate('Phone')}}<span class="text-danger">*</span></label>
            </div>
            <div class="col-md-10">
                <input type="text" class="form-control mb-3 rounded-0" placeholder="{{ translate('+965')}}" value="{{ $address_data->phone }}" name="phone" value="" required>
            </div>
        </div>

        <div class="bg-soft-info p-2">
            <strong>Note: </strong>
            <ul>
                <li>To autofill the address, please go to the map below.</li>
                <li><b>Desktop:</b> Single click your desired location, address wil be auto filled.</li>
                <li><b>Mobile:</b> Double click your desired location, address wil be auto filled.</li>
            </ul>
        </div>

        <!-- Country -->
        <div class="row d-none">
            <div class="col-md-2">
                <label>{{ translate('Country')}}</label>
            </div>
            <div class="col-md-10">
                <div class="mb-3">
                <input type="text" id="ecountryname" value="{{ $address_data->country->name ?? '' }}" class="form-control aiz-selectpicker rounded-0" data-live-search="true" data-placeholder="{{ translate('Select your country')}}" name="country_id">

                </div>
            </div>
        </div>

        <!-- State -->
        <div class="row d-none">
            <div class="col-md-2">
                <label>{{ translate('State')}}</label>
            </div>
            <div class="col-md-10">
            <input type="text" id="estatename" value="{{ $address_data->state->name ?? '' }}" class="form-control mb-3 aiz-selectpicker rounded-0" name="state_id"  data-live-search="true">

            </div>
        </div>

        <!-- City -->
        <div class="row d-none">
            <div class="col-md-2">
                <label>{{ translate('City')}}</label>
            </div>
            <div class="col-md-10">
            <input type="text" id="ecityname" value="{{ $address_data->city->name ?? ''}}" class="form-control mb-3 aiz-selectpicker rounded-0" data-live-search="true" name="city_id">

            </div>
        </div>

        <!-- Postal code -->
        <div class="row d-none">
            <div class="col-md-2">
                <label>{{ translate('Postal code')}}</label>
            </div>
            <div class="col-md-10">
                <input type="text" id="epostalcode" class="form-control mb-3 rounded-0" placeholder="{{ translate('Your Postal Code')}}" value="{{ $address_data->postal_code ?? '' }}" name="postal_code" value="">
            </div>
        </div>

        @if (get_setting('google_map') == 1)
            <!-- Google Map -->
            <div class="row mt-3 mb-3">
                <input id="edit_searchInput" class="controls" type="text" placeholder="Enter a location">
                <div id="edit_map"></div>
                <ul id="geoData">
                    <li style="display: none;">Full Address: <span id="location"></span></li>
                    <li style="display: none;">Postal Code: <span id="postal_code"></span></li>
                    <li style="display: none;">Country: <span id="country"></span></li>
                    <li style="display: none;">Latitude: <span id="lat"></span></li>
                    <li style="display: none;">Longitude: <span id="lon"></span></li>
                </ul>
            </div>
            <!-- Longitude -->
            <div class="row">
               <!-- <div class="col-md-2" id="">
                    <label for="exampleInputuname">{{ translate('Longitude')}}</label>
                </div>-->
                <div class="col-md-10" id="">
                    <input type="hidden" class="form-control mb-3 rounded-0" id="edit_longitude" name="longitude" value="{{ $address_data->longitude ?? '' }}" readonly="">
                </div>
            </div>
            <!-- Latitude -->
           <!-- <div class="row">
                <div class="col-md-2" id="">
                    <label for="exampleInputuname">{{ translate('Latitude')}}</label>
                </div> -->
                <div class="col-md-10" id="">
                    <input type="hidden" class="form-control mb-3 rounded-0" id="edit_latitude" name="latitude" value="{{ $address_data->latitude ?? '' }}" readonly="">
                </div>
            </div>
        @endif

        <!-- Save button -->
        <div class="form-group text-right">
            <button type="submit" class="btn btn-primary rounded-0 w-150px">{{translate('Save')}}</button>
        </div>

    </div>
</form>
