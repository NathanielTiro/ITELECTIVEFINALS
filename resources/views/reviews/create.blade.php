@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Write a Review</h1>

    <form method="POST" action="{{ route('reviews.store') }}">
        @csrf

        <div class="mb-4">
            <label class="block mb-1">Car</label>
            <select name="car_id" class="w-full border rounded p-2">
                @foreach ($cars as $car)
                    <option value="{{ $car->id }}">
                        {{ $car->brand }} {{ $car->model }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Rating (1–5)</label>
            <input type="number" name="rating" min="1" max="5"
                   class="w-full border rounded p-2" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Comment</label>
            <textarea name="comment" class="w-full border rounded p-2"></textarea>
        </div>

        <button class="bg-green-600 text-white px-4 py-2 rounded">
            Submit Review
        </button>
    </form>
</div>
@endsection
