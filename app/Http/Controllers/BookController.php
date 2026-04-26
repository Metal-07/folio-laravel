<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Review;
use App\Models\ReadingList;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function home()
    {
        $recentBooks = Book::withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->latest()
            ->take(8)
            ->get();

        $topBooks = Book::withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->orderByDesc('reviews_avg_rating')
            ->take(4)
            ->get()
            ->filter(fn($book) => $book->reviews_count >= 1);

        $recentReviews = Review::with(['book', 'user'])
            ->latest()
            ->take(5)
            ->get();

        $stats = [
            'books'   => Book::count(),
            'reviews' => Review::count(),
            'members' => \App\Models\User::count(),
        ];

        return view('books.home', compact('recentBooks', 'topBooks', 'recentReviews', 'stats'));
    }

    public function index(Request $request)
    {
        $query = Book::withAvg('reviews', 'rating')->withCount('reviews');

        if ($search = $request->get('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%$search%")
                  ->orWhere('author', 'like', "%$search%");
            });
        }

        if ($genre = $request->get('genre')) {
            $query->where('genre', $genre);
        }

        $sort = $request->get('sort', 'newest');
        match ($sort) {
            'rating'  => $query->orderByDesc('reviews_avg_rating'),
            'reviews' => $query->orderByDesc('reviews_count'),
            'title'   => $query->orderBy('title'),
            default   => $query->latest(),
        };

        $books  = $query->get();
        $genres = Book::GENRES;

        return view('books.index', compact('books', 'genres', 'sort'));
    }

    public function show(Book $book)
    {
        $book->load(['reviews.user', 'reviews.likes']);
        $userReview     = null;
        $readingStatus  = null;

        if (Auth::check()) {
            $userReview    = $book->reviews->where('user_id', Auth::id())->first();
            $readingEntry  = ReadingList::where('user_id', Auth::id())
                                        ->where('book_id', $book->id)->first();
            $readingStatus = $readingEntry?->status;
        }

        $ratingBreakdown = $book->rating_breakdown;

        return view('books.show', compact('book', 'userReview', 'readingStatus', 'ratingBreakdown'));
    }

    public function create()
    {
        $genres = Book::GENRES;
        return view('books.form', compact('genres'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'          => 'required|max:255',
            'author'         => 'required|max:255',
            'genre'          => 'required|in:' . implode(',', array_keys(Book::GENRES)),
            'description'    => 'nullable|string',
            'cover_image'    => 'nullable|image|max:2048',
            'published_year' => 'nullable|integer|min:1000|max:2099',
            'isbn'           => 'nullable|max:20',
        ]);

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        $data['user_id'] = Auth::id();
        $book = Book::create($data);

        return redirect()->route('books.show', $book)->with('success', "\"{$book->title}\" has been added!");
    }

    public function edit(Book $book)
    {
        abort_unless(Auth::id() === $book->user_id || Auth::user()->is_admin, 403);
        $genres = Book::GENRES;
        return view('books.form', compact('book', 'genres'));
    }

    public function update(Request $request, Book $book)
    {
        abort_unless(Auth::id() === $book->user_id || Auth::user()->is_admin, 403);

        $data = $request->validate([
            'title'          => 'required|max:255',
            'author'         => 'required|max:255',
            'genre'          => 'required|in:' . implode(',', array_keys(Book::GENRES)),
            'description'    => 'nullable|string',
            'cover_image'    => 'nullable|image|max:2048',
            'published_year' => 'nullable|integer|min:1000|max:2099',
            'isbn'           => 'nullable|max:20',
        ]);

        if ($request->hasFile('cover_image')) {
            if ($book->cover_image) Storage::disk('public')->delete($book->cover_image);
            $data['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        $book->update($data);
        return redirect()->route('books.show', $book)->with('success', 'Book updated!');
    }

    public function destroy(Book $book)
    {
        abort_unless(Auth::id() === $book->user_id || Auth::user()->is_admin, 403);
        if ($book->cover_image) Storage::disk('public')->delete($book->cover_image);
        $book->delete();
        return redirect()->route('books.index')->with('success', 'Book deleted.');
    }
}
