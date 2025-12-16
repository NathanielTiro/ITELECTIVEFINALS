<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\AdminPaymentController;



/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| AUTHENTICATED USER ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Cars
    Route::get('/cars', [CarController::class, 'index'])->name('cars.index');
    Route::get('/cars/{car}', [CarController::class, 'show'])->name('cars.show');

    // Bookings (users create only)
    Route::post('/bookings', [BookingController::class, 'store'])
        ->name('bookings.store');

    // Payments
    Route::resource('payments', PaymentController::class)
        ->only(['index', 'store']);

    // Reviews
    Route::get('/my-reviews', [ReviewController::class, 'myReviews'])
        ->name('reviews.mine');

    Route::resource('reviews', ReviewController::class);

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'admin'])
    ->prefix('admin')
    ->as('admin.')
    ->group(function () {

        // Admin bookings
        Route::get('/bookings', [BookingController::class, 'adminIndex'])
            ->name('bookings.index');

        Route::patch('/bookings/{booking}/approve', [BookingController::class, 'approve'])
            ->name('bookings.approve');

        Route::patch('/bookings/{booking}/reject', [BookingController::class, 'reject'])
            ->name('bookings.reject');

        // ✅ Admin reviews
        Route::get('/reviews', [AdminReviewController::class, 'index'])
            ->name('reviews.index');
        Route::get('/payments', [AdminPaymentController::class, 'index'])
    ->name('payments.index');

    });

require __DIR__.'/auth.php';
