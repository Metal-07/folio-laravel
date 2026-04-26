@php use Illuminate\Support\Str; @endphp
@extends('layouts.app')
@section('title', $targetUser->username . "'s Profile — Folio")
@section('content')

<div style="background:linear-gradient(135deg,#1a1208,#3a2810);border-radius:16px;padding:2.5rem;margin-bottom:2rem;color:var(--paper);display:flex;align-items:center;gap:2rem;flex-wrap:wrap;">
  <div class="avatar avatar-lg" style="background:var(--amber);color:#fff;font-size:2rem;flex-shrink:0;">
    @if($profile->avatar)<img src="{{ asset('storage/'.$profile->avatar) }}" alt="{{ $targetUser->username }}" style="width:80px;height:80px;border-radius:50%;object-fit:cover;">
    @else{{ strtoupper(substr($targetUser->username,0,1)) }}@endif
  </div>
  <div style="flex:1;">
    <h1 style="font-family:'Playfair Display',serif;font-size:1.8rem;font-weight:900;margin-bottom:0.2rem;">{{ $targetUser->username }}</h1>
    <p style="color:rgba(250,246,239,0.7);margin-bottom:0.3rem;">{{ $targetUser->name }}</p>
    @if($profile->bio)<p style="color:rgba(250,246,239,0.8);font-size:0.95rem;max-width:500px;">{{ $profile->bio }}</p>@endif
    <div style="display:flex;gap:1.5rem;margin-top:0.75rem;flex-wrap:wrap;">
      <span style="color:rgba(250,246,239,0.7);font-size:0.85rem;">📚 <strong style="color:var(--paper);">{{ $profile->books_read }}</strong> books reviewed</span>
      @if($profile->favorite_genre)<span style="color:rgba(250,246,239,0.7);font-size:0.85rem;">❤️ Loves <strong style="color:var(--paper);">{{ $profile->genre_label }}</strong></span>@endif
      @if($profile->average_rating_given)<span style="color:rgba(250,246,239,0.7);font-size:0.85rem;">⭐ Avg rating: <strong style="color:var(--paper);">{{ $profile->average_rating_given }}</strong></span>@endif
      <span style="color:rgba(250,246,239,0.7);font-size:0.85rem;">🗓 Joined {{ $targetUser->created_at->format('M Y') }}</span>
    </div>
  </div>
  @auth @if(auth()->id() === $targetUser->id)
  <a href="{{ route('profile.edit') }}" class="btn btn-secondary" style="flex-shrink:0;">✏️ Edit Profile</a>
  @endif @endauth
</div>

@if($profile->reading_goal)
<div style="background:#fff;border-radius:12px;padding:1.25rem;box-shadow:var(--shadow);margin-bottom:2rem;">
  <div style="display:flex;justify-content:space-between;margin-bottom:0.5rem;">
    <span style="font-weight:600;font-size:0.9rem;">Reading Goal</span>
    <span style="font-size:0.85rem;color:var(--text-muted);">{{ $profile->books_read }} / {{ $profile->reading_goal }} books</span>
  </div>
  <div class="progress-bar-wrap"><div class="progress-bar-fill" style="width:{{ min(100, $profile->books_read / max(1,$profile->reading_goal) * 100) }}%;"></div></div>
</div>
@endif

{{-- REVIEWS --}}
<div class="section-title">Reviews ({{ $reviews->count() }})</div>
@if($reviews->count())
<div style="display:flex;flex-direction:column;gap:1rem;margin-bottom:2rem;">
  @foreach($reviews as $review)
  <div class="review-card">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:0.5rem;">
      <a href="{{ route('books.show',$review->book) }}" style="font-family:'Playfair Display',serif;font-weight:700;font-size:1.05rem;color:var(--ink);">{{ $review->book->title }}</a>
      <span class="stars" style="font-size:0.9rem;">{{ str_repeat('★',$review->rating) }}{{ str_repeat('☆',5-$review->rating) }}</span>
    </div>
    <div style="font-size:0.8rem;color:var(--text-muted);margin-bottom:0.5rem;">by {{ $review->book->author }} · {{ $review->created_at->format('M j, Y') }}</div>
    <div style="font-family:'Playfair Display',serif;font-weight:700;margin-bottom:0.3rem;">{{ $review->title }}</div>
    <div style="font-size:0.92rem;color:#3a2e1a;line-height:1.7;">{{ Str::words($review->body,50) }} <a href="{{ route('books.show',$review->book) }}#review-{{ $review->id }}" style="font-size:0.85rem;">Read more →</a></div>
  </div>
  @endforeach
</div>
@else<div class="empty-state"><div class="empty-icon">💬</div><p>No reviews yet.</p></div>@endif

{{-- READING LIST --}}
@foreach(['want'=>'📌 Want to Read','reading'=>'📖 Currently Reading','read'=>'✅ Read'] as $status=>$label)
@if($readingByStatus[$status]->count())
<div class="section-title" style="font-size:1.1rem;margin-top:1.5rem;">{{ $label }} ({{ $readingByStatus[$status]->count() }})</div>
<div class="grid-4" style="margin-bottom:1.5rem;">
  @foreach($readingByStatus[$status] as $entry)
  <a href="{{ route('books.show',$entry->book) }}" style="text-decoration:none;color:inherit;">
    <div class="card"><div class="book-cover">@if($entry->book->cover_image)<img src="{{ asset('storage/'.$entry->book->cover_image) }}" alt="{{ $entry->book->title }}">@else<div class="book-cover-placeholder">📖</div>@endif</div>
    <div class="card-body"><div class="book-title">{{ $entry->book->title }}</div><div class="book-author">{{ $entry->book->author }}</div></div></div>
  </a>
  @endforeach
</div>
@endif
@endforeach
@endsection
