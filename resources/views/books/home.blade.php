@php use Illuminate\Support\Str; @endphp
@extends('layouts.app')
@section('title', 'Folio — Discover & Review Books')
@section('content')

<section style="text-align:center;padding:4rem 0 3rem;background:linear-gradient(135deg,#1a1208 0%,#3a2810 100%);margin:-2.5rem -1.5rem 2.5rem;border-radius:16px;color:var(--paper);">
  <p style="text-transform:uppercase;letter-spacing:4px;font-size:0.78rem;color:var(--amber);margin-bottom:1rem;">Welcome to Folio</p>
  <h1 style="font-family:'Playfair Display',serif;font-size:3.2rem;font-weight:900;line-height:1.15;max-width:640px;margin:0 auto 1rem;">Read. Review.<br><em>Connect.</em></h1>
  <p style="color:rgba(250,246,239,0.7);max-width:480px;margin:0 auto 2rem;font-size:1.05rem;">Join thousands of readers sharing honest reviews, building reading lists, and discovering their next great book.</p>
  <div style="display:flex;gap:0.75rem;justify-content:center;flex-wrap:wrap;">
    <a href="{{ route('books.index') }}" class="btn btn-primary" style="font-size:1rem;padding:0.7rem 1.75rem;">Browse Books</a>
    @guest<a href="{{ route('register') }}" class="btn btn-secondary" style="font-size:1rem;padding:0.7rem 1.75rem;">Join the Community</a>@endguest
  </div>
</section>

<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;margin-bottom:3rem;">
  <div class="stat-box"><div class="stat-num">{{ $stats['books'] }}</div><div class="stat-label">Books Listed</div></div>
  <div class="stat-box"><div class="stat-num">{{ $stats['reviews'] }}</div><div class="stat-label">Reviews Written</div></div>
  <div class="stat-box"><div class="stat-num">{{ $stats['members'] }}</div><div class="stat-label">Members</div></div>
</div>

@if($topBooks->count())
<section style="margin-bottom:3rem;">
  <div class="section-title">⭐ Top Rated Books <a href="{{ route('books.index', ['sort'=>'rating']) }}">See all →</a></div>
  <div class="grid-4">
    @foreach($topBooks as $book)
    <a href="{{ route('books.show', $book) }}" style="text-decoration:none;color:inherit;">
      <div class="card" style="height:100%;">
        <div class="book-cover">
          @if($book->cover_image)<img src="{{ asset('storage/'.$book->cover_image) }}" alt="{{ $book->title }}">
          @else<div class="book-cover-placeholder">📖</div>@endif
        </div>
        <div class="card-body">
          <div class="book-title">{{ $book->title }}</div>
          <div class="book-author">{{ $book->author }}</div>
          @if($book->reviews_avg_rating)
          <div style="display:flex;align-items:center;gap:0.4rem;margin-top:0.4rem;">
            <span class="stars">{{ str_repeat('★', round($book->reviews_avg_rating)) }}{{ str_repeat('☆', 5-round($book->reviews_avg_rating)) }}</span>
            <span style="font-size:0.82rem;color:var(--text-muted);">{{ number_format($book->reviews_avg_rating,1) }}</span>
          </div>
          @endif
        </div>
      </div>
    </a>
    @endforeach
  </div>
</section>
@endif

<section style="margin-bottom:3rem;">
  <div class="section-title">📚 Recently Added <a href="{{ route('books.index') }}">All books →</a></div>
  @if($recentBooks->count())
  <div class="grid-4">
    @foreach($recentBooks as $book)
    <a href="{{ route('books.show', $book) }}" style="text-decoration:none;color:inherit;">
      <div class="card" style="height:100%;">
        <div class="book-cover">
          @if($book->cover_image)<img src="{{ asset('storage/'.$book->cover_image) }}" alt="{{ $book->title }}">
          @else<div class="book-cover-placeholder">📖</div>@endif
        </div>
        <div class="card-body">
          <div class="book-title">{{ $book->title }}</div>
          <div class="book-author">{{ $book->author }}</div>
          @if($book->reviews_avg_rating)
          <div style="margin-top:0.4rem;">
            <span class="stars" style="font-size:0.85rem;">{{ str_repeat('★', round($book->reviews_avg_rating)) }}{{ str_repeat('☆', 5-round($book->reviews_avg_rating)) }}</span>
          </div>
          @else<div style="font-size:0.78rem;color:var(--text-muted);margin-top:0.4rem;">No reviews yet</div>@endif
        </div>
      </div>
    </a>
    @endforeach
  </div>
  @else
  <div class="empty-state"><div class="empty-icon">📚</div><p>No books yet. Be the first to add one!</p>
    @auth<a href="{{ route('books.create') }}" class="btn btn-primary">Add a Book</a>
    @else<a href="{{ route('register') }}" class="btn btn-primary">Join & Add Books</a>@endauth
  </div>
  @endif
</section>

@if($recentReviews->count())
<section>
  <div class="section-title">💬 Latest Reviews <a href="{{ route('community') }}">Community →</a></div>
  <div style="display:flex;flex-direction:column;gap:1rem;">
    @foreach($recentReviews as $review)
    <div class="review-card">
      <div style="display:flex;align-items:flex-start;gap:0.75rem;margin-bottom:0.6rem;">
        <div class="avatar avatar-sm" style="flex-shrink:0;">{{ strtoupper(substr($review->user->username,0,1)) }}</div>
        <div style="flex:1;">
          <div style="display:flex;align-items:center;gap:0.5rem;flex-wrap:wrap;">
            <a href="{{ route('profile.show', $review->user->username) }}" style="font-weight:600;font-size:0.9rem;color:var(--ink);">{{ $review->user->username }}</a>
            <span style="color:var(--text-muted);font-size:0.82rem;">reviewed</span>
            <a href="{{ route('books.show', $review->book) }}" style="font-weight:600;font-size:0.9rem;">{{ $review->book->title }}</a>
          </div>
          <div style="display:flex;align-items:center;gap:0.5rem;margin-top:0.2rem;">
            <span class="stars" style="font-size:0.85rem;">{{ str_repeat('★',$review->rating) }}{{ str_repeat('☆',5-$review->rating) }}</span>
            <span style="font-size:0.78rem;color:var(--text-muted);">{{ $review->created_at->diffForHumans() }}</span>
          </div>
        </div>
      </div>
      <div style="font-family:'Playfair Display',serif;font-weight:700;margin-bottom:0.3rem;">{{ $review->title }}</div>
      <div style="font-size:0.92rem;color:#3a2e1a;line-height:1.7;">{{ Str::words($review->body, 40) }}</div>
    </div>
    @endforeach
  </div>
</section>
@endif
@endsection
