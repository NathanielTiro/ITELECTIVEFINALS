<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;

class ReviewController extends Controller
{
    public function index()
    {
        // ADMIN sees ALL reviews
        $reviews = Review::with(['user', 'car'])
            ->latest()
            ->get();

        return view('reviews.index', compact('reviews'));
    }
}
