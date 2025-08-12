 {{-- <script>
function getLocation() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            async function (position) {
                const lat = position.coords.latitude;
                const lon = position.coords.longitude;

                document.getElementById('lattitude').value = lat;
                document.getElementById('longitude').value = lon;

                // Reverse geocode using OpenStreetMap Nominatim
                const response = await fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lon}&format=json`);
                const data = await response.json();

                const area = data.address.city || data.address.town || data.address.village || data.address.state || "Unknown Area";
                document.getElementById('location_name').value = area;
            },
            function (error) {
                switch (error.code) {
                    case error.PERMISSION_DENIED:
                        alert("Location permission denied.");
                        break;
                    case error.POSITION_UNAVAILABLE:
                        alert("Location unavailable.");
                        break;
                    case error.TIMEOUT:
                        alert("Location request timed out.");
                        break;
                    default:
                        alert("An unknown error occurred.");
                        break;
                }
            }
        );
    } else {
        alert("Geolocation is not supported by your browser.");
    }
}
</script> --}}
 {{-- <script>
    window.addEventListener('DOMContentLoaded',calculateArea);

    document.getElementById('length').addEventListener('input',calculateArea);
    document.getElementById('breadth').addEventListener('input',calculateArea);

    function calculateArea(){
          let length = parseFloat(document.getElementById('length').value) || 0;
          let breadth = parseFloat(document.getElementById('breadth').value) || 0;

          let area = length * breadth;

          document.getElementById('area').value = area.toFixed(2);
    }
</script> --}}
