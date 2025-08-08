<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ride;
use App\Models\Vehicle;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class RideController extends Controller
{
    /**
     * Display a listing of rides.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        if ($user->role === 'admin') {
            $rides = Ride::with('user', 'driver', 'vehicle')
                ->when($request->status, function($query, $status) {
                    return $query->where('status', $status);
                })
                ->orderBy('created_at', 'desc')
                ->paginate(15);
        } elseif ($user->role === 'driver') {
            $rides = Ride::with('user', 'vehicle')
                ->where('driver_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->paginate(15);
        } else {
            $rides = Ride::with('driver', 'vehicle')
                ->where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->paginate(15);
        }
        
        return view('admin.rides', compact('rides'));
    }
    
    /**
     * Display the specified ride.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        $ride = Ride::with('user', 'driver', 'vehicle', 'payment')->findOrFail($id);
        
        // Check if user has permission to view this ride
        if (Auth::user()->role !== 'admin' && 
            Auth::id() !== $ride->user_id && 
            Auth::id() !== $ride->driver_id) {
            abort(403);
        }
        
        return view('admin.ride-details', compact('ride'));
    }
    
    /**
     * Update ride status.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateStatus(Request $request, $id)
    {
        $ride = Ride::findOrFail($id);
        
        // Check permissions
        if (Auth::user()->role === 'driver' && $ride->driver_id !== Auth::id()) {
            abort(403);
        }
        
        $validated = $request->validate([
            'status' => 'required|in:pending,accepted,ongoing,completed,cancelled',
        ]);
        
        $ride->update($validated);
        
        return back()->with('success', 'Ride status updated successfully!');
    }
    
    /**
     * Assign driver to ride.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function assignDriver(Request $request, $id)
    {
        $ride = Ride::findOrFail($id);
        
        $validated = $request->validate([
            'driver_id' => 'required|exists:users,id',
            'vehicle_id' => 'required|exists:vehicles,id',
        ]);
        
        $ride->update([
            'driver_id' => $validated['driver_id'],
            'vehicle_id' => $validated['vehicle_id'],
            'status' => 'accepted',
        ]);
        
        return back()->with('success', 'Driver assigned successfully!');
    }
    
    /**
     * Cancel a ride.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function cancel($id)
    {
        $ride = Ride::findOrFail($id);
        
        // Check permissions
        if (Auth::user()->role !== 'admin' && 
            Auth::id() !== $ride->user_id && 
            Auth::id() !== $ride->driver_id) {
            abort(403);
        }
        
        $ride->update(['status' => 'cancelled']);
        
        return back()->with('success', 'Ride cancelled successfully!');
    }
    
    /**
     * Get available rides for drivers.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAvailableRides()
    {
        $rides = Ride::where('status', 'pending')
            ->where('vehicle_type', request('vehicle_type'))
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();
            
        return response()->json($rides);
    }
    
    /**
     * Accept a ride (for drivers).
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function acceptRide($id)
    {
        $ride = Ride::findOrFail($id);
        
        if ($ride->status !== 'pending') {
            return back()->with('error', 'This ride is no longer available.');
        }
        
        $driver = Auth::user();
        $vehicle = Vehicle::where('driver_id', $driver->id)->first();
        
        if (!$vehicle) {
            return back()->with('error', 'You need to have a registered vehicle to accept rides.');
        }
        
        $ride->update([
            'driver_id' => $driver->id,
            'vehicle_id' => $vehicle->id,
            'status' => 'accepted',
        ]);
        
        return redirect()->route('driver.rides')->with('success', 'Ride accepted successfully!');
    }
}