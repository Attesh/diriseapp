<script>
   let default_longtitude = '';
    let default_latitude = '';
    @if (get_setting('google_map_longtitude') != '' && get_setting('google_map_longtitude') != '')
        default_longtitude = {{ get_setting('google_map_longtitude') }};
        default_latitude = {{ get_setting('google_map_latitude') }};
    @endif

    function initialize(lat = -33.8688, lang = 151.2195, id_format = '') {
        var long = lang;
        var lat = lat;
        if (default_longtitude != '' && default_latitude != '') {
            long = default_longtitude;
            lat = default_latitude;
        }

        var map = new google.maps.Map(document.getElementById(id_format + 'map'), {
            center: {
                lat: lat,
                lng: long
            },
            zoom: 13
        });

        var myLatlng = new google.maps.LatLng(lat, long);

        var input = document.getElementById(id_format + 'searchInput');
        //                console.log(input);
        map.controls[google.maps.ControlPosition.TOP_LEFT].push(input);

        var autocomplete = new google.maps.places.Autocomplete(input);

        autocomplete.bindTo('bounds', map);

        var infowindow = new google.maps.InfoWindow();
        var marker = new google.maps.Marker({
            map: map,
            position: myLatlng,
            anchorPoint: new google.maps.Point(0, -29),
            draggable: true,
        });
        // Handle place selection from autocomplete
        autocomplete.addListener('place_changed', function () {
            infowindow.close();
            marker.setVisible(false);
            var place = autocomplete.getPlace();

            if (!place.geometry) {
                window.alert("No location details available");
                return;
            }

            map.setCenter(place.geometry.location);
            map.setZoom(15);
            marker.setPosition(place.geometry.location);
            marker.setVisible(true);

            document.getElementById('latitude').value = place.geometry.location.lat();
            document.getElementById('longitude').value = place.geometry.location.lng();
            fillAddressFields(place.address_components);
            getPlaceName(place.geometry.location.lat(), place.geometry.location.lng()); // Get place name
        });

        // Handle marker drag event
// Handle click event on the map
google.maps.event.addListener(map, 'click', function(event) {
    var clickedLat = event.latLng.lat();
    var clickedLng = event.latLng.lng();

    // Move marker to clicked location
    marker.setPosition(event.latLng);

    // Update hidden fields with new lat/lng
    document.getElementById('latitude').value = clickedLat;
    document.getElementById('longitude').value = clickedLng;

    // Get address details for the new location
    getAddressFromCoordinates(clickedLat, clickedLng);
    getPlaceDetails(clickedLat, clickedLng);

    editgetPlaceDetails(clickedLat, clickedLng);
});

        // *** Geolocation Integration ***
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                function (position) {
                    const userLat = position.coords.latitude;
                    const userLng = position.coords.longitude;

                    map.setCenter({ lat: userLat, lng: userLng });
                    marker.setPosition({ lat: userLat, lng: userLng });

                    getAddressFromCoordinates(userLat, userLng);
                    getPlaceDetails(userLat, userLng); // Get place name from user's location
                },
                function (error) {
                    console.error("Geolocation error:", error);
                    //alert("Could not get your location. Default location set.");
                },
                {
                    enableHighAccuracy: false,
                    timeout: 5000,
                    maximumAge: 0
                }
            );
        } else {
            console.log("Geolocation is not supported by this browser.");
            alert("Geolocation is not supported by your browser. Default location set.");
        }
    }

    function getAddressFromCoordinates(lat, lng) {
        var geocoder = new google.maps.Geocoder();
        geocoder.geocode({ 'location': { lat: lat, lng: lng } }, function (results, status) {
            if (status === 'OK' && results[0]) {
                fillAddressFields(results[0].address_components);
            } else {
                console.log('Geocoder failed due to: ' + status);
            }
        });
    }


    function getPlaceDetails(lat, lng) {
    var geocoder = new google.maps.Geocoder();
    geocoder.geocode({ location: { lat: lat, lng: lng } }, function (results, status) {
        if (status === "OK" && results.length > 0) {
            let placeName = "";
            let city = "";
            let state = "";
            let country = "";
            let postalCode = "";

            // Loop through results to find a real place name
            for (let i = 0; i < results.length; i++) {
                let result = results[i];

                if (result.types.includes("establishment") || result.types.includes("point_of_interest")) {
                    placeName = result.formatted_address;
                    break;
                }
            }

            // Fallback to a formatted address if no place name is found
            if (!placeName) {
                placeName = results[0].formatted_address;
            }

            // **Avoid Plus Codes** (e.g., "XGFQ+4H8")
            if (placeName.includes("+")) {
                placeName = results[0].formatted_address; // Use first proper address
            }

            // Extract city, state, and country from address components
            results[0].address_components.forEach((component) => {
                if (component.types.includes("locality")) {
                    city = component.long_name; // City name
                }
                if (component.types.includes("administrative_area_level_1")) {
                    state = component.long_name; // State name
                }
                if (component.types.includes("country")) {
                    country = component.long_name; // Country name
                }
                if (component.types.includes("postal_code")) {
                    postalCode = component.long_name; // Country name
                }
            });

            // Remove state and country from placeName if they exist
            if (placeName.includes(state)) {
                placeName = placeName.replace(state, '').trim();
            }
            if (placeName.includes(country)) {
                placeName = placeName.replace(country, '').trim();
            }
            

            // Fill input fields
            document.getElementById("placeName").value = placeName;
            document.getElementById("cityname").value = city;
            document.getElementById("statename").value = state;
            document.getElementById("countryname").value = country;
            document.getElementById('postalcode').value = postalCode;
            

        // Make AJAX request on country change

        }
    });
}

