@extends('layouts.app')

@section('title', 'Book Ride - RikshawBD')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Map Section -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h1 class="text-2xl font-bold text-gray-800 mb-6">Book a Ride</h1>
                
                <!-- Map Container -->
                <div id="map" class="w-full h-96 rounded-lg border border-gray-300 mb-6"></div>
                
                <!-- Route Form -->
                <form id="rideForm" action="{{ route('user.ride.store') }}" method="POST">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label for="pickup" class="block text-sm font-medium text-gray-700 mb-1">Pickup Location</label>
                            <input type="text" id="pickup" name="pickup_location" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500" required>
                            <input type="hidden" id="pickup_lat" name="pickup_lat">
                            <input type="hidden" id="pickup_lng" name="pickup_lng">
                        </div>
                        
                        <div>
                            <label for="drop" class="block text-sm font-medium text-gray-700 mb-1">Drop Location</label>
                            <input type="text" id="drop" name="drop_location" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500" required>
                            <input type="hidden" id="drop_lat" name="drop_lat">
                            <input type="hidden" id="drop_lng" name="drop_lng">
                        </div>
                        
                        <div>
                            <label for="vehicle_type" class="block text-sm font-medium text-gray-700 mb-1">Vehicle Type</label>
                            <select id="vehicle_type" name="vehicle_type" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500" required>
                                <option value="">Select Vehicle Type</option>
                                <option value="rikshaw">Rikshaw</option>
                                <option value="auto_rickshaw">Auto Rickshaw</option>
                                <option value="bike">Bike</option>
                                <option value="car">Car</option>
                                <option value="microbus">Microbus</option>
                            </select>
                        </div>
                        
                        <div>
                            <label for="ride_type" class="block text-sm font-medium text-gray-700 mb-1">Ride Type</label>
                            <select id="ride_type" name="ride_type" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500" required>
                                <option value="regular">Regular</option>
                                <option value="shared">Shared</option>
                                <option value="premium">Premium</option>
                            </select>
                        </div>
                        
                        <div>
                            <label for="payment_method" class="block text-sm font-medium text-gray-700 mb-1">Payment Method</label>
                            <select id="payment_method" name="payment_method" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500" required>
                                <option value="cash">Cash</option>
                                <option value="wallet">Wallet</option>
                                <option value="card">Credit/Debit Card</option>
                            </select>
                        </div>
                        
                        <div>
                            <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Additional Notes (Optional)</label>
                            <textarea id="notes" name="notes" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"></textarea>
                        </div>
                        
                        <button type="submit" class="w-full bg-green-600 text-white py-3 px-4 rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 font-semibold">
                            Book Ride
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Fare Estimate Sidebar -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6 sticky top-8">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Fare Estimate</h2>
                
                <div id="fareEstimate" class="space-y-4">
                    <div class="text-center text-gray-500">
                        <i class="fas fa-route text-4xl mb-2"></i>
                        <p>Select pickup and drop locations to see fare estimate</p>
                    </div>
                </div>
                
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <h3 class="font-semibold text-gray-800 mb-2">Estimated Time</h3>
                    <p id="estimatedTime" class="text-gray-600">-- minutes</p>
                </div>
                
                <div class="mt-4">
                    <h3 class="font-semibold text-gray-800 mb-2">Distance</h3>
                    <p id="estimatedDistance" class="text-gray-600">-- km</p>
                </div>
                
                <div class="mt-6">
                    <h3 class="font-semibold text-gray-800 mb-2">Available Drivers Nearby</h3>
                    <div id="nearbyDrivers" class="space-y-2">
                        <div class="flex items-center justify-between p-2 bg-gray-50 rounded">
                            <div class="flex items-center">
                                <i class="fas fa-car text-green-600 mr-2"></i>
                                <span class="text-sm">Auto Rickshaw</span>
                            </div>
                            <span class="text-sm font-semibold">5 nearby</span>
                        </div>
                        <div class="flex items-center justify-between p-2 bg-gray-50 rounded">
                            <div class="flex items-center">
                                <i class="fas fa-motorcycle text-blue-600 mr-2"></i>
                                <span class="text-sm">Bike</span>
                            </div>
                            <span class="text-sm font-semibold">3 nearby</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.key') }}&libraries=places"></script>
