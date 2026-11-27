<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::where('is_approved', true)->with('user')->latest()->get();
        return view('reviews', compact('reviews'));
    }
}