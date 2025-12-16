<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Dashboard - UrbanWheeler</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <!-- Tailwind CSS -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <script src="https://cdn.tailwindcss.com"></script>
        @endif
    </head>
    <body class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800 text-gray-900 dark:text-gray-100">
        <!-- Navbar -->
        <nav class="bg-white dark:bg-gray-800 shadow-lg sticky top-0 z-50 border-b border-gray-200 dark:border-gray-700">
            <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <span class="text-3xl">🚗</span>
                    <h1 class="text-2xl font-bold bg-gradient-to-r from-purple-600 to-blue-600 bg-clip-text text-transparent">
                        UrbanWheeler
                    </h1>
                </div>
                
                <div class="flex items-center gap-6">
                    <a href="{{ route('cars.index') }}" 
                       class="px-4 py-2 text-purple-600 dark:text-purple-400 font-medium hover:bg-purple-50 dark:hover:bg-gray-700 rounded-lg transition duration-200">
                        🚗 Browse Cars
                    </a>
                    
                       <div class="h-8 w-px bg-gray-300 dark:bg-gray-600"></div>

            <!-- USER DROPDOWN -->
            <div class="relative" x-data="{ open: false }">

                <button
                    @click="open = !open"
                    class="flex items-center gap-2 px-4 py-2
                           hover:bg-gray-100 dark:hover:bg-gray-700
                           rounded-lg transition"
                >
                    <span class="font-medium">{{ Auth::user()->name }}</span>

                    <svg class="w-4 h-4 transition-transform"
                         :class="{ 'rotate-180': open }"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                    </svg>
                </button>

                <!-- Dropdown -->
                <div
                    x-show="open"
                    x-transition
                    @click.outside="open = false"
                    @keydown.escape.window="open = false"
                    class="absolute right-0 mt-2 w-48
                           bg-white dark:bg-gray-800
                           rounded-lg shadow-xl
                           border border-gray-200 dark:border-gray-700
                           z-50"
                >
                    <a href="{{ route('profile.edit') }}"
                       @click="open = false"
                       class="block px-4 py-3 text-sm
                              text-gray-700 dark:text-gray-300
                              hover:bg-gray-100 dark:hover:bg-gray-700">
                        📝 Edit Profile
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="w-full text-left px-4 py-3 text-sm
                                       text-red-600 dark:text-red-400
                                       hover:bg-red-50 dark:hover:bg-red-900/20">
                            🚪 Logout
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</nav>

        <!-- Main Content -->
        <div class="max-w-7xl mx-auto px-6 py-8">
            <!-- Welcome Section -->
            <div class="mb-8">
                <h2 class="text-4xl font-bold mb-2 text-gray-900 dark:text-white">
                    Welcome back, <span class="bg-gradient-to-r from-purple-600 to-blue-600 bg-clip-text text-transparent">{{ Auth::user()->name }}!</span> 👋
                </h2>
                <p class="text-lg text-gray-600 dark:text-gray-400">
                    Manage your bookings and explore available cars with UrbanWheeler.
                </p>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                <!-- Available Cars Card -->
                <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-6 shadow-md hover:shadow-lg transition duration-200">
                    <div class="flex items-center justify-between mb-4">
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Available Cars</p>
                        <span class="text-3xl">🚗</span>
                    </div>
                    <h3 class="text-4xl font-bold text-gray-900 dark:text-white">{{ \App\Models\Car::where('status', 'available')->where('maintenance', false)->count() }}</h3>
                    <p class="text-xs text-green-600 mt-2">Ready to book</p>
                </div>

                <!-- Your Bookings Card -->
                <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-6 shadow-md hover:shadow-lg transition duration-200">
                    <div class="flex items-center justify-between mb-4">
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Your Bookings</p>
                        <span class="text-3xl">📅</span>
                    </div>
                    <h3 class="text-4xl font-bold text-gray-900 dark:text-white">{{ Auth::user()->bookings()->whereIn('status', ['pending', 'approved'])->count() }}</h3>
                    <p class="text-xs text-blue-600 mt-2">Active bookings</p>
                </div>

                <!-- Pending Payments Card -->
                <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-6 shadow-md hover:shadow-lg transition duration-200">
                    <div class="flex items-center justify-between mb-4">
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Pending Payments</p>
                        <span class="text-3xl">💳</span>
                    </div>
                    <h3 class="text-4xl font-bold text-gray-900 dark:text-white">₱{{ Auth::user()->bookings()->where('status', 'pending')->sum('total_price') }}</h3>
                    <p class="text-xs text-orange-600 mt-2">Due soon</p>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-12">
                <a href="{{ route('cars.index') }}"
                   class="bg-gradient-to-r from-purple-600 to-blue-600 text-white font-medium px-6 py-4 rounded-lg hover:shadow-lg transition duration-200 text-center">
                    🚗 Browse Cars
                </a>

                <a href="#"
                   class="bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white font-medium px-6 py-4 rounded-lg hover:shadow-lg hover:border-purple-400 dark:hover:border-purple-500 transition duration-200 text-center">
                    📅 View My Bookings
                </a>

                <a href="{{ route('reviews.mine') }}"
   class="bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600
          text-gray-900 dark:text-white font-medium px-6 py-4 rounded-lg
          hover:shadow-lg hover:border-yellow-400 transition text-center">
    ⭐ My Reviews
