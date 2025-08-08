@extends('layouts.app')

@section('title', 'Business Dashboard - RikshawBD')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-6xl mx-auto">
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Business Dashboard</h1>
                    <p class="text-gray-600">Welcome back, {{ $business->name }}!</p>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="text-right">
                        <p class="text-sm text-gray-600">Account Status</p>
                        <p class="text-lg font-semibold">
                            @if($business->is_active)
                                <span class="text-green-600">Active</span>
                            @else
                                <span class="text-gray-600">Inactive</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quick Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">Total Orders</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $stats['total_orders'] }}</p>
                    </div>
                    <div class="bg-blue-100 p-3 rounded-full">
                        <i class="fas fa-shopping-cart text-blue-600 text-xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">Active Logistics</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $stats['active_logistics'] }}</p>
                    </div>
                    <div class="bg-green-100 p-3 rounded-full">
                        <i class="fas fa-truck text-green-600 text-xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">Monthly Revenue</p>
                        <p class="text-2xl font-bold text-gray-800">৳{{ number_format($stats['monthly_revenue'], 2) }}</p>
                    </div>
                    <div class="bg-purple-100 p-3 rounded-full">
                        <i class="fas fa-chart-line text-purple-600 text-xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">Inventory Items</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $stats['inventory_items'] }}</p>
                    </div>
                    <div class="bg-yellow-100 p-3 rounded-full">
                        <i class="fas fa-boxes text-yellow-600 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <a href="{{ route('business.logistics') }}" class="bg-white rounded-lg shadow-md p-6 text-center hover:shadow-lg transition">
                <i class="fas fa-truck text-green-600 text-3xl mb-3"></i>
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Logistics</h3>
                <p class="text-gray-600 text-sm">Manage your logistics services</p>
            </a>
            
            <a href="{{ route('business.inventory') }}" class="bg-white rounded-lg shadow-md p-6 text-center hover:shadow-lg transition">
                <i class="fas fa-boxes text-blue-600 text-3xl mb-3"></i>
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Inventory</h3>
                <p class="text-gray-600 text-sm">Track your inventory items</p>
            </a>
            
            <a href="{{ route('business.orders') }}" class="bg-white rounded-lg shadow-md p-6 text-center hover:shadow-lg transition">
                <i class="fas fa-shopping-bag text-purple-600 text-3xl mb-3"></i>
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Orders</h3>
                <p class="text-gray-600 text-sm">View and manage orders</p>
            </a>
            
            <a href="{{ route('business.create-logistics') }}" class="bg-white rounded-lg shadow-md p-6 text-center hover:shadow-lg transition">
                <i class="fas fa-plus-circle text-orange-600 text-3xl mb-3"></i>
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Add Service</h3>
                <p class="text-gray-600 text-sm">Create new logistics service</p>
            </a>
        </div>
        
        <!-- Recent Orders -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center">
                        <h2 class="text-lg font-semibold text-gray-800">Recent Orders</h2>
                        <a href="{{ route('business.orders') }}" class="text-green-600 hover:text-green-700 text-sm">View All</a>
                    </div>
                </div>
                
                @if($recentOrders->count() > 0)
                    <div class="divide-y divide-gray-200">
                        @foreach($recentOrders as $order)
                            <div class="p-4 hover:bg-gray-50">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <p class="font-medium text-gray-800">#{{ $order->id }}</p>
                                        <p class="text-sm text-gray-600">{{ $order->customer_name }}</p>
                                        <p class="text-xs text-gray-500">{{ $order->created_at->format('M d, Y h:i A') }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-semibold text-gray-800">৳{{ number_format($order->total_amount, 2) }}</p>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                            @if($order->status == 'completed') bg-green-100 text-green-800
                                            @elseif($order->status == 'cancelled') bg-red-100 text-red-800
                                            @elseif($order->status == 'processing') bg-yellow-100 text-yellow-800
                                            @else bg-blue-100 text-blue-800
                                            @endif">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="p-8 text-center text-gray-500">
                        <i class="fas fa-shopping-cart text-3xl mb-3"></i>
                        <p>No orders yet</p>
                    </div>
                @endif
            </div>
            
            <!-- Active Logistics -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center">
                        <h2 class="text-lg font-semibold text-gray-800">Active Logistics</h2>
                        <a href="{{ route('business.logistics') }}" class="text-green-600 hover:text-green-700 text-sm">View All</a>
                    </div>
                </div>
                
                @if($activeLogistics->count() > 0)
                    <div class="divide-y divide-gray-200">
                        @foreach($activeLogistics as $logistics)
                            <div class="p-4 hover:bg-gray-50">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <p class="font-medium text-gray-800">{{ $logistics->name }}</p>
                                        <p class="text-sm text-gray-600">{{ $logistics->type }}</p>
                                        <p class="text-xs text-gray-500">{{ $logistics->vehicle_type }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-semibold text-gray-800">৳{{ number_format($logistics->price_per_km, 2) }}/km</p>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            Active
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="p-8 text-center text-gray-500">
                        <i class="fas fa-truck text-3xl mb-3"></i>
                        <p>No active logistics services</p>
                    </div>
                @endif
            </div>
        </div>
        
        <!-- Revenue Chart -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Revenue Overview</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <h3 class="text-md font-medium text-gray-700 mb-3">Last 7 Days</h3>
                    <div class="space-y-2">
                        @foreach($last7DaysRevenue as $day)
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">{{ $day['date'] }}</span>
                                <span class="text-sm font-medium">৳{{ number_format($day['revenue'], 2) }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div>
                    <h3 class="text-md font-medium text-gray-700 mb-3">Monthly Comparison</h3>
                    <div class="space-y-2">
                        @foreach($monthlyRevenue as $month)
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">{{ $month['month'] }}</span>
                                <span class="text-sm font-medium">৳{{ number_format($month['revenue'], 2) }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div>
                    <h3 class="text-md font-medium text-gray-700 mb-3">Top Services</h3>
                    <div class="space-y-2">
                        @foreach($topServices as $service)
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">{{ $service['name'] }}</span>
                                <span class="text-sm font-medium">{{ $service['count'] }} orders</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection