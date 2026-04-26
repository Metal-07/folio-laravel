<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, Book $book)
    {
        $data = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'title'  => 'required|max:200',
            'body'   => 'required|string',
        ]);

        Review::updateOrCreate(
            ['book_id' => $book->id, 'user_id' => Auth::id()],
            $data
        );

        return redirect()->route('books.show', $book)->with('success', 'Your review has been saved!');
    }

    public function destroy(Review $review)
    {
        abort_unless(Auth::id() === $review->user_id || Auth::user()->is_admin, 403);
        $book = $review->book;
        $review->delete();
        return redirect()->route('books.show', $book)->with('success', 'Review deleted.');
    }

    public function like(Review $review)
    {
        $user = Auth::user();
        if ($review->likes()->where('user_id', $user->id)->exists()) {
            $review->likes()->detach($user->id);
            $liked = false;
        } else {
            $review->likes()->attach($user->id);
            $liked = true;
        }
        return redirect()->back();
    }
}
