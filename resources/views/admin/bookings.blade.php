<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Admin – Booking Management
        </h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto px-6">

        <table class="w-full border border-gray-300">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border p-2">User</th>
                    <th class="border p-2">Car</th>
                    <th class="border p-2">Dates</th>
                    <th class="border p-2">Status</th>
                    <th class="border p-2">Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach($bookings as $booking)
                    <tr>
                        <td class="border p-2">{{ $booking->user->name }}</td>
                        <td class="border p-2">
                            {{ $booking->car->brand }} {{ $booking->car->model }}
                        </td>
                        <td class="border p-2">
                            {{ $booking->start_date }} → {{ $booking->end_date }}
                        </td>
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
                                <form method="POST"
                                      action="{{ route('admin.bookings.approve', $booking->id) }}"
                                      class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button class="bg-green-100 text-green-700 px-3 py-1 rounded font-semibold">
                                    Approved
                                </button>

                                </form>

                                <form method="POST"
                                      action="{{ route('admin.bookings.reject', $booking->id) }}"
                                      class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button class="bg-red-600 text-white px-3 py-1 rounded">
                                        Rejected
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    </div>

</x-app-layout>
