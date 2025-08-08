@extends('layouts.admin')

@section('title', 'Admin Dashboard - RikshawBD')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-7xl mx-auto">
        <!-- Welcome Section -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <h1 class="text-2xl font-bold text-gray-800 mb-2">Admin Dashboard</h1>
            <p class="text-gray-600">Welcome back, {{ Auth::user()->name }}! Here's what's happening with RikshawBD today.</p>
        </div>
        
        <!-- System Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">Total Users</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $stats['total_users'] }}</p>
                        <p class="text-xs text-gray-500">
                            @if($stats['new_users_today'] > 0)
                                +{{ $stats['new_users_today'] }} today
                            @endif
                        </p>
                    </div>
                    <div class="bg-blue-100 p-3 rounded-full">
                        <i class="fas fa-users text-blue-600 text-xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">Total Rides</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $stats['total_rides'] }}</p>
                        <p class="text-xs text-gray-500">
                            @if($stats['rides_today'] > 0)
                                {{ $stats['rides_today'] }} today
                            @endif
                        </p>
                    </div>
                    <div class="bg-green-100 p-3 rounded-full">
                        <i class="fas fa-car text-green-600 text-xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">Total Revenue</p>
                        <p class="text-2xl font-bold text-gray-800">৳{{ number_format($stats['total_revenue'], 2) }}</p>
                        <p class="text-xs text-gray-500">
                            @if($stats['revenue_today'] > 0)
                                ৳{{ number_format($stats['revenue_today'], 2) }} today
                            @endif
                        </p>
                    </div>
                    <div class="bg-purple-100 p-3 rounded-full">
                        <i class="fas fa-money-bill-wave text-purple-600 text-xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">Active Drivers</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $stats['active_drivers'] }}</p>
                        <p class="text-xs text-gray-500">
                            {{ $stats['online_drivers'] }} online
                        </p>
                    </div>
                    <div class="bg-yellow-100 p-3 rounded-full">
                        <i class="fas fa-user-tie text-yellow-600 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Charts and Analytics -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <!-- Revenue Chart -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Revenue Overview</h3>
                <div class="space-y-3">
                    @foreach($revenueData as $data)
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">{{ $data['period'] }}</span>
                            <span class="text-sm font-medium">৳{{ number_format($data['revenue'], 2) }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
            
            <!-- User Growth Chart -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">User Growth</h3>
                <div class="space-y-3">
                    @foreach($userGrowthData as $data)
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">{{ $data['period'] }}</span>
                            <span class="text-sm font-medium">{{ $data['users'] }} users</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        
        <!-- Recent Activities -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            <!-- Recent Users -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800">Recent Users</h3>
                </div>
                <div class="divide-y divide-gray-200">
                    @foreach($recentUsers as $user)
                        <div class="p-4 hover:bg-gray-50">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    @if($user->profile_image)
                                        <img class="h-8 w-8 rounded-full" src="{{ asset('storage/' . $user->profile_image) }}" alt="">
                                    @else
                                        <div class="h-8 w-8 rounded-full bg-gray-200 flex items-center justify-center">
                                            <i class="fas fa-user text-gray-400 text-xs"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-gray-900">{{ $user->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $user->created_at->format('M d, Y') }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            
            <!-- Recent Rides -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800">Recent Rides</h3>
                </div>
                <div class="divide-y divide-gray-200">
                    @foreach($recentRides as $ride)
                        <div class="p-4 hover:bg-gray-50">
                            <div class="flex justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-900">#{{ $ride->id }}</p>
                                    <p class="text-xs text-gray-500">{{ $ride->user->name }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-medium">৳{{ number_format($ride->fare, 2) }}</p>
                                    <p class="text-xs text-gray-500">{{ $ride->created_at->format('h:i A') }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            
            <!-- System Alerts -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800">System Alerts</h3>
                </div>
                <div class="divide-y divide-gray-200">
                    @foreach($systemAlerts as $alert)
                        <div class="p-4 hover:bg-gray-50">
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <i class="fas 
                                        @if($alert['type'] == 'warning') fa-exclamation-triangle text-yellow-500
                                        @elseif($alert['type'] == 'error') fa-times-circle text-red-500
                                        @elseif($alert['type'] == 'success') fa-check-circle text-green-500
                                        @else fa-info-circle text-blue-500
                                        @endif text-lg"></i>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm text-gray-900">{{ $alert['message'] }}</p>
                                    <p class="text-xs text-gray-500">{{ $alert['time'] }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Quick Actions</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <a href="{{ route('admin.users') }}" class="flex items-center justify-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition">
                    <i class="fas fa-users text-blue-600 text-xl mr-3"></i>
                    <span class="text-blue-800 font-medium">Manage Users</span>
                </a>
                
                <a href="{{ route('admin.drivers') }}" class="flex items-center justify-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition">
                    <i class="fas fa-user-tie text-green-600 text-xl mr-3"></i>
                    <span class="text-green-800 font-medium">Manage Drivers</span>
                </a>
                
                <a href="{{ route('admin.rides') }}" class="flex items-center justify-center p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition">
                    <i class="fas fa-car text-purple-600 text-xl mr-3"></i>
                    <span class="text-purple-800 font-medium">View Rides</span>
                </a>
                
                <a href="{{ route('admin.reports') }}" class="flex items-center justify-center p-4 bg-yellow-50 rounded-lg hover:bg-yellow-100 transition">
                    <i class="fas fa-chart-bar text-yellow-600 text-xl mr-3"></i>
                    <span class="text-yellow-800 font-medium">View Reports</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection