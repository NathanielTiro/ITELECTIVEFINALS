<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100">
            Write Review
        </h2>
    </x-slot>

    <div class="max-w-xl mx-auto p-6 bg-white dark:bg-gray-800 rounded shadow">
        <form method="POST" action="{{ route('reviews.store') }}" class="space-y-4">
            @csrf

            <!-- SELECT CAR (FIX) -->
            <div>
                <label class="block font-medium mb-1">Car</label>
                <select name="car_id" class="w-full border rounded p-2" required>
                    <option value="">Select a car</option>
                    @foreach ($cars as $car)
                        <option value="{{ $car->id }}">
                            {{ $car->brand }} {{ $car->model }}
                        </option>
                    @endforeach
                </select>
                @error('car_id')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- RATING -->
            <div>
                <label class="block font-medium mb-1">Rating</label>
                <select name="rating" class="w-full border rounded p-2" required>
                    <option value="">Select rating</option>
                    @for ($i = 1; $i <= 5; $i++)
                        <option value="{{ $i }}">{{ $i }} ⭐</option>
                    @endfor
                </select>
                @error('rating')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- COMMENT -->
            <div>
                <label class="block font-medium mb-1">Comment</label>
                <textarea name="comment" rows="4"
                    class="w-full border rounded p-2"
                    required></textarea>
                @error('comment')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- SUBMIT -->
            <button class="bg-black text-white px-4 py-2 rounded">
                Submit Review
            </button>
        </form>
    </div>
</x-app-layout>
