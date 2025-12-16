@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">All Reviews</h1>

    @forelse ($reviews as $review)
        <div class="border rounded p-4 mb-4">
            <p class="font-semibold">
                {{ $review->user->name }} — ⭐ {{ $review->rating }}/5
            </p>
            <p class="text-sm text-gray-600">
                {{ $review->car->brand }} {{ $review->car->model }}
            </p>
            <p class="mt-2">{{ $review->comment }}</p>
        </div>
    @empty
        <p>No reviews found.</p>
    @endforelse
</div>
@endsection
