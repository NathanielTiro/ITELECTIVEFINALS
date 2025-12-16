@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-2">Review Details</h1>

    <p class="text-gray-600">
        {{ $review->car->brand }} {{ $review->car->model }}
    </p>

    <p class="mt-2 font-semibold">⭐ {{ $review->rating }}/5</p>

    <p class="mt-4">{{ $review->comment }}</p>

    <a href="{{ route('reviews.index') }}"
       class="inline-block mt-6 text-blue-600 underline">
        ← Back to Reviews
    </a>
</div>
@endsection
