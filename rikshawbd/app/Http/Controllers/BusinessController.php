<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Business;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class BusinessController extends Controller
{
    /**
     * Display the business dashboard.
     *
     * @return \Illuminate\View\View
     */
    public function dashboard()
    {
        $business = Business::where('user_id', Auth::id())->first();
        
        if (!$business) {
            return redirect()->route('business.create');
        }
        
        $totalLogistics = $business->logistics()->count();
        $totalOrders = $business->orders()->count();
        $recentOrders = $business->orders()
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
            
        return view('business.dashboard', compact('business', 'totalLogistics', 'totalOrders', 'recentOrders'));
    }
    
    /**
     * Show the form for creating a new business.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('business.create');
    }
    
    /**
     * Store a newly created business.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:100',
            'description' => 'required|string',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'website' => 'nullable|url|max:255',
            'license_number' => 'required|string|max:100',
            'license_expiry' => 'required|date',
        ]);
        
        // Check if user already has a business
        $existingBusiness = Business::where('user_id', Auth::id())->first();
        if ($existingBusiness) {
            return back()->with('error', 'You already have a registered business.');
        }
        
        $validated['user_id'] = Auth::id();
        $validated['status'] = 'pending';
        
        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('businesses', 'public');
            $validated['logo'] = $path;
        }
        
        Business::create($validated);
        
        return redirect()->route('business.dashboard')->with('success', 'Business registered successfully!');
    }
    
    /**
     * Display the specified business.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        $business = Business::with('user', 'logistics', 'orders')->findOrFail($id);
        
        // Check permissions
        if (Auth::user()->role !== 'admin' && $business->user_id !== Auth::id()) {
            abort(403);
        }
        
        return view('business.show', compact('business'));
    }
    
    /**
     * Show the form for editing the specified business.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        $business = Business::findOrFail($id);
        
        // Check permissions
        if (Auth::user()->role !== 'admin' && $business->user_id !== Auth::id()) {
            abort(403);
        }
        
        return view('business.edit', compact('business'));
    }
    
    /**
     * Update the specified business.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $business = Business::findOrFail($id);
        
        // Check permissions
        if (Auth::user()->role !== 'admin' && $business->user_id !== Auth::id()) {
            abort(403);
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:100',
            'description' => 'required|string',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'website' => 'nullable|url|max:255',
            'license_number' => 'required|string|max:100',
            'license_expiry' => 'required|date',
        ]);
        
        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('businesses', 'public');
            $validated['logo'] = $path;
        }
        
        $business->update($validated);
        
        return redirect()->route('business.dashboard')->with('success', 'Business updated successfully!');
    }
    
    /**
     * Display logistics services.
     *
     * @return \Illuminate\View\View
     */
    public function logistics()
    {
        $business = Business::where('user_id', Auth::id())->first();
        
        if (!$business) {
            return redirect()->route('business.create');
        }
        
        $logistics = $business->logistics()
            ->orderBy('created_at', 'desc')
            ->paginate(15);
            
        return view('business.logistics', compact('business', 'logistics'));
    }
    
    /**
     * Show the form for creating a new logistics service.
     *
     * @return \Illuminate\View\View
     */
    public function createLogistics()
    {
        $business = Business::where('user_id', Auth::id())->first();
        
        if (!$business) {
            return redirect()->route('business.create');
        }
        
        return view('business.create-logistics', compact('business'));
    }
    
    /**
     * Store a newly created logistics service.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storeLogistics(Request $request)
    {
        $business = Business::where('user_id', Auth::id())->first();
        
        if (!$business) {
            return redirect()->route('business.create');
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:100',
            'vehicle_type' => 'required|string|max:50',
            'capacity' => 'required|numeric|min:1',
            'price_per_km' => 'required|numeric|min:0',
            'base_price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);
        
        $validated['business_id'] = $business->id;
        $validated['is_active'] = $request->has('is_active');
        
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('logistics', 'public');
            $validated['image'] = $path;
        }
        
        $business->logistics()->create($validated);
        
        return redirect()->route('business.logistics')->with('success', 'Logistics service created successfully!');
    }
    
    /**
     * Display inventory.
     *
     * @return \Illuminate\View\View
     */
    public function inventory()
    {
        $business = Business::where('user_id', Auth::id())->first();
        
        if (!$business) {
            return redirect()->route('business.create');
        }
        
        $inventory = $business->inventory()
            ->orderBy('created_at', 'desc')
            ->paginate(15);
            
        return view('business.inventory', compact('business', 'inventory'));
    }
    
    /**
     * Display orders.
     *
     * @return \Illuminate\View\View
     */
    public function orders()
    {
        $business = Business::where('user_id', Auth::id())->first();
        
        if (!$business) {
            return redirect()->route('business.create');
        }
        
        $orders = $business->orders()
            ->with('user', 'logistics')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
            
        return view('business.orders', compact('business', 'orders'));
    }
    
    /**
     * Update order status.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateOrderStatus(Request $request, $id)
    {
        $business = Business::where('user_id', Auth::id())->first();
        
        if (!$business) {
            return redirect()->route('business.create');
        }
        
        $order = $business->orders()->findOrFail($id);
        
        $validated = $request->validate([
            'status' => 'required|in:pending,accepted,in_transit,delivered,cancelled',
        ]);
        
        $order->update($validated);
        
        return back()->with('success', 'Order status updated successfully!');
    }
}