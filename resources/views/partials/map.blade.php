@if(isset($complaint->location['lat']) && isset($complaint->location['lng']))
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <div class="mt-4">
        <p><strong>Map View:</strong></p>
        <div id="map-view" style="height: 250px; width: 100%; border-radius: var(--radius-sm); z-index: 1; border: 2px solid var(--border-color);"></div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var lat = {{ $complaint->location['lat'] }};
            var lng = {{ $complaint->location['lng'] }};
            var map = L.map('map-view').setView([lat, lng], 15);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '© OpenStreetMap'
            }).addTo(map);
            L.marker([lat, lng]).addTo(map);
        });
    </script>
@endif
