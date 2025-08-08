<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Ride;
use App\Models\Wallet;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    /**
     * Display a listing of payments.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $payments = Payment::with('ride.user', 'ride.driver')
            ->when(Auth::user()->role === 'user', function($query) {
                return $query->whereHas('ride', function($q) {
                    $q->where('user_id', Auth::id());
                });
            })
            ->when(Auth::user()->role === 'driver', function($query) {
                return $query->whereHas('ride', function($q) {
                    $q->where('driver_id', Auth::id());
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);
            
        return view('admin.payments', compact('payments'));
    }
    
    /**
     * Process payment for a ride.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $rideId
     * @return \Illuminate\Http\RedirectResponse
     */
    public function processPayment(Request $request, $rideId)
    {
        $ride = Ride::findOrFail($rideId);
        
        // Check permissions
        if (Auth::user()->role !== 'admin' && $ride->user_id !== Auth::id()) {
            abort(403);
        }
        
        if ($ride->status !== 'completed') {
            return back()->with('error', 'Payment can only be processed for completed rides.');
        }
        
        if ($ride->payment) {
            return back()->with('error', 'Payment has already been processed for this ride.');
        }
        
        $validated = $request->validate([
            'payment_method' => 'required|in:cash,wallet,card',
            'transaction_id' => 'nullable|string|max:100',
        ]);
        
        $amount = $ride->fare;
        
        // Process wallet payment
        if ($validated['payment_method'] === 'wallet') {
            $wallet = Wallet::where('user_id', $ride->user_id)->first();
            
            if (!$wallet || $wallet->balance < $amount) {
                return back()->with('error', 'Insufficient wallet balance.');
            }
            
            // Deduct from wallet
            $wallet->balance -= $amount;
            $wallet->save();
            
            // Create wallet transaction
            $wallet->transactions()->create([
                'type' => 'debit',
                'amount' => $amount,
                'description' => 'Payment for ride #' . $ride->id,
            ]);
        }
        
        // Create payment record
        $payment = Payment::create([
            'ride_id' => $ride->id,
            'user_id' => $ride->user_id,
            'driver_id' => $ride->driver_id,
            'amount' => $amount,
            'payment_method' => $validated['payment_method'],
            'transaction_id' => $validated['transaction_id'],
            'status' => 'completed',
        ]);
        
        // Add to driver's wallet if not cash payment
        if ($validated['payment_method'] !== 'cash' && $ride->driver_id) {
            $driverWallet = Wallet::firstOrCreate(['user_id' => $ride->driver_id], ['balance' => 0]);
            $driverWallet->balance += $amount * 0.8; // 80% goes to driver
            $driverWallet->save();
            
            $driverWallet->transactions()->create([
                'type' => 'credit',
                'amount' => $amount * 0.8,
                'description' => 'Earning from ride #' . $ride->id,
            ]);
        }
        
        return back()->with('success', 'Payment processed successfully!');
    }
    
    /**
     * Add money to wallet.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function addMoney(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:10|max:10000',
            'payment_method' => 'required|in:card,bank_transfer',
        ]);
        
        $wallet = Wallet::firstOrCreate(['user_id' => Auth::id()], ['balance' => 0]);
        
        // In a real application, you would integrate with a payment gateway here
        // For now, we'll just add the money directly
        
        $wallet->balance += $validated['amount'];
        $wallet->save();
        
        $wallet->transactions()->create([
            'type' => 'credit',
            'amount' => $validated['amount'],
            'description' => 'Wallet top-up via ' . $validated['payment_method'],
        ]);
        
        return back()->with('success', 'Money added to wallet successfully!');
    }
    
    /**
     * Withdraw money from wallet.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function withdrawMoney(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:10|max:10000',
            'bank_account' => 'required|string|max:100',
        ]);
        
        $wallet = Wallet::where('user_id', Auth::id())->first();
        
        if (!$wallet || $wallet->balance < $validated['amount']) {
            return back()->with('error', 'Insufficient wallet balance.');
        }
        
        $wallet->balance -= $validated['amount'];
        $wallet->save();
        
        $wallet->transactions()->create([
            'type' => 'debit',
            'amount' => $validated['amount'],
            'description' => 'Withdrawal to bank account ' . $validated['bank_account'],
        ]);
        
        return back()->with('success', 'Withdrawal request submitted successfully!');
    }
    
    /**
     * Display payment details.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        $payment = Payment::with('ride.user', 'ride.driver', 'ride.vehicle')->findOrFail($id);
        
        // Check permissions
        if (Auth::user()->role !== 'admin' && 
            $payment->user_id !== Auth::id() && 
            $payment->driver_id !== Auth::id()) {
            abort(403);
        }
        
        return view('admin.payment-details', compact('payment'));
    }
    
    /**
     * Generate payment report.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function generateReport(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'payment_method' => 'nullable|in:cash,wallet,card',
        ]);
        
        $payments = Payment::with('ride.user', 'ride.driver')
            ->whereBetween('created_at', [$validated['start_date'], $validated['end_date']])
            ->when($validated['payment_method'], function($query, $method) {
                return $query->where('payment_method', $method);
            })
            ->get();
            
        // Generate CSV report
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename=payments_report.csv',
        ];
        
        $callback = function() use ($payments) {
            $file = fopen('php://output', 'w');
            
            // Header row
            fputcsv($file, ['Payment ID', 'Ride ID', 'User', 'Driver', 'Amount', 'Method', 'Status', 'Date']);
            
            // Data rows
            foreach ($payments as $payment) {
                fputcsv($file, [
                    $payment->id,
                    $payment->ride_id,
                    $payment->ride->user->name,
                    $payment->ride->driver ? $payment->ride->driver->name : 'N/A',
                    $payment->amount,
                    $payment->payment_method,
                    $payment->status,
                    $payment->created_at->format('Y-m-d H:i:s'),
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
}