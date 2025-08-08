<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehicle;
use Illuminate\Support\Facades\Auth;

class VehicleController extends Controller
{
    /**
     * Display a listing of vehicles.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $vehicles = Vehicle::with('driver')
            ->when(Auth::user()->role === 'driver', function($query) {
                return $query->where('driver_id', Auth::id());
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);
            
        return view('admin.vehicles', compact('vehicles'));
    }
    
    /**
     * Show the form for creating a new vehicle.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        if (Auth::user()->role === 'admin') {
            $drivers = User::where('role', 'driver')->where('status', 'active')->get();
        } else {
            $drivers = collect([Auth::user()]);
        }
        
        return view('admin.create-vehicle', compact('drivers'));
    }
    
    /**
     * Store a newly created vehicle.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'driver_id' => 'required|exists:users,id',
            'type' => 'required|string|max:50',
            'make' => 'required|string|max:100',
            'model' => 'required|string|max:100',
            'year' => 'required|integer|min:1900|max:' . date('Y'),
            'license_plate' => 'required|string|max:20|unique:vehicles',
            'color' => 'required|string|max:50',
            'capacity' => 'required|integer|min:1',
            'insurance_number' => 'nullable|string|max:100',
            'insurance_expiry' => 'nullable|date',
            'registration_number' => 'nullable|string|max:100',
            'registration_expiry' => 'nullable|date',
            'is_active' => 'boolean',
        ]);
        
        // Check if driver already has a vehicle
        $existingVehicle = Vehicle::where('driver_id', $validated['driver_id'])->first();
        if ($existingVehicle) {
            return back()->with('error', 'This driver already has a registered vehicle.');
        }
        
        $validated['is_active'] = $request->has('is_active');
        
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('vehicles', 'public');
            $validated['image'] = $path;
        }
        
        Vehicle::create($validated);
        
        return redirect()->route('admin.vehicles')->with('success', 'Vehicle created successfully!');
    }
    
    /**
     * Display the specified vehicle.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        $vehicle = Vehicle::with('driver', 'rides')->findOrFail($id);
        
        // Check permissions
        if (Auth::user()->role !== 'admin' && $vehicle->driver_id !== Auth::id()) {
            abort(403);
        }
        
        return view('admin.vehicle-details', compact('vehicle'));
    }
    
    /**
     * Show the form for editing the specified vehicle.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        $vehicle = Vehicle::findOrFail($id);
        
        // Check permissions
        if (Auth::user()->role !== 'admin' && $vehicle->driver_id !== Auth::id()) {
            abort(403);
        }
        
        if (Auth::user()->role === 'admin') {
            $drivers = User::where('role', 'driver')->where('status', 'active')->get();
        } else {
            $drivers = collect([Auth::user()]);
        }
        
        return view('admin.edit-vehicle', compact('vehicle', 'drivers'));
    }
    
    /**
     * Update the specified vehicle.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $vehicle = Vehicle::findOrFail($id);
        
        // Check permissions
        if (Auth::user()->role !== 'admin' && $vehicle->driver_id !== Auth::id()) {
            abort(403);
        }
        
        $validated = $request->validate([
            'driver_id' => 'required|exists:users,id',
            'type' => 'required|string|max:50',
            'make' => 'required|string|max:100',
            'model' => 'required|string|max:100',
            'year' => 'required|integer|min:1900|max:' . date('Y'),
            'license_plate' => 'required|string|max:20|unique:vehicles,license_plate,' . $id,
            'color' => 'required|string|max:50',
            'capacity' => 'required|integer|min:1',
            'insurance_number' => 'nullable|string|max:100',
            'insurance_expiry' => 'nullable|date',
            'registration_number' => 'nullable|string|max:100',
            'registration_expiry' => 'nullable|date',
            'is_active' => 'boolean',
        ]);
        
        // Check if driver already has a vehicle (excluding current vehicle)
        $existingVehicle = Vehicle::where('driver_id', $validated['driver_id'])
            ->where('id', '!=', $id)
            ->first();
        if ($existingVehicle) {
            return back()->with('error', 'This driver already has a registered vehicle.');
        }
        
        $validated['is_active'] = $request->has('is_active');
        
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('vehicles', 'public');
            $validated['image'] = $path;
        }
        
        $vehicle->update($validated);
        
        return redirect()->route('admin.vehicles')->with('success', 'Vehicle updated successfully!');
    }
    
    /**
     * Remove the specified vehicle.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        $vehicle = Vehicle::findOrFail($id);
        
        // Check permissions
        if (Auth::user()->role !== 'admin' && $vehicle->driver_id !== Auth::id()) {
            abort(403);
        }
        
        // Check if vehicle has active rides
        $activeRides = $vehicle->rides()->whereIn('status', ['pending', 'accepted', 'ongoing'])->count();
        if ($activeRides > 0) {
            return back()->with('error', 'Cannot delete vehicle with active rides.');
        }
        
        $vehicle->delete();
        
        return redirect()->route('admin.vehicles')->with('success', 'Vehicle deleted successfully!');
    }
    
    /**
     * Toggle vehicle status.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function toggleStatus($id)
    {
        $vehicle = Vehicle::findOrFail($id);
        
        // Check permissions
        if (Auth::user()->role !== 'admin' && $vehicle->driver_id !== Auth::id()) {
            abort(403);
        }
        
        $vehicle->update(['is_active' => !$vehicle->is_active]);
        
        return back()->with('success', 'Vehicle status updated successfully!');
    }
}