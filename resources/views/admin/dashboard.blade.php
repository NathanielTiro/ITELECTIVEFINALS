<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Booking Approvals
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <table class="w-full border">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border p-2">User</th>
                        <th class="border p-2">Car</th>
                        <th class="border p-2">Status</th>
                        <th class="border p-2">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($bookings as $booking)
                        <tr>
                            <td class="border p-2">{{ $booking->user->name }}</td>
                            <td class="border p-2">{{ $booking->car->name }}</td>
                            <td class="border p-2">
                                @if($booking->status === 'pending')
                                    ⏳ Pending
                                @elseif($booking->status === 'approved')
                                    ✅ Approved
                                @else
                                    ❌ Rejected
                                @endif
                            </td>
                            <td class="border p-2">
                                @if($booking->status === 'pending')
                                    <form action="{{ route('admin.bookings.approve', $booking->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button class="bg-green-500 text-white px-3 py-1 rounded">
                                            Approve
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.bookings.reject', $booking->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button class="bg-red-500 text-white px-3 py-1 rounded">
                                            Reject
                                        </button>
                                    </form>
                                @else
                                    —
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>

        </div>
    </div>
</x-app-layout>
