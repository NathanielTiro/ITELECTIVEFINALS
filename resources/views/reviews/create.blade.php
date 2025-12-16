<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100">
            Write Review
        </h2>
    </x-slot>

    <div class="max-w-xl mx-auto p-6">
        <form method="POST" action="{{ route('reviews.store') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block font-medium">Rating</label>
                <select name="rating" class="w-full border rounded p-2" required>
                    <option value="">Select rating</option>
                    @for ($i = 1; $i <= 5; $i++)
                        <option value="{{ $i }}">{{ $i }} ⭐</option>
                    @endfor
                </select>
            </div>

            <div>
                <label class="block font-medium">Comment</label>
                <textarea name="comment" rows="4"
                    class="w-full border rounded p-2"
                    required></textarea>
            </div>

            <x-primary-button>
                Submit Review
            </x-primary-button>
        </form>
    </div>
</x-app-layout>
