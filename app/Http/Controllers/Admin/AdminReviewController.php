<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\User;

class AdminReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::with('user')->latest()->paginate(10);
        return view('admin.reviews.index', compact('reviews'));
    }

    // নতুন রিভিউ ফর্ম দেখানোর জন্য
    public function create()
    {
        $users = User::all(); // কোন ইউজারের নামে রিভিউ দেওয়া হবে তা সিলেক্ট করার জন্য
        return view('admin.reviews.create', compact('users'));
    }

    // অ্যাডমিন প্যানেল থেকে রিভিউ সেভ করার জন্য
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000',
            'is_approved' => 'required|boolean',
        ]);

        Review::create([
            'user_id' => $request->user_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
            'is_approved' => $request->is_approved,
        ]);

        return redirect()->route('admin.reviews.index')->with('success', 'Review added successfully by admin.');
    }

    public function edit(Review $review)
    {
        $users = User::all();
        return view('admin.reviews.edit', compact('review', 'users'));
    }

    public function update(Request $request, Review $review)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string',
            'is_approved' => 'required|boolean',
        ]);

        $review->update($request->all());

        return redirect()->route('admin.reviews.index')->with('success', 'Review updated successfully.');
    }

    public function destroy(Review $review)
    {
        $review->delete();
        return redirect()->route('admin.reviews.index')->with('success', 'Review deleted successfully.');
    }
}