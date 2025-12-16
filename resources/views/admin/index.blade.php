@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-6">All User Reviews</h1>

    @forelse ($reviews as $review)
        <div class="border rounded-lg p-4 mb-4 bg-white shadow">
            
            <div class="flex justify-between items-center">
                <p class="font-semibold text-lg">
                    ⭐ {{ $review->rating }}/5
                </p>
                <p class="text-sm text-gray-500">
                    {{ $review->created_at->format('M d, Y') }}
                </p>
            </div>

            <p class="mt-2 text-gray-700">
                {{ $review->comment }}
            </p>

            <div class="mt-3 text-sm text-gray-600">
                <p><strong>User:</strong> {{ $review->user->name }}</p>
                <p><strong>Car:</strong> {{ $review->car->brand }} {{ $review->car->model }}</p>
            </div>

        </div>
    @empty
        <p>No reviews found.</p>
    @endforelse
</div>
@endsection
