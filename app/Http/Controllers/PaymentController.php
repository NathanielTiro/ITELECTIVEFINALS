<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function index()
    {
        // Show ONLY current user's unpaid bookings
        $bookings = Booking::where('user_id', Auth::id())
            ->where('status', 'approved')
            ->whereDoesntHave('payment')
            ->get();

        return view('payments.index', compact('bookings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'method' => 'required|string',
            'amount' => 'required|numeric',
        ]);

        $booking = Booking::findOrFail($request->booking_id);

        Payment::create([
            'user_id' => Auth::id(),
            'booking_id' => $booking->id,
            'amount' => $booking->total_price,
            'method' => $request->method,
            'status' => 'paid',
        ]);

        return redirect()->route('payments.index')
            ->with('success', 'Payment successful!');
    }
}