function editgetPlaceDetails(lat, lng) {
    var geocoder = new google.maps.Geocoder();
    geocoder.geocode({ location: { lat: lat, lng: lng } }, function (results, status) {
        if (status === "OK" && results.length > 0) {
            let placeName = "";
            let city = "";
            let state = "";
            let country = "";
            let postalCode = "";

            // Loop through results to find a real place name
            for (let i = 0; i < results.length; i++) {
                let result = results[i];

                if (result.types.includes("establishment") || result.types.includes("point_of_interest")) {
                    placeName = result.formatted_address;
                    break;
                }
            }

            // Fallback to a formatted address if no place name is found
            if (!placeName) {
                placeName = results[0].formatted_address;
            }

            // **Avoid Plus Codes** (e.g., "XGFQ+4H8")
            if (placeName.includes("+")) {
                placeName = results[0].formatted_address; // Use first proper address
            }

            // Extract city, state, and country from address components
            results[0].address_components.forEach((component) => {
                if (component.types.includes("locality")) {
                    city = component.long_name; // City name
                }
                if (component.types.includes("administrative_area_level_1")) {
                    state = component.long_name; // State name
                }
                if (component.types.includes("country")) {
                    country = component.long_name; // Country name
                }
                if (component.types.includes("postal_code")) {
                    postalCode = component.long_name; // Country name
                }
            });

            // Remove state and country from placeName if they exist
            if (placeName.includes(state)) {
                placeName = placeName.replace(state, '').trim();
            }
            if (placeName.includes(country)) {
                placeName = placeName.replace(country, '').trim();
            }
            

            // Fill input fields

            document.getElementById("eplaceName").value = placeName;
            document.getElementById("ecityname").value = city;
            document.getElementById("estatename").value = state;
            document.getElementById("ecountryname").value = country;
            document.getElementById('epostalcode').value = postalCode;
            
        // Make AJAX request on country change

        }
    });
}

    function fillAddressFields(addressComponents) {
       

    }
</script>
<script
    src="https://maps.googleapis.com/maps/api/js?key={{ env('MAP_API_KEY') }}&libraries=places&language=en&callback=initialize"
    async defer></script>