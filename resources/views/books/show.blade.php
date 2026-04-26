@extends('layouts.app')
@section('title', $book->title . ' — Folio')
@section('content')

<div class="breadcrumb"><a href="{{ route('books.index') }}" style="color:var(--text-muted);">Books</a> / <span>{{ $book->title }}</span></div>

<div style="display:grid;grid-template-columns:220px 1fr;gap:2.5rem;margin-bottom:3rem;align-items:start;">
  <div>
    <div style="border-radius:12px;overflow:hidden;box-shadow:0 8px 32px rgba(0,0,0,0.18);aspect-ratio:2/3;background:var(--cream);">
      @if($book->cover_image)<img src="{{ asset('storage/'.$book->cover_image) }}" alt="{{ $book->title }}" style="width:100%;height:100%;object-fit:cover;">
      @else<div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:4rem;background:linear-gradient(135deg,var(--cream),var(--mist));">📖</div>@endif
    </div>

    @auth
    <div style="margin-top:1rem;">
      <form method="POST" action="{{ route('reading-list.update', $book) }}">
        @csrf
        <div style="font-size:0.82rem;font-weight:600;margin-bottom:0.5rem;color:var(--text-muted);">My Reading List:</div>
        <div style="display:flex;flex-direction:column;gap:0.4rem;">
          <button type="submit" name="status" value="want" class="btn btn-sm {{ $readingStatus=='want'?'btn-primary':'btn-secondary' }}" style="text-align:left;">📌 Want to Read</button>
          <button type="submit" name="status" value="reading" class="btn btn-sm {{ $readingStatus=='reading'?'btn-primary':'btn-secondary' }}" style="text-align:left;">📖 Currently Reading</button>
          <button type="submit" name="status" value="read" class="btn btn-sm {{ $readingStatus=='read'?'btn-primary':'btn-secondary' }}" style="text-align:left;">✅ Read It</button>
          @if($readingStatus)<button type="submit" name="status" value="remove" class="btn btn-sm btn-danger" style="text-align:left;">🗑 Remove</button>@endif
        </div>
      </form>
    </div>
    @endauth

    @auth
    @if(auth()->id() === $book->user_id || auth()->user()->is_admin)
    <div style="margin-top:1rem;display:flex;flex-direction:column;gap:0.5rem;">
      <a href="{{ route('books.edit', $book) }}" class="btn btn-secondary btn-sm">✏️ Edit Book</a>
      <form method="POST" action="{{ route('books.destroy', $book) }}" onsubmit="return confirm('Delete this book?')">
        @csrf @method('DELETE')
        <button type="submit" class="btn btn-danger btn-sm" style="width:100%;">🗑 Delete</button>
      </form>
    </div>
    @endif
    @endauth
  </div>

  <div>
    <div style="margin-bottom:0.5rem;">
      <span class="genre-badge">{{ $book->genre_label }}</span>
      @if($book->published_year)<span style="font-size:0.82rem;color:var(--text-muted);margin-left:0.5rem;">{{ $book->published_year }}</span>@endif
    </div>
    <h1 style="font-family:'Playfair Display',serif;font-size:2.2rem;font-weight:900;line-height:1.2;margin-bottom:0.4rem;">{{ $book->title }}</h1>
    <p style="font-size:1.1rem;color:var(--text-muted);margin-bottom:1.25rem;">by <strong style="color:var(--ink);">{{ $book->author }}</strong></p>

    <div style="display:flex;align-items:center;gap:1.5rem;margin-bottom:1.5rem;padding:1rem;background:#fff;border-radius:12px;box-shadow:var(--shadow);">
      @if($book->average_rating)
      <div style="text-align:center;">
        <div style="font-family:'Playfair Display',serif;font-size:3rem;font-weight:900;color:var(--amber);line-height:1;">{{ $book->average_rating }}</div>
        <div class="stars" style="font-size:1.1rem;">{{ str_repeat('★',round($book->average_rating)) }}{{ str_repeat('☆',5-round($book->average_rating)) }}</div>
        <div style="font-size:0.8rem;color:var(--text-muted);margin-top:0.2rem;">{{ $book->review_count }} review{{ $book->review_count!=1?'s':'' }}</div>
      </div>
      <div style="flex:1;">
        @foreach($ratingBreakdown as $score => $data)
        <div style="display:flex;align-items:center;gap:0.5rem;margin-bottom:0.3rem;">
          <span style="font-size:0.78rem;width:10px;text-align:right;">{{ $score }}</span>
          <span style="font-size:0.75rem;color:var(--amber);">★</span>
          <div class="progress-bar-wrap" style="flex:1;"><div class="progress-bar-fill" style="width:{{ $data['pct'] }}%;"></div></div>
          <span style="font-size:0.75rem;color:var(--text-muted);width:20px;">{{ $data['count'] }}</span>
        </div>
        @endforeach
      </div>
      @else<p style="color:var(--text-muted);font-size:0.9rem;">No ratings yet. Be the first to review!</p>@endif
    </div>

    @if($book->description)<h3 style="font-family:'Playfair Display',serif;font-size:1.1rem;margin-bottom:0.6rem;">About this Book</h3><p style="color:#3a2e1a;line-height:1.8;margin-bottom:1.5rem;">{{ $book->description }}</p>@endif
    @if($book->isbn)<p style="font-size:0.82rem;color:var(--text-muted);">ISBN: {{ $book->isbn }}</p>@endif
    @if($book->user)<p style="font-size:0.82rem;color:var(--text-muted);margin-top:0.3rem;">Added by <a href="{{ route('profile.show', $book->user->username) }}">{{ $book->user->username }}</a></p>@endif
  </div>
</div>

{{-- WRITE REVIEW --}}
@auth
<div id="write-review" style="background:#fff;border-radius:12px;padding:1.75rem;box-shadow:var(--shadow);margin-bottom:2.5rem;">
  <h2 style="font-family:'Playfair Display',serif;font-size:1.3rem;margin-bottom:1.25rem;">{{ $userReview ? 'Edit Your Review' : 'Write a Review' }}</h2>
  <form method="POST" action="{{ route('reviews.store', $book) }}">
    @csrf
    <div class="form-group">
      <label>Your Rating</label>
      <div class="star-rating-widget">
        @for($i=5;$i>=1;$i--)
        <input type="radio" name="rating" id="star{{$i}}" value="{{$i}}" {{ old('rating', $userReview?->rating)==$i?'checked':'' }}>
        <label for="star{{$i}}" title="{{$i}} star">★</label>
        @endfor
      </div>
      @error('rating')<div class="error-msg">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
      <label>Review Title</label>
      <input type="text" name="title" value="{{ old('title', $userReview?->title) }}" placeholder="Summarize your review">
      @error('title')<div class="error-msg">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
      <label>Your Review</label>
      <textarea name="body" rows="6" placeholder="Share your thoughts...">{{ old('body', $userReview?->body) }}</textarea>
      @error('body')<div class="error-msg">{{ $message }}</div>@enderror
    </div>
    <div style="display:flex;gap:0.75rem;">
      <button type="submit" class="btn btn-primary">{{ $userReview ? 'Update Review' : 'Post Review' }}</button>
      @if($userReview)
      <form method="POST" action="{{ route('reviews.destroy', $userReview) }}" onsubmit="return confirm('Delete your review?')">
        @csrf @method('DELETE')
        <button type="submit" class="btn btn-danger">Delete</button>
      </form>
      @endif
    </div>
  </form>
</div>
@else
<div style="text-align:center;padding:2rem;background:#fff;border-radius:12px;box-shadow:var(--shadow);margin-bottom:2.5rem;">
  <p style="margin-bottom:1rem;color:var(--text-muted);">Sign in to write a review</p>
  <a href="{{ route('login') }}" class="btn btn-primary">Sign In</a>
  <a href="{{ route('register') }}" class="btn btn-secondary" style="margin-left:0.5rem;">Create Account</a>
</div>
@endauth

{{-- ALL REVIEWS --}}
<section>
  <div class="section-title">Reviews ({{ $book->review_count }})</div>
  @if($book->reviews->count())
  <div style="display:flex;flex-direction:column;gap:1.25rem;">
    @foreach($book->reviews as $review)
    <div class="review-card" id="review-{{ $review->id }}">
      <div style="display:flex;align-items:flex-start;gap:0.75rem;margin-bottom:0.6rem;">
        <div class="avatar avatar-sm" style="flex-shrink:0;">{{ strtoupper(substr($review->user->username,0,1)) }}</div>
        <div style="flex:1;">
          <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:0.5rem;">
            <div>
              <a href="{{ route('profile.show',$review->user->username) }}" style="font-weight:600;font-size:0.9rem;color:var(--ink);">{{ $review->user->username }}</a>
              <span style="font-size:0.8rem;color:var(--text-muted);margin-left:0.5rem;">{{ $review->created_at->format('M j, Y') }}</span>
            </div>
            <span class="stars" style="font-size:1rem;">{{ str_repeat('★',$review->rating) }}{{ str_repeat('☆',5-$review->rating) }}</span>
          </div>
        </div>
      </div>
      <div style="font-family:'Playfair Display',serif;font-weight:700;font-size:1.05rem;margin-bottom:0.5rem;">{{ $review->title }}</div>
      <div style="font-size:0.92rem;color:#3a2e1a;line-height:1.7;">{{ $review->body }}</div>
      <div style="margin-top:0.75rem;display:flex;align-items:center;gap:0.75rem;">
        <span style="font-size:0.82rem;color:var(--text-muted);">{{ $review->like_count }} helpful</span>
        @auth
        @if(auth()->id() !== $review->user_id)
        <form method="POST" action="{{ route('reviews.like',$review) }}" style="display:inline;">@csrf
          <button type="submit" class="btn btn-sm btn-secondary">👍 Helpful</button>
        </form>
        @endif
        @if(auth()->user()->is_admin)
        <form method="POST" action="{{ route('reviews.destroy',$review) }}" onsubmit="return confirm('Delete?')" style="display:inline;">@csrf @method('DELETE')
          <button type="submit" class="btn btn-sm btn-danger">Delete</button>
        </form>
        @endif
        @endauth
      </div>
    </div>
    @endforeach
  </div>
  @else
  <div class="empty-state"><div class="empty-icon">💬</div><p>No reviews yet. Be the first!</p></div>
  @endif
</section>
@endsection
