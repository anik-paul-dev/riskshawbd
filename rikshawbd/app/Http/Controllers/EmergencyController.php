<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Emergency;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class EmergencyController extends Controller
{
    /**
     * Display emergency contacts.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $emergencyContacts = Emergency::where('is_active', true)
            ->orderBy('priority')
            ->get();
            
        return view('user.emergency', compact('emergencyContacts'));
    }
    
    /**
     * Store a new emergency request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:accident,medical,mechanical,other',
            'location' => 'required|string|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'description' => 'required|string',
            'contact_number' => 'required|string|max:20',
        ]);
        
        $validated['user_id'] = Auth::id();
        $validated['status'] = 'pending';
        
        $emergency = Emergency::create($validated);
        
        // In a real application, you would send notifications to nearby drivers and emergency services
        // For now, we'll just create the emergency record
        
        return back()->with('success', 'Emergency request sent successfully! Help is on the way.');
    }
    
    /**
     * Display emergency requests (for admin).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function adminIndex(Request $request)
    {
        $emergencies = Emergency::with('user')
            ->when($request->status, function($query, $status) {
                return $query->where('status', $status);
            })
            ->when($request->type, function($query, $type) {
                return $query->where('type', $type);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);
            
        return view('admin.emergencies', compact('emergencies'));
    }
    
    /**
     * Update emergency status.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateStatus(Request $request, $id)
    {
        $emergency = Emergency::findOrFail($id);
        
        $validated = $request->validate([
            'status' => 'required|in:pending,responding,resolved,cancelled',
        ]);
        
        $emergency->update($validated);
        
        return back()->with('success', 'Emergency status updated successfully!');
    }
    
    /**
     * Get nearby emergency requests (for drivers).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getNearbyEmergencies()
    {
        $driver = Auth::user();
        
        // Get driver's current location (in a real app, this would come from the driver's device)
        $driverLat = $request->latitude ?? 23.8103;
        $driverLng = $request->longitude ?? 90.4125;
        
        $emergencies = Emergency::where('status', 'pending')
            ->select('*')
            ->selectRaw(
                '(6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))) AS distance',
                [$driverLat, $driverLng, $driverLat]
            )
            ->having('distance', '<=', 10) // Within 10 km
            ->orderBy('distance')
            ->take(5)
            ->get();
            
        return response()->json($emergencies);
    }
    
    /**
     * Respond to emergency (for drivers).
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function respond(Request $request, $id)
    {
        $emergency = Emergency::findOrFail($id);
        
        if ($emergency->status !== 'pending') {
            return back()->with('error', 'This emergency is no longer available.');
        }
        
        $emergency->update([
            'driver_id' => Auth::id(),
            'status' => 'responding',
        ]);
        
        return back()->with('success', 'Emergency response recorded successfully!');
    }
}