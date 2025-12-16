<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">
                🚘 My Car Reviews
            </h2>

            <a href="{{ route('reviews.create') }}"
               class="px-5 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 
                      rounded-xl shadow-lg hover:scale-105 transition">
                + Write Review
            </a>
        </div>
    </x-slot>

    <div class="max-w-6xl mx-auto px-4 py-10">

        @forelse ($reviews as $review)
            <div
                class="relative bg-white rounded-2xl shadow-xl border border-gray-100 p-6 mb-8
                       hover:shadow-2xl transition duration-300">

                <!-- TOP BADGE -->
                

                <!-- HEADER -->
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">
                            {{ $review->car->model }}
                        </h3>
                      
                    </div>

                    <!-- STAR RATING -->
                    <div class="flex items-center gap-1 text-yellow-400 text-lg">
                        @for ($i = 1; $i <= 5; $i++)
                            @if ($i <= $review->rating)
                                ⭐
                            @else
                                <span class="text-gray-300">⭐</span>
                            @endif
                        @endfor
                    </div>
                </div>

                <!-- DIVIDER -->
                <div class="my-4 border-t"></div>

                <!-- COMMENT -->
                <p class="text-gray-700 leading-relaxed text-lg">
                    “{{ $review->comment }}”
                </p>

                <!-- ACTIONS -->
                <div class="mt-6 flex items-center gap-4">
                    <a href="{{ route('reviews.edit', $review) }}"
                       class="inline-flex items-center gap-2 px-4 py-2
                              bg-blue-50 text-blue-700 rounded-lg
                              hover:bg-blue-600 hover:text-white transition">
                        ✏️ Edit
                    </a>

                    <form method="POST"
                          action="{{ route('reviews.destroy', $review) }}"
                          onsubmit="return confirm('Delete this review?')">
                        @csrf
                        @method('DELETE')
                        <button
                            class="inline-flex items-center gap-2 px-4 py-2
                                   bg-red-50 text-red-600 rounded-lg
                                   hover:bg-red-600 hover:text-white transition">
                            🗑 Delete
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <!-- EMPTY STATE -->
            <div class="bg-white rounded-2xl shadow-xl p-12 text-center">
                <div class="text-6xl mb-4">🚗</div>
                <h3 class="text-2xl font-bold text-gray-800 mb-2">
                    No Reviews Yet
                </h3>
                <p class="text-gray-500 mb-6">
                    Share your experience with our cars and help other renters.
                </p>
                <a href="{{ route('reviews.create') }}"
                   class="inline-block px-6 py-3 bg-blue-600 text-white rounded-xl shadow
                          hover:bg-blue-700 transition">
                    Write Your First Review
                </a>
            </div>
        @endforelse

    </div>
</x-app-layout>
