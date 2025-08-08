<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Ride;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    /**
     * Store a new review.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'ride_id' => 'required|exists:rides,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:10|max:500',
        ]);
        
        $ride = Ride::findOrFail($validated['ride_id']);
        
        // Check if user can review this ride
        if (Auth::id() !== $ride->user_id) {
            abort(403);
        }
        
        // Check if ride is completed
        if ($ride->status !== 'completed') {
            return back()->with('error', 'You can only review completed rides.');
        }
        
        // Check if user already reviewed this ride
        $existingReview = Review::where('ride_id', $ride->id)->where('user_id', Auth::id())->first();
        if ($existingReview) {
            return back()->with('error', 'You have already reviewed this ride.');
        }
        
        $validated['user_id'] = Auth::id();
        $validated['driver_id'] = $ride->driver_id;
        
        Review::create($validated);
        
        // Update driver's average rating
        $this->updateDriverRating($ride->driver_id);
        
        return back()->with('success', 'Review submitted successfully!');
    }
    
    /**
     * Update driver's average rating.
     *
     * @param  int  $driverId
     * @return void
     */
    private function updateDriverRating($driverId)
    {
        $driver = User::findOrFail($driverId);
        
        $averageRating = Review::where('driver_id', $driverId)
            ->where('rating', '>', 0)
            ->avg('rating');
            
        $driver->update(['rating' => round($averageRating, 2)]);
    }
    
    /**
     * Display reviews for a driver.
     *
     * @param  int  $driverId
     * @return \Illuminate\View\View
     */
    public function driverReviews($driverId)
    {
        $driver = User::findOrFail($driverId);
        
        $reviews = Review::with('user', 'ride')
            ->where('driver_id', $driverId)
            ->orderBy('created_at', 'desc')
            ->paginate(15);
            
        return view('driver.reviews', compact('driver', 'reviews'));
    }
    
    /**
     * Display reviews (for admin).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function adminIndex(Request $request)
    {
        $reviews = Review::with('user', 'driver', 'ride')
            ->when($request->rating, function($query, $rating) {
                return $query->where('rating', $rating);
            })
            ->when($request->driver_id, function($query, $driverId) {
                return $query->where('driver_id', $driverId);
            })
            ->when($request->date_from, function($query, $date) {
                return $query->whereDate('created_at', '>=', $date);
            })
            ->when($request->date_to, function($query, $date) {
                return $query->whereDate('created_at', '<=', $date);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);
            
        return view('admin.reviews', compact('reviews'));
    }
    
    /**
     * Delete a review.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        $review = Review::findOrFail($id);
        
        // Check permissions
        if (Auth::user()->role !== 'admin' && $review->user_id !== Auth::id()) {
            abort(403);
        }
        
        $driverId = $review->driver_id;
        $review->delete();
        
        // Update driver's rating
        $this->updateDriverRating($driverId);
        
        return back()->with('success', 'Review deleted successfully!');
    }
}