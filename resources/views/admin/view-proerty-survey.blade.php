<x-admin.layout>
    <x-slot name="title">Kbmc Property Survey</x-slot>
    <x-slot name="heading">Kbmc Property Survey</x-slot>

    <div class="row">
        <div class="col-lg-2">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        @foreach ($surveyproperty as $typeName => $items)
                            <div class="col-auto mb-2">
                                <label class="d-flex align-items-center">
                                    <input type="checkbox" name="property_types[]" value="{{ $typeName }}"
                                        class="me-2 property-checkbox" data-points='@json($items->map(fn($i) => ['lat' => $i->lattitude, 'lng' => $i->longitude]))'>
                                    {{ $typeName }}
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
    let markers = {};

    function initMap() {
        var defaultLocation = {
            lat: 16.7050,
            lng: 74.2433
        };

        map = new google.maps.Map(document.getElementById('map'), {
            zoom: 14,
            center: defaultLocation
        });

        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    var userLocation = {
                        lat: position.coords.latitude,
                        lng: position.coords.longitude
                    };

                    map.setCenter(userLocation);
                    defaultMarker.setMap(null);

                    new google.maps.Marker({
                        position: userLocation,
                        map: map,
                        title: "You are here"
                    });
                },
                function() {
                    console.warn("User denied Geolocation, using default.");
                }
            );
        }

        document.querySelectorAll('.property-checkbox').forEach(cb => {
            cb.addEventListener('change', function() {
                let points = JSON.parse(this.dataset.points);

                if (this.checked) {
                    points.forEach(p => {
                        let marker = new google.maps.Marker({
                            position: {
                                lat: parseFloat(p.lat),
                                lng: parseFloat(p.lng)
                            },
                            map: map,
                            title: this.value
                        });
                        // store marker reference if you want to remove later
                        this.markers = (this.markers || []);
                        this.markers.push(marker);
                    });
                } else {
                    if (this.markers) {
                        this.markers.forEach(m => m.setMap(null));
                    }
                }
            });
        });

    }

    window.onload = initMap;
</script>
