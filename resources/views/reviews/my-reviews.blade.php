<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100">
            My Reviews
        </h2>
    </x-slot>

    <div class="max-w-4xl mx-auto p-6">
        <a href="{{ route('reviews.create') }}"
           class="inline-block mb-4 text-blue-600 hover:underline font-semibold">
            + Write Review
        </a>

      @forelse ($reviews as $review)
    <div class="border rounded p-4 mb-4">
        <p class="font-semibold">
            ⭐ {{ $review->rating }}/5
        </p>

        <p class="mt-2">
            {{ $review->comment }}
        </p>

        <div class="mt-3 flex gap-2">
            <a href="{{ route('reviews.edit', $review) }}"
               class="text-blue-600 underline">
                Edit
            </a>

            <form method="POST" action="{{ route('reviews.destroy', $review) }}">
                @csrf
                @method('DELETE')
                <button class="text-red-600 underline"
                        onclick="return confirm('Delete this review?')">
                    Delete
                </button>
            </form>
        </div>
    </div>
@empty
    <p>You haven’t written any reviews yet.</p>
@endforelse

    </div>
</x-app-layout>
