<div class="p-3">

    <div class="row mb-5">
        <div class="col-md-12">
            <div class="bg-soft-info p-2">
                {{ translate('If you have already used the same mail address or phone number before, please ') }}
                <a href="javascript:void(0);" data-toggle="modal" data-target="#login_modal" class="fw-700 animate-underline-primary">{{ translate('Login') }}</a>
                {{ translate(' first to continue') }}
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-2 mt-md-2">
            <label>{{ translate('Name')}}<span class="text-danger">*</span></label>
        </div>
        <div class="col-md-10">
            <input class="form-control mb-3 rounded-0" placeholder="{{ translate('Your Name')}}" rows="2" name="name" required></input>
        </div>
    </div>

    <!-- Phone -->
    <div class="row mb-3">
        <div class="col-md-2 mt-md-2">
            <label>{{ translate('Phone')}}<span class="text-danger">*</span></label>
        </div>
        <div class="col-md-10">
            <input type="tel" id="phone-code" class="form-control rounded-0" placeholder="" name="phone" autocomplete="off" required>
            <input type="hidden" name="country_code" value="">
        </div>
    </div>

    <!-- Address -->
    <div class="row">
        <div class="col-md-2 mt-md-2">
            <label>{{ translate('Address')}}<span class="text-danger">*</span></label>
        </div>
        <div class="col-md-10">
            <textarea id="placeName" class="form-control mb-3 rounded-0" placeholder="{{ translate('Your Address')}}" rows="2" name="address" required></textarea>
            {{-- <div class="bg-soft-info p-2">
                <strong>Note: </strong>
                <ul>
                    <li>To autofill the address, please go to the map below.</li>
                    <li><b>Desktop:</b> Single click your desired location, address wil be auto filled.</li>
                    <li><b>Mobile:</b> Double click your desired location, address wil be auto filled.</li>
                </ul>
            </div> --}}
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-2 mt-md-2">
            <label>{{ translate('Account')}}</label>
        </div>
        <div class="col-md-10">

            <p class="mt-2">{{ translate('Would you like to create an account to receive email notifications and access your order history?') }}</p>

            <label>
                <input type="radio" name="createUser" value="yes" onchange="toggleEmailInput()">
                {{ translate('Yes') }}
            </label>

            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

            <label>
                <input type="radio" name="createUser" value="no" onchange="toggleEmailInput()" checked>
                {{ translate('No') }}
            </label>

            <div id="emailInputContainer">
                <input type="email" onblur="validateEmail()" class="form-control rounded-0" placeholder="Your Email" name="email" id="emailInput">
            </div>
            <p id="validationResult"></p>

        </div>
    </div>

    <!-- Country -->
    <div class="row d-none">
        <div class="col-md-2 mt-md-2">
            <label>{{ translate('Country')}}</label>
        </div>
        <div class="col-md-10">
            <div class="mb-3">
                <input type="text" id="countryname" class="form-control aiz-selectpicker rounded-0" data-live-search="true" data-placeholder="{{ translate('Select your country') }}" name="country_id">
            </div>
        </div>
    </div>

    <!-- State -->
    <div class="row d-none">
        <div class="col-md-2 mt-md-2">
            <label>{{ translate('State')}}</label>
        </div>
        <div class="col-md-10">
            <input type="text" id="statename" class="form-control mb-3 aiz-selectpicker rounded-0" data-live-search="true" name="state_id">
        </div>
    </div>

    <!-- City -->
    <div class="row d-none">
        <div class="col-md-2 mt-md-2">
            <label>{{ translate('City')}}</label>
        </div>
        <div class="col-md-10">
            <input type="text" id="cityname" class="form-control mb-3 aiz-selectpicker rounded-0" data-live-search="true" name="city_id">
        </div>
    </div>

    <!-- Postal code -->
    <div class="row d-none">
        <div class="col-md-2 mt-md-2">
            <label>{{ translate('Postal code')}}</label>
        </div>
        <div class="col-md-10">
            <input type="text" class="form-control mb-3 rounded-0" placeholder="{{ translate('Your Postal Code')}}" name="postal_code" id="postalcode" value="">
        </div>
    </div>

    {{-- @if (get_setting('google_map') == 1)
        <!-- Google Map -->
        <div class="row mt-3 mb-3">
            <input id="searchInput" class="controls" type="text" placeholder="{{translate('Enter a location')}}">
            <div id="map"></div>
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
            <div class="col-md-2" id="">
               <!-- <label for="exampleInputuname">{{ translate('Longitude')}}</label> -->
            </div>
            <div class="col-md-10" id="">
                <input type="hidden" class="form-control mb-3 rounded-0" id="longitude" name="longitude">
            </div>
        </div>
        <!-- Latitude -->
        <div class="row">
            <div class="col-md-2" id="">
                <!--<label for="exampleInputuname">{{ translate('Latitude')}}</label> -->
            </div>
            <div class="col-md-10" id="">
                <input type="hidden" class="form-control mb-3 rounded-0" id="latitude" name="latitude">
            </div>
        </div>
    @endif --}}

