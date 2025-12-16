<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Review;
use App\Models\Car;
use Illuminate\Support\Facades\Gate;




class ReviewController extends Controller
{
    
    /**
     * ADMIN / ALL REVIEWS
     */
    public function index()
    {
        $reviews = Review::with('user', 'car')->latest()->get();
        return view('reviews.index', compact('reviews'));
    }

    /**
     * USER: MY REVIEWS (THIS IS WHAT YOU NEED)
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
     * SHOW SINGLE REVIEW
     */
    public function show(Review $review)
    {
        return view('reviews.show', compact('review'));
    }

    /**
     * CREATE REVIEW FORM
     */
    public function create()
    {
        $cars = Car::all();
        return view('reviews.create', compact('cars'));
    }

    /**
     * STORE REVIEW
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'car_id' => 'required|exists:cars,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        Review::create([
            'user_id' => Auth::id(),
            'car_id'  => $validated['car_id'],
            'rating'  => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
        ]);

        return redirect()
            ->route('reviews.mine')
            ->with('success', 'Review created successfully');
    }

    /**
     * EDIT REVIEW
     */
    public function edit(Review $review)
    {
          Gate::authorize('update', $review);

        $cars = Car::all();
        return view('reviews.edit', compact('review', 'cars'));
    }

    /**
     * UPDATE REVIEW
     */
    public function update(Request $request, Review $review)
    {
           Gate::authorize('update', $review);

        $validated = $request->validate([
            'car_id' => 'required|exists:cars,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $review->update($validated);

        return redirect()
            ->route('reviews.mine')
            ->with('success', 'Review updated successfully');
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
            ->with('success', 'Review deleted successfully');
    }
}
