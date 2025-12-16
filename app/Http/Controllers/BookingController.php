<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | ADMIN: VIEW ALL BOOKINGS
    |--------------------------------------------------------------------------
    */
    public function adminIndex()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $bookings = Booking::with('user', 'car')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.bookings', compact('bookings'));
    }

    /*
    |--------------------------------------------------------------------------
    | USER: CREATE BOOKING
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'car_id'     => 'required|exists:cars,id',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after:start_date',
            'price'      => 'required|numeric',
        ]);

        $start = Carbon::parse($validated['start_date']);
        $end   = Carbon::parse($validated['end_date']);
        $days  = $start->diffInDays($end) + 1;

        $overlap = Booking::where('car_id', $validated['car_id'])
            ->whereIn('status', ['pending', 'approved'])
            ->where(function ($q) use ($start, $end) {
                $q->whereBetween('start_date', [$start, $end])
                  ->orWhereBetween('end_date', [$start, $end])
                  ->orWhere(function ($q2) use ($start, $end) {
                      $q2->where('start_date', '<=', $start)
                         ->where('end_date', '>=', $end);
                  });
            })
            ->exists();

        if ($overlap) {
            return back()->withErrors(['car' => 'Car is not available for these dates']);
        }

        Booking::create([
            'user_id'     => Auth::id(),
            'car_id'      => $validated['car_id'],
            'start_date'  => $start,
            'end_date'    => $end,
            'total_price' => $days * $validated['price'],
            'status'      => 'pending',
        ]);

        return back()->with('success', 'Booking created and pending approval');
    }

    /*
    |--------------------------------------------------------------------------
    | ADMIN: APPROVE BOOKING
    |--------------------------------------------------------------------------
    */
    public function approve($id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $booking = Booking::findOrFail($id);
        $booking->update(['status' => 'approved']);

        return back()->with('success', 'Booking approved');
    }

    /*
    |--------------------------------------------------------------------------
    | ADMIN: REJECT BOOKING
    |--------------------------------------------------------------------------
    */
    public function reject($id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $booking = Booking::findOrFail($id);
        $booking->update(['status' => 'cancelled']);

        return back()->with('success', 'Booking rejected');
    }
}
