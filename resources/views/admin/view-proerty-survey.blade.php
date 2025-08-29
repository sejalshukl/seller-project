<x-admin.layout>
    <x-slot name="title">Kbmc Property Survey</x-slot>
    <x-slot name="heading">Kbmc Property Survey</x-slot>

    <div class="row">
        <div class="col-lg-2">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        @foreach ($surveyproperty as $index => $type)
                            <div class="col-auto mb-2">
                                <label class="d-flex align-items-center">
                                    <input type="checkbox" name="property_types[]" value="{{ $type->id }}"
                                        class="me-2 property-checkbox" data-lat="{{ $type->lattitude }}"
                                        data-lng="{{ $type->longitude }}">
                                    {{ $type->malmata_types }}
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-10">
            <div class="card">
                <div class="card-body">
                    <div id="map" style="height:500px; width:100%;"></div>
                </div>
            </div>
        </div>
    </div>
</x-admin.layout>

<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDzqdZhscvYnKvd1Zb9Sh6sLwf_mAL3Z2Y"></script>
<script>
    let map;
    let markers = {}; // store markers by property ID

    function initMap() {
        var defaultLocation = {
            lat: 16.7050,
            lng: 74.2433
        };

        map = new google.maps.Map(document.getElementById('map'), {
            zoom: 14,
            center: defaultLocation
        });

        // Checkbox events
        document.querySelectorAll('.property-checkbox').forEach(cb => {
            cb.addEventListener('change', function() {
                let lat = parseFloat(this.dataset.lat);
                let lng = parseFloat(this.dataset.lng);
                let id = this.value; // property id

                if (this.checked) {
                    // Add marker if checked
                    let newMarker = new google.maps.Marker({
                        position: {
                            lat: lat,
                            lng: lng
                        },
                        map: map,
                        title: this.nextSibling.textContent.trim()
                    });

                    markers[id] = newMarker;
                    map.setCenter({
                        lat: lat,
                        lng: lng
                    });
                } else {
                    // Remove marker if unchecked
                    if (markers[id]) {
                        markers[id].setMap(null);
                        delete markers[id];
                    }
                }
            });
        });
    }

    window.onload = initMap;
</script>
