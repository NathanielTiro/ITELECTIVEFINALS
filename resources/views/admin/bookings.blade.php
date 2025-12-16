@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-6">Admin – Booking Management</h1>

    @if ($bookings->count())
        <table class="w-full border-collapse border border-gray-300">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border px-3 py-2">User</th>
                    <th class="border px-3 py-2">Car</th>
                    <th class="border px-3 py-2">Dates</th>
                    <th class="border px-3 py-2">Total</th>
                    <th class="border px-3 py-2">Status</th>
                    <th class="border px-3 py-2">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($bookings as $booking)
                    <tr>
                        <td class="border px-3 py-2">
                            {{ $booking->user->name ?? 'N/A' }}
                        </td>

                       <td class="border px-3 py-2">
                            {{ $booking->car->brand }} {{ $booking->car->model }}
                        </td>


                        <td class="border px-3 py-2">
                            {{ $booking->start_date }} → {{ $booking->end_date }}
                        </td>

                        <td class="border px-3 py-2">
                            ₱{{ number_format($booking->total_price, 2) }}
                        </td>

                        <td class="border px-3 py-2 font-semibold">
                            {{ ucfirst($booking->status) }}
                        </td>

                        <td class="border px-3 py-2 space-x-2">
                            @if ($booking->status === 'pending')
                                <form method="POST"
                                      action="{{ route('admin.bookings.approve', $booking->id) }}"
                                      class="inline">
                                    @csrf
                                    @method('PATCH')
                                                                    <button
                                    style="background-color:#16a34a;color:white;"
                                    class="px-3 py-1 rounded font-semibold">
                                    Approved
                                    </button>

                                </form>

                                <form method="POST"
                                      action="{{ route('admin.bookings.reject', $booking->id) }}"
                                      class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button
                                    style="background-color:#dc2626;color:white;"
                                    class="px-3 py-1 rounded font-semibold">
                                    Rejected
                                    </button>

                                </form>
                            @else
                                <span class="text-gray-500">—</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">
            {{ $bookings->links() }}
        </div>
    @else
        <p>No bookings found.</p>
    @endif
</div>
@endsection