</div>

@section('script')
    <script type="text/javascript">

        function validateEmail() {

            var email = $("input[name='email']").val();
            var emailValid = email && email.trim() !== "" && /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);

            if(emailValid){
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{route('validate-email')}}",
                    type: 'POST',
                    data: {
                        email : email,
                    },
                    success: function (response) {
                        if(response ==  1){
                            $('#login_modal').modal();
                            $('#completeOrder').prop('disabled', true);
                            $('#validationResult').html('<br><span class="text-danger">You already have an account with this email. Please Login first.</span>');
                            AIZ.plugins.notify('warning', '{{ translate('You already have an account with this email. Please Login first.') }}');
                        }
                        else{
                            $('#completeOrder').prop('disabled', false);
                            $('#validationResult').html('<br><span class="text-success mt-2 mb-3">Congrats 🎉, you can proceed with this email.</span>');
                        }
                    }
                });
            }
        }

        var isPhoneShown = true,
            countryData = window.intlTelInputGlobals.getCountryData(),
            input = document.querySelector("#phone-code");

        for (var i = 0; i < countryData.length; i++) {
            var country = countryData[i];
            if (country.iso2 == 'bd') {
                country.dialCode = '88';
            }
        }

        var iti = intlTelInput(input, {
            separateDialCode: true,
            utilsScript: "{{ static_asset('assets/js/intlTelutils.js') }}?1590403638580",
            onlyCountries: @php
                echo json_encode(
                    \App\Models\Country::where('status', 1)
                        ->pluck('code')
                        ->toArray(),
                );
            @endphp,
            initialCountry: "kw",
            customPlaceholder: function(selectedCountryPlaceholder, selectedCountryData) {
                if (selectedCountryData.iso2 == 'bd') {
                    return "01xxxxxxxxx";
                }
                return selectedCountryPlaceholder;
            }
        });

        var country = iti.getSelectedCountryData();
        $('input[name=country_code]').val(country.dialCode);

        input.addEventListener("countrychange", function(e) {
            // var currentMask = e.currentTarget.placeholder;

            var country = iti.getSelectedCountryData();
            $('input[name=country_code]').val(country.dialCode);

        });

    </script>

    <script>
        function toggleEmailInput() {
            const emailInputContainer = document.getElementById('emailInputContainer');
            const emailInput = document.getElementById('emailInput');
            const isYes = document.querySelector('input[name="createUser"]:checked').value === 'yes';

            if (isYes) {
                emailInputContainer.style.display = 'block';
                emailInput.setAttribute('required', 'required');
            } else {
                emailInputContainer.style.display = 'none';
                emailInput.removeAttribute('required');
                emailInput.value = '';
            }
        }

        // Initial check
        window.onload = toggleEmailInput;
    </script>


    @if (get_setting('google_map') == 1)
        @include('frontend.'.get_setting('homepage_select').'.partials.google_map')
    @endif


@endsection
