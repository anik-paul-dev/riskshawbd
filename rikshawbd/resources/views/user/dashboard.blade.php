@extends('layouts.app')

@section('title', 'Dashboard - RikshawBD')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Quick Stats -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Total Rides</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $totalRides }}</p>
                </div>
                <div class="bg-green-100 p-3 rounded-full">
                    <i class="fas fa-car text-green-600 text-xl"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Wallet Balance</p>
                    <p class="text-2xl font-bold text-gray-800">৳{{ number_format($walletBalance, 2) }}</p>
                </div>
                <div class="bg-blue-100 p-3 rounded-full">
                    <i class="fas fa-wallet text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Points</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $points }}</p>
                </div>
                <div class="bg-yellow-100 p-3 rounded-full">
                    <i class="fas fa-star text-yellow-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="mt-8">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Quick Actions</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="{{ route('user.book-ride') }}" class="bg-green-600 text-white rounded-lg p-6 text-center hover:bg-green-700 transition">
                <i class="fas fa-plus-circle text-3xl mb-2"></i>
                <p class="font-semibold">Book a Ride</p>
            </a>
            
            <a href="{{ route('user.ride-history') }}" class="bg-blue-600 text-white rounded-lg p-6 text-center hover:bg-blue-700 transition">
                <i class="fas fa-history text-3xl mb-2"></i>
                <p class="font-semibold">Ride History</p>
            </a>
            
            <a href="{{ route('user.wallet') }}" class="bg-purple-600 text-white rounded-lg p-6 text-center hover:bg-purple-700 transition">
                <i class="fas fa-credit-card text-3xl mb-2"></i>
                <p class="font-semibold">My Wallet</p>
            </a>
            
            <a href="{{ route('user.emergency') }}" class="bg-red-600 text-white rounded-lg p-6 text-center hover:bg-red-700 transition">
                <i class="fas fa-exclamation-triangle text-3xl mb-2"></i>
                <p class="font-semibold">Emergency</p>
            </a>
        </div>
    </div>
    
    <!-- Recent Rides -->
    <div class="mt-8">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold text-gray-800">Recent Rides</h2>
            <a href="{{ route('user.ride-history') }}" class="text-green-600 hover:text-green-700">View All</a>
        </div>
        
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            @if($recentRides->count() > 0)
                <div class="divide-y divide-gray-200">
                    @foreach($recentRides as $ride)
                        <div class="p-4 hover:bg-gray-50">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="font-semibold text-gray-800">{{ $ride->pickup_location }} to {{ $ride->drop_location }}</p>
                                    <p class="text-sm text-gray-600">{{ $ride->created_at->format('M d, Y h:i A') }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold text-gray-800">৳{{ number_format($ride->fare, 2) }}</p>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        @if($ride->status == 'completed') bg-green-100 text-green-800
                                        @elseif($ride->status == 'cancelled') bg-red-100 text-red-800
                                        @elseif($ride->status == 'ongoing') bg-yellow-100 text-yellow-800
                                        @else bg-blue-100 text-blue-800
                                        @endif">
                                        {{ ucfirst($ride->status) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="p-8 text-center text-gray-500">
                    <i class="fas fa-car text-4xl mb-4"></i>
                    <p>No rides yet. Book your first ride now!</p>
                </div>
            @endif
        </div>
    </div>
    
    <!-- Weather Update -->
    <div class="mt-8">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Weather Update</h2>
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-2xl font-bold text-gray-800">{{ $weather->temperature }}°C</p>
                    <p class="text-gray-600">{{ $weather->description }}</p>
                    <p class="text-sm text-gray-500">Humidity: {{ $weather->humidity }}%</p>
                </div>
                <div class="text-right">
                    <i class="fas {{ $weather->icon }} text-4xl text-blue-500"></i>
                    <p class="text-sm text-gray-500 mt-2">{{ $weather->location }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection