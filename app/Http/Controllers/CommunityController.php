<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Review;
use Illuminate\Http\Request;

class CommunityController extends Controller
{
    public function index()
    {
        $members = User::withCount('reviews')
            ->orderByDesc('reviews_count')
            ->take(12)
            ->get();

        $recentReviews = Review::with(['book', 'user'])
            ->latest()
            ->take(10)
            ->get();

        return view('community.index', compact('members', 'recentReviews'));
    }
}
