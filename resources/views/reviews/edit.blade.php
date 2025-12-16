@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Edit Review</h1>

    <form method="POST" action="{{ route('reviews.update', $review) }}">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block mb-1">Rating</label>
            <input type="number" name="rating" min="1" max="5"
                   value="{{ $review->rating }}"
                   class="w-full border rounded p-2" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Comment</label>
            <textarea name="comment"
                      class="w-full border rounded p-2">{{ $review->comment }}</textarea>
        </div>

       <button style="background-color: black; color: white; padding: 10px 16px; border-radius: 6px;">
    Update Review
</button>

    </form>
</div>
@endsection