</a>

            </div>

            <!-- Recent Bookings Section -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white">Recent Bookings</h3>
                </div>

                <div class="overflow-x-auto">
                    @if(Auth::user()->bookings()->count() > 0)
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                                <tr>
                                    <th class="px-6 py-3 text-left font-semibold text-gray-900 dark:text-white">Car</th>
                                    <th class="px-6 py-3 text-left font-semibold text-gray-900 dark:text-white">Dates</th>
                                    <th class="px-6 py-3 text-left font-semibold text-gray-900 dark:text-white">Status</th>
                                    <th class="px-6 py-3 text-left font-semibold text-gray-900 dark:text-white">Total</th>
                                    <th class="px-6 py-3 text-left font-semibold text-gray-900 dark:text-white">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach(Auth::user()->bookings()->latest()->take(5)->get() as $booking)
                                    <tr class="border-b border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                                        <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">
                                            {{ $booking->car->brand }} {{ $booking->car->model }}
                                        </td>
                                        <td class="px-6 py-4 text-gray-700 dark:text-gray-300">
                                            {{ \Carbon\Carbon::parse($booking->start_date)->format('M d') }} – {{ \Carbon\Carbon::parse($booking->end_date)->format('M d') }}
                                        </td>
                                        <td class="px-6 py-4">
                                            @if($booking->status === 'pending')
                                                <span class="inline-block px-3 py-1 bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-300 rounded-full text-xs font-semibold">
                                                    ⏳ Pending
                                                </span>
                                            @elseif($booking->status === 'approved')
                                                <span class="inline-block px-3 py-1 bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300 rounded-full text-xs font-semibold">
                                                    ✅ Approved
                                                </span>
                                            @elseif($booking->status === 'completed')
                                                <span class="inline-block px-3 py-1 bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300 rounded-full text-xs font-semibold">
                                                    ✓ Completed
                                                </span>
                                            @else
                                                <span class="inline-block px-3 py-1 bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-300 rounded-full text-xs font-semibold">
                                                    ✗ Cancelled
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 font-bold text-gray-900 dark:text-white">₱{{ number_format($booking->total_price, 2) }}</td>
                                        <td class="px-6 py-4">
                                            <a href="#" class="text-purple-600 dark:text-purple-400 text-xs font-semibold hover:underline">
                                                View
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="p-12 text-center">
                            <div class="text-5xl mb-3">🎯</div>
                            <h4 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">No Bookings Yet</h4>
                            <p class="text-gray-600 dark:text-gray-400 mb-4">Start exploring and book your first car now!</p>
                            <a href="{{ route('cars.index') }}" class="inline-block bg-gradient-to-r from-purple-600 to-blue-600 text-white font-medium px-6 py-2 rounded-lg hover:shadow-lg transition">
                                Browse Cars
                            </a>
                        </div>
                    @endif
                </div>

                @if(Auth::user()->bookings()->count() > 0)
                    <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700/50">
                        <a href="#" class="text-purple-600 dark:text-purple-400 font-semibold hover:underline">
                            View all bookings →
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </body>
</html>
