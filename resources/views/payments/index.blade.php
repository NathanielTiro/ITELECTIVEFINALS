@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto p-6">
    <h1 class="text-xl font-bold mb-4">My Payments</h1>

    @forelse ($bookings as $booking)
        <div class="border p-4 mb-3 rounded">
            <p><strong>Booking ID:</strong> {{ $booking->id }}</p>
            <p><strong>Total:</strong> ₱{{ $booking->total_price }}</p>

            <form method="POST" action="{{ route('payments.store') }}">
                @csrf
                <input type="hidden" name="booking_id" value="{{ $booking->id }}">
                <input type="hidden" name="amount" value="{{ $booking->total_price }}">

                <select name="method" class="border p-1">
                    <option value="gcash">GCash</option>
                    <option value="cash">Cash</option>
                </select>

                <button class="bg-black text-white px-3 py-1 rounded mt-2">
                    Pay Now
                </button>
            </form>
        </div>
    @empty
        <p>No approved bookings to pay.</p>
    @endforelse
</div>
@endsection
