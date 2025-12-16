@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-10">

    <!-- PAGE HEADER -->
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-gray-900">
            💳 My Payments
        </h1>
        <p class="text-gray-500 mt-1">
            Complete payment for your approved car bookings
        </p>
    </div>

    @forelse ($bookings as $booking)
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 mb-6
                    hover:shadow-xl transition">

            <!-- BOOKING INFO -->
            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="text-sm text-gray-500">Booking ID</p>
                    <p class="text-lg font-semibold text-gray-900">
                        #{{ $booking->id }}
                    </p>
                </div>

                <div class="mt-4 md:mt-0">
                    <p class="text-sm text-gray-500">Total Amount</p>
                    <p class="text-2xl font-bold text-blue-600">
                        ₱{{ number_format($booking->total_price, 2) }}
                    </p>
                </div>
            </div>

            <!-- DIVIDER -->
            <div class="my-5 border-t"></div>

            <!-- PAYMENT FORM -->
            <form method="POST" action="{{ route('payments.store') }}" class="flex flex-col md:flex-row gap-4 items-start md:items-end">
                @csrf
                <input type="hidden" name="booking_id" value="{{ $booking->id }}">
                <input type="hidden" name="amount" value="{{ $booking->total_price }}">

                <!-- PAYMENT METHOD -->
                <div class="w-full md:w-1/3">
                    <label class="block text-sm font-medium text-gray-600 mb-1">
                        Payment Method
                    </label>
                    <select name="method"
                            class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                        <option value="gcash">GCash</option>
                        <option value="cash">Cash</option>
                    </select>
                </div>

                <!-- PAY BUTTON -->
                <button
                    class="w-full md:w-auto px-6 py-2.5
                           bg-blue-600
                           hover:bg-blue-700 transition shadow">
                    Pay Now
                </button>
            </form>
        </div>
    @empty
        <!-- EMPTY STATE -->
        <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
            <div class="text-6xl mb-4">🚗</div>
            <h3 class="text-2xl font-bold text-gray-800 mb-2">
                No Payments Due
            </h3>
            <p class="text-gray-500">
                You currently have no approved bookings to pay.
            </p>
        </div>
    @endforelse

</div>
@endsection