<script>
    let map;
    let pickupMarker, dropMarker;
    let directionsService, directionsRenderer;
    
    function initMap() {
        map = new google.maps.Map(document.getElementById('map'), {
            center: { lat: 23.8103, lng: 90.4125 },
            zoom: 13
        });
        
        directionsService = new google.maps.DirectionsService();
        directionsRenderer = new google.maps.DirectionsRenderer();
        directionsRenderer.setMap(map);
        
        // Initialize autocomplete
        const pickupAutocomplete = new google.maps.places.Autocomplete(document.getElementById('pickup'));
        const dropAutocomplete = new google.maps.places.Autocomplete(document.getElementById('drop'));
        
        pickupAutocomplete.bindTo('bounds', map);
        dropAutocomplete.bindTo('bounds', map);
        
        pickupAutocomplete.addListener('place_changed', function() {
            const place = pickupAutocomplete.getPlace();
            if (!place.geometry) {
                return;
            }
            
            document.getElementById('pickup_lat').value = place.geometry.location.lat();
            document.getElementById('pickup_lng').value = place.geometry.location.lng();
            
            if (pickupMarker) {
                pickupMarker.setMap(null);
            }
            
            pickupMarker = new google.maps.Marker({
                position: place.geometry.location,
                map: map,
                title: 'Pickup Location',
                icon: {
                    url: 'http://maps.google.com/mapfiles/ms/icons/green-dot.png'
                }
            });
            
            map.setCenter(place.geometry.location);
            calculateRoute();
        });
        
        dropAutocomplete.addListener('place_changed', function() {
            const place = dropAutocomplete.getPlace();
            if (!place.geometry) {
                return;
            }
            
            document.getElementById('drop_lat').value = place.geometry.location.lat();
            document.getElementById('drop_lng').value = place.geometry.location.lng();
            
            if (dropMarker) {
                dropMarker.setMap(null);
            }
            
            dropMarker = new google.maps.Marker({
                position: place.geometry.location,
                map: map,
                title: 'Drop Location',
                icon: {
                    url: 'http://maps.google.com/mapfiles/ms/icons/red-dot.png'
                }
            });
            
            calculateRoute();
        });
        
        // Update fare estimate when vehicle type changes
        document.getElementById('vehicle_type').addEventListener('change', calculateRoute);
    }
    
    function calculateRoute() {
        const pickupLat = document.getElementById('pickup_lat').value;
        const pickupLng = document.getElementById('pickup_lng').value;
        const dropLat = document.getElementById('drop_lat').value;
        const dropLng = document.getElementById('drop_lng').value;
        
        if (!pickupLat || !pickupLng || !dropLat || !dropLng) {
            return;
        }
        
        const request = {
            origin: { lat: parseFloat(pickupLat), lng: parseFloat(pickupLng) },
            destination: { lat: parseFloat(dropLat), lng: parseFloat(dropLng) },
            travelMode: google.maps.TravelMode.DRIVING
        };
        
        directionsService.route(request, function(result, status) {
            if (status == 'OK') {
                directionsRenderer.setDirections(result);
                
                const route = result.routes[0];
                const leg = route.legs[0];
                
                // Update distance and time
                document.getElementById('estimatedDistance').textContent = (leg.distance.value / 1000).toFixed(2) + ' km';
                document.getElementById('estimatedTime').textContent = Math.round(leg.duration.value / 60) + ' minutes';
                
                // Calculate fare
                const vehicleType = document.getElementById('vehicle_type').value;
                let baseFare = 40;
                let perKmRate = 15;
                
                if (vehicleType === 'bike') {
                    baseFare = 30;
                    perKmRate = 12;
                } else if (vehicleType === 'auto_rickshaw') {
                    baseFare = 40;
                    perKmRate = 15;
                } else if (vehicleType === 'car') {
                    baseFare = 60;
                    perKmRate = 20;
                } else if (vehicleType === 'microbus') {
                    baseFare = 80;
                    perKmRate = 25;
                }
                
                const distance = leg.distance.value / 1000;
                const fare = baseFare + (distance * perKmRate);
                
                // Update fare estimate display
                document.getElementById('fareEstimate').innerHTML = `
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <div class="flex justify-between mb-2">
                            <span class="text-gray-600">Base Fare:</span>
                            <span class="font-semibold">৳${baseFare}</span>
                        </div>
                        <div class="flex justify-between mb-2">
                            <span class="text-gray-600">Distance (${distance.toFixed(2)} km):</span>
                            <span class="font-semibold">৳${(distance * perKmRate).toFixed(2)}</span>
                        </div>
                        <div class="border-t border-gray-200 pt-2 mt-2">
                            <div class="flex justify-between">
                                <span class="font-bold">Total Fare:</span>
                                <span class="font-bold text-green-600">৳${fare.toFixed(2)}</span>
                            </div>
                        </div>
                    </div>
                `;
            }
        });
    }
    
    // Initialize map when page loads
    window.onload = initMap;
</script>
@endpush
@endsection