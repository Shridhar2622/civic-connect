@extends('layouts.app')

@section('content')
<!-- Include Leaflet CSS and JS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<div class="card" style="max-width: 800px; margin: 0 auto;">
    <h2 class="mb-4">Report an Issue</h2>
    <form method="POST" action="{{ route('citizen.complaints.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" required placeholder="e.g. Pothole on Main St">
        </div>

        <div class="form-group">
            <label class="form-label">Category</label>
            <select name="category" class="form-control" required>
                <option value="roads">Roads</option>
                <option value="water">Water Supply</option>
                <option value="electricity">Electricity</option>
                <option value="sanitation">Sanitation</option>
            </select>
        </div>

        <div class="form-group">
            <label class="form-label">Location (Address)</label>
            <input type="text" name="address" id="addressInput" class="form-control" required placeholder="Enter full address or landmark">
        </div>
        
        <div class="form-group">
            <label class="form-label">Pin Location on Map (Optional)</label>
            <div id="map" style="height: 300px; width: 100%; border-radius: var(--radius-sm); z-index: 1; border: 2px solid var(--border-color);"></div>
            <input type="hidden" name="latitude" id="latInput">
            <input type="hidden" name="longitude" id="lngInput">
            <p class="text-muted" style="font-size: 0.85rem; margin-top: 0.5rem;">Click on the map to pin the exact location.</p>
        </div>

        <div class="form-group">
            <label class="form-label">Upload Image (Proof)</label>
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>

        <div class="form-group">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4" required placeholder="Describe the issue in detail..."></textarea>
        </div>
        
        <button type="submit" class="btn btn-primary">Submit Complaint</button>
        <a href="{{ route('citizen.dashboard') }}" class="btn btn-primary" style="background: transparent; color: var(--text-main); box-shadow: none;">Cancel</a>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var map = L.map('map').setView([20.5937, 78.9629], 5);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap'
        }).addTo(map);

        var marker;

        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                var lat = position.coords.latitude;
                var lng = position.coords.longitude;
                map.setView([lat, lng], 13);
            });
        }

        map.on('click', function(e) {
            if (marker) {
                map.removeLayer(marker);
            }
            marker = L.marker(e.latlng).addTo(map);
            document.getElementById('latInput').value = e.latlng.lat;
            document.getElementById('lngInput').value = e.latlng.lng;
        });
    });
</script>
@endsection
