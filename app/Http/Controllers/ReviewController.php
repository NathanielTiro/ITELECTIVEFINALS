<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use App\Models\Review;
use App\Models\Car;

class ReviewController extends Controller
{
    /**
     * USER: MY REVIEWS
     */
    public function myReviews()
    {
        $reviews = Auth::user()
            ->reviews()
            ->with('car')
            ->latest()
            ->get();

        return view('reviews.my-reviews', compact('reviews'));
    }

    /**
     * CREATE REVIEW FORM (CAR SELECT)
     */
    public function create()
    {
        $cars = Car::all(); // user selects car
        return view('reviews.create', compact('cars'));
    }

    /**
     * STORE REVIEW (FIXED)
     */
    public function store(Request $request)
    {
        $request->validate([
            'car_id'  => 'required|exists:cars,id',
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000',
        ]);

        Review::create([
            'user_id' => Auth::id(),
            'car_id'  => $request->car_id,
            'rating'  => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect()
            ->route('reviews.mine')
            ->with('success', 'Review submitted successfully!');
    }

    /**
     * EDIT REVIEW
     */
    public function edit(Review $review)
    {
        Gate::authorize('update', $review);

        return view('reviews.edit', compact('review'));
    }

    /**
     * UPDATE REVIEW
     */
    public function update(Request $request, Review $review)
    {
        Gate::authorize('update', $review);

        $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000',
        ]);

        $review->update([
            'rating'  => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect()
            ->route('reviews.mine')
            ->with('success', 'Review updated successfully!');
    }

    /**
     * DELETE REVIEW
     */
    public function destroy(Review $review)
    {
        Gate::authorize('delete', $review);

        $review->delete();

        return redirect()
            ->route('reviews.mine')
            ->with('success', 'Review deleted successfully!');
    }
}
