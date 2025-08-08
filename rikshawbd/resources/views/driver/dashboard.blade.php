@extends('layouts.app')

@section('title', 'Driver Dashboard - RikshawBD')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-6xl mx-auto">
        <!-- Driver Status -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Driver Dashboard</h1>
                    <p class="text-gray-600">Welcome back, {{ $driver->name }}!</p>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="text-right">
                        <p class="text-sm text-gray-600">Current Status</p>
                        <p class="text-lg font-semibold">
                            @if($driver->is_online)
                                <span class="text-green-600">Online</span>
                            @else
                                <span class="text-gray-600">Offline</span>
                            @endif
                        </p>
                    </div>
                    <button onclick="toggleOnlineStatus()" class="px-4 py-2 rounded-md font-medium transition
                        @if($driver->is_online)
                            bg-red-600 text-white hover:bg-red-700
                        @else
                            bg-green-600 text-white hover:bg-green-700
                        @endif">
                        @if($driver->is_online)
                            Go Offline
                        @else
                            Go Online
                        @endif
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Quick Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">Today's Rides</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $stats['today_rides'] }}</p>
                    </div>
                    <div class="bg-blue-100 p-3 rounded-full">
                        <i class="fas fa-car text-blue-600 text-xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">Today's Earnings</p>
                        <p class="text-2xl font-bold text-gray-800">৳{{ number_format($stats['today_earnings'], 2) }}</p>
                    </div>
                    <div class="bg-green-100 p-3 rounded-full">
                        <i class="fas fa-money-bill-wave text-green-600 text-xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">Total Rides</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $stats['total_rides'] }}</p>
                    </div>
                    <div class="bg-purple-100 p-3 rounded-full">
                        <i class="fas fa-chart-line text-purple-600 text-xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">Rating</p>
                        <p class="text-2xl font-bold text-gray-800">
                            @if($driver->average_rating)
                                {{ number_format($driver->average_rating, 1) }}
                                <i class="fas fa-star text-yellow-400 text-sm"></i>
                            @else
                                New
                            @endif
                        </p>
                    </div>
                    <div class="bg-yellow-100 p-3 rounded-full">
                        <i class="fas fa-star text-yellow-600 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Current Ride -->
        @if($currentRide)
            <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Current Ride</h2>
                <div class="border border-yellow-200 rounded-lg p-4 bg-yellow-50">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-600">Pickup Location</p>
                            <p class="font-medium text-gray-800">{{ $currentRide->pickup_location }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Drop Location</p>
                            <p class="font-medium text-gray-800">{{ $currentRide->drop_location }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Customer</p>
                            <p class="font-medium text-gray-800">{{ $currentRide->user->name }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Estimated Fare</p>
                            <p class="font-medium text-gray-800">৳{{ number_format($currentRide->fare, 2) }}</p>
                        </div>
                    </div>
                    <div class="mt-4 flex space-x-3">
                        <button onclick="startRide({{ $currentRide->id }})" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                            Start Ride
                        </button>
                        <button onclick="contactCustomer('{{ $currentRide->user->phone }}')" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                            Contact Customer
                        </button>
                        <button onclick="showRideDetails({{ $currentRide->id }})" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700">
                            View Details
                        </button>
                    </div>
                </div>
            </div>
        @endif
        
        <!-- Ride Requests -->
        @if($rideRequests->count() > 0)
            <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">New Ride Requests</h2>
                <div class="space-y-4">
                    @foreach($rideRequests as $request)
                        <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <p class="text-sm text-gray-600">Pickup</p>
                                    <p class="font-medium text-gray-800">{{ $request->pickup_location }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Drop</p>
                                    <p class="font-medium text-gray-800">{{ $request->drop_location }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Fare</p>
                                    <p class="font-medium text-gray-800">৳{{ number_format($request->fare, 2) }}</p>
                                </div>
                            </div>
                            <div class="mt-4 flex justify-end space-x-3">
                                <button onclick="rejectRide({{ $request->id }})" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                                    Reject
                                </button>
                                <button onclick="acceptRide({{ $request->id }})" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                                    Accept
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
        
        <!-- Recent Rides -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <h2 class="text-lg font-semibold text-gray-800">Recent Rides</h2>
                    <a href="{{ route('driver.rides') }}" class="text-green-600 hover:text-green-700">View All</a>
                </div>
            </div>
            
            @if($recentRides->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Route</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fare</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($recentRides as $ride)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $ride->created_at->format('M d, Y') }}
                                        <div class="text-xs">{{ $ride->created_at->format('h:i A') }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $ride->pickup_location }}</div>
                                        <div class="text-sm text-gray-500">to {{ $ride->drop_location }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $ride->user->name }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                                        ৳{{ number_format($ride->fare, 2) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                            @if($ride->status == 'completed') bg-green-100 text-green-800
                                            @elseif($ride->status == 'cancelled') bg-red-100 text-red-800
                                            @elseif($ride->status == 'ongoing') bg-yellow-100 text-yellow-800
                                            @else bg-blue-100 text-blue-800
                                            @endif">
                                            {{ ucfirst($ride->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <button onclick="showRideDetails({{ $ride->id }})" class="text-green-600 hover:text-green-900">View</button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-12 text-center">
                    <i class="fas fa-car text-gray-400 text-5xl mb-4"></i>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No rides yet</h3>
                    <p class="text-gray-500">Go online to start receiving ride requests.</p>
                </div>
            @endif
        </div>
    </div>
</div>

@section('scripts')
<script>
    function toggleOnlineStatus() {
        fetch('{{ route('driver.toggle-status') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Failed to update status. Please try again.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred. Please try again.');
        });
    }
    
    function acceptRide(rideId) {
        fetch(`/driver/rides/${rideId}/accept`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Failed to accept ride: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while accepting the ride.');
        });
    }
    
    function rejectRide(rideId) {
        if (confirm('Are you sure you want to reject this ride?')) {
            fetch(`/driver/rides/${rideId}/reject`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Failed to reject ride: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while rejecting the ride.');
            });
        }
    }
    
    function startRide(rideId) {
        if (confirm('Are you sure you want to start this ride?')) {
            fetch(`/driver/rides/${rideId}/start`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Failed to start ride: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while starting the ride.');
            });
        }
    }
    
    function contactCustomer(phone) {
        if (confirm(`Call customer at ${phone}?`)) {
            window.location.href = `tel:${phone}`;
        }
    }
    
    function showRideDetails(rideId) {
        window.location.href = `/driver/rides/${rideId}`;
    }
</script>
@endsection