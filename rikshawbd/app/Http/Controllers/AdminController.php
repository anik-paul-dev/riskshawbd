<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Ride;
use App\Models\Vehicle;
use App\Models\Business;
use App\Models\Payment;
use App\Models\Review;
use App\Models\Emergency;
use App\Models\WeatherAlert;
use App\Models\Directory;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminController extends Controller
{
    /**
     * Display the admin dashboard.
     *
     * @return \Illuminate\View\View
     */
    public function dashboard()
    {
        // Statistics
        $totalUsers = User::count();
        $totalRides = Ride::count();
        $totalVehicles = Vehicle::count();
        $totalBusinesses = Business::count();
        $totalRevenue = Payment::where('status', 'completed')->sum('amount');
        
        // Recent activities
        $recentRides = Ride::with('user', 'driver')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
            
        $recentUsers = User::orderBy('created_at', 'desc')
            ->take(5)
            ->get();
            
        // Monthly statistics for charts
        $monthlyRides = Ride::select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                DB::raw('count(*) as count')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->take(12)
            ->get();
            
        $monthlyRevenue = Payment::select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                DB::raw('sum(amount) as total')
            )
            ->where('status', 'completed')
            ->groupBy('month')
            ->orderBy('month')
            ->take(12)
            ->get();
            
        // Top drivers by earnings
        $topDrivers = User::where('role', 'driver')
            ->withCount('rides as completed_rides')
            ->withSum('payments as earnings', 'amount')
            ->orderBy('completed_rides', 'desc')
            ->take(5)
            ->get();
            
        return view('admin.dashboard', compact(
            'totalUsers', 'totalRides', 'totalVehicles', 'totalBusinesses', 'totalRevenue',
            'recentRides', 'recentUsers', 'monthlyRides', 'monthlyRevenue', 'topDrivers'
        ));
    }
    
    /**
     * Display all users.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function users(Request $request)
    {
        $users = User::when($request->role, function($query, $role) {
                return $query->where('role', $role);
            })
            ->when($request->status, function($query, $status) {
                return $query->where('status', $status);
            })
            ->when($request->search, function($query, $search) {
                return $query->where(function($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                      ->orWhere('email', 'like', '%' . $search . '%')
                      ->orWhere('phone', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);
            
        return view('admin.users', compact('users'));
    }
    
    /**
     * Update user status.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateUserStatus(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $validated = $request->validate([
            'status' => 'required|in:active,suspended,banned',
        ]);
        
        $user->update($validated);
        
        return back()->with('success', 'User status updated successfully!');
    }
    
    /**
     * Display all rides.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function rides(Request $request)
    {
        $rides = Ride::with('user', 'driver', 'vehicle')
            ->when($request->status, function($query, $status) {
                return $query->where('status', $status);
            })
            ->when($request->vehicle_type, function($query, $type) {
                return $query->where('vehicle_type', $type);
            })
            ->when($request->date_from, function($query, $date) {
                return $query->whereDate('created_at', '>=', $date);
            })
            ->when($request->date_to, function($query, $date) {
                return $query->whereDate('created_at', '<=', $date);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);
            
        return view('admin.rides', compact('rides'));
    }
    
    /**
     * Display all vehicles.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function vehicles(Request $request)
    {
        $vehicles = Vehicle::with('driver')
            ->when($request->type, function($query, $type) {
                return $query->where('type', $type);
            })
            ->when($request->is_active, function($query, $active) {
                return $query->where('is_active', $active === 'true');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);
            
        return view('admin.vehicles', compact('vehicles'));
    }
    
    /**
     * Display all payments.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function payments(Request $request)
    {
        $payments = Payment::with('ride.user', 'ride.driver')
            ->when($request->status, function($query, $status) {
                return $query->where('status', $status);
            })
            ->when($request->payment_method, function($query, $method) {
                return $query->where('payment_method', $method);
            })
            ->when($request->date_from, function($query, $date) {
                return $query->whereDate('created_at', '>=', $date);
            })
            ->when($request->date_to, function($query, $date) {
                return $query->whereDate('created_at', '<=', $date);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);
            
        return view('admin.payments', compact('payments'));
    }
    
    /**
     * Display all businesses.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function businesses(Request $request)
    {
        $businesses = Business::with('user')
            ->when($request->status, function($query, $status) {
                return $query->where('status', $status);
            })
            ->when($request->type, function($query, $type) {
                return $query->where('type', $type);
            })
            ->when($request->search, function($query, $search) {
                return $query->where(function($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                      ->orWhere('email', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);
            
        return view('admin.businesses', compact('businesses'));
    }
    
    /**
     * Update business status.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateBusinessStatus(Request $request, $id)
    {
        $business = Business::findOrFail($id);
        
        $validated = $request->validate([
            'status' => 'required|in:pending,approved,rejected,suspended',
        ]);
        
        $business->update($validated);
        
        return back()->with('success', 'Business status updated successfully!');
    }
    
    /**
     * Display reports.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function reports(Request $request)
    {
        $reportType = $request->type ?? 'revenue';
        $period = $request->period ?? 'monthly';
        
        $data = [];
        $labels = [];
        
        if ($reportType === 'revenue') {
            if ($period === 'daily') {
                $data = Payment::select(
                        DB::raw('DATE(created_at) as date'),
                        DB::raw('sum(amount) as total')
                    )
                    ->where('status', 'completed')
                    ->where('created_at', '>=', Carbon::now()->subDays(30))
                    ->groupBy('date')
                    ->orderBy('date')
                    ->get();
                    
                $labels = $data->pluck('date');
                $data = $data->pluck('total');
            } elseif ($period === 'monthly') {
                $data = Payment::select(
                        DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                        DB::raw('sum(amount) as total')
                    )
                    ->where('status', 'completed')
                    ->where('created_at', '>=', Carbon::now()->subMonths(12))
                    ->groupBy('month')
                    ->orderBy('month')
                    ->get();
                    
                $labels = $data->pluck('month');
                $data = $data->pluck('total');
            }
        } elseif ($reportType === 'rides') {
            if ($period === 'daily') {
                $data = Ride::select(
                        DB::raw('DATE(created_at) as date'),
                        DB::raw('count(*) as count')
                    )
                    ->where('created_at', '>=', Carbon::now()->subDays(30))
                    ->groupBy('date')
                    ->orderBy('date')
                    ->get();
                    
                $labels = $data->pluck('date');
                $data = $data->pluck('count');
            } elseif ($period === 'monthly') {
                $data = Ride::select(
                        DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                        DB::raw('count(*) as count')
                    )
                    ->where('created_at', '>=', Carbon::now()->subMonths(12))
                    ->groupBy('month')
                    ->orderBy('month')
                    ->get();
                    
                $labels = $data->pluck('month');
                $data = $data->pluck('count');
            }
        }
        
        return view('admin.reports', compact('data', 'labels', 'reportType', 'period'));
    }
    
    /**
     * Display settings.
     *
     * @return \Illuminate\View\View
     */
    public function settings()
    {
        return view('admin.settings');
    }
    
    /**
     * Update settings.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'site_name' => 'required|string|max:255',
            'site_email' => 'required|email|max:255',
            'site_phone' => 'required|string|max:20',
            'site_address' => 'required|string|max:255',
            'currency' => 'required|string|max:3',
            'base_fare' => 'required|numeric|min:0',
            'per_km_rate' => 'required|numeric|min:0',
            'commission_rate' => 'required|numeric|min:0|max:100',
        ]);
        
        // In a real application, you would save these to a settings table or config file
        // For now, we'll just flash a success message
        
        return back()->with('success', 'Settings updated successfully!');
    }
}