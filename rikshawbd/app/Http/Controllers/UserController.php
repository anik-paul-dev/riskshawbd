<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Ride;
use App\Models\Wallet;
use App\Models\WeatherAlert;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Display the user dashboard.
     *
     * @return \Illuminate\View\View
     */
    public function dashboard()
    {
        $user = Auth::user();
        $totalRides = Ride::where('user_id', $user->id)->count();
        $walletBalance = Wallet::where('user_id', $user->id)->first()->balance ?? 0;
        $points = $user->points ?? 0;
        $recentRides = Ride::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
        
        // Get weather data
        $weather = WeatherAlert::where('location', 'like', '%' . $user->city . '%')
            ->orderBy('created_at', 'desc')
            ->first() ?? (object)[
                'temperature' => 28,
                'description' => 'Partly Cloudy',
                'humidity' => 65,
                'icon' => 'fa-cloud-sun',
                'location' => $user->city ?? 'Dhaka'
            ];
        
        return view('user.dashboard', compact('totalRides', 'walletBalance', 'points', 'recentRides', 'weather'));
    }
    
    /**
     * Show the book ride form.
     *
     * @return \Illuminate\View\View
     */
    public function showBookRide()
    {
        return view('user.book-ride');
    }
    
    /**
     * Store a new ride request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storeRide(Request $request)
    {
        $validated = $request->validate([
            'pickup_location' => 'required|string|max:255',
            'pickup_lat' => 'required|numeric',
            'pickup_lng' => 'required|numeric',
            'drop_location' => 'required|string|max:255',
            'drop_lat' => 'required|numeric',
            'drop_lng' => 'required|numeric',
            'vehicle_type' => 'required|string',
            'ride_type' => 'required|string',
            'payment_method' => 'required|string',
            'notes' => 'nullable|string',
        ]);
        
        $ride = Ride::create([
            'user_id' => Auth::id(),
            'pickup_location' => $validated['pickup_location'],
            'pickup_lat' => $validated['pickup_lat'],
            'pickup_lng' => $validated['pickup_lng'],
            'drop_location' => $validated['drop_location'],
            'drop_lat' => $validated['drop_lat'],
            'drop_lng' => $validated['drop_lng'],
            'vehicle_type' => $validated['vehicle_type'],
            'ride_type' => $validated['ride_type'],
            'payment_method' => $validated['payment_method'],
            'notes' => $validated['notes'] ?? null,
            'status' => 'pending',
            'fare' => $this->calculateFare($validated['vehicle_type'], $validated['pickup_lat'], $validated['pickup_lng'], $validated['drop_lat'], $validated['drop_lng']),
        ]);
        
        return redirect()->route('user.ride-history')->with('success', 'Ride booked successfully!');
    }
    
    /**
     * Display user's ride history.
     *
     * @return \Illuminate\View\View
     */
    public function rideHistory()
    {
        $rides = Ride::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        return view('user.ride-history', compact('rides'));
    }
    
    /**
     * Display user's wallet.
     *
     * @return \Illuminate\View\View
     */
    public function wallet()
    {
        $wallet = Wallet::firstOrCreate(['user_id' => Auth::id()], ['balance' => 0]);
        $transactions = $wallet->transactions()->orderBy('created_at', 'desc')->paginate(10);
        
        return view('user.wallet', compact('wallet', 'transactions'));
    }
    
    /**
     * Display user's profile.
     *
     * @return \Illuminate\View\View
     */
    public function profile()
    {
        $user = Auth::user();
        return view('user.profile', compact('user'));
    }
    
    /**
     * Update user's profile.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
        ]);
        
        Auth::user()->update($validated);
        
        return back()->with('success', 'Profile updated successfully!');
    }
    
    /**
     * Display emergency contacts.
     *
     * @return \Illuminate\View\View
     */
    public function emergency()
    {
        return view('user.emergency');
    }
    
    /**
     * Calculate ride fare based on distance and vehicle type.
     *
     * @param  string  $vehicleType
     * @param  float  $pickupLat
     * @param  float  $pickupLng
     * @param  float  $dropLat
     * @param  float  $dropLng
     * @return float
     */
    private function calculateFare($vehicleType, $pickupLat, $pickupLng, $dropLat, $dropLng)
    {
        // Simple distance calculation (you can use Google Maps API for accurate distance)
        $distance = $this->calculateDistance($pickupLat, $pickupLng, $dropLat, $dropLng);
        
        $baseFares = [
            'rikshaw' => 40,
            'auto_rickshaw' => 40,
            'bike' => 30,
            'car' => 60,
            'microbus' => 80,
        ];
        
        $perKmRates = [
            'rikshaw' => 15,
            'auto_rickshaw' => 15,
            'bike' => 12,
            'car' => 20,
            'microbus' => 25,
        ];
        
        $baseFare = $baseFares[$vehicleType] ?? 40;
        $perKmRate = $perKmRates[$vehicleType] ?? 15;
        
        return $baseFare + ($distance * $perKmRate);
    }
    
    /**
     * Calculate distance between two points.
     *
     * @param  float  $lat1
     * @param  float  $lng1
     * @param  float  $lat2
     * @param  float  $lng2
     * @return float
     */
    private function calculateDistance($lat1, $lng1, $lat2, $lng2)
    {
        $earthRadius = 6371; // Earth's radius in kilometers
        
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        
        $a = sin($dLat/2) * sin($dLat/2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng/2) * sin($dLng/2);
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        
        return $earthRadius * $c;
    }
}