@extends('layouts.app')
@section('title', 'Community — Folio')
@section('content')
<div class="page-header"><h1>Community</h1><p>Meet our passionate readers and see what they're reviewing.</p></div>

<div style="display:grid;grid-template-columns:1fr 340px;gap:2rem;align-items:start;">
  <div>
    <div class="section-title">Latest Reviews</div>
    <div style="display:flex;flex-direction:column;gap:1rem;">
      @forelse($recentReviews as $review)
      <div class="review-card">
        <div style="display:flex;align-items:flex-start;gap:0.75rem;margin-bottom:0.6rem;">
          <div class="avatar avatar-sm" style="flex-shrink:0;">{{ strtoupper(substr($review->user->username,0,1)) }}</div>
          <div style="flex:1;">
            <div style="display:flex;align-items:center;gap:0.5rem;flex-wrap:wrap;">
              <a href="{{ route('profile.show',$review->user->username) }}" style="font-weight:600;font-size:0.9rem;color:var(--ink);">{{ $review->user->username }}</a>
              <span style="color:var(--text-muted);font-size:0.82rem;">reviewed</span>
              <a href="{{ route('books.show',$review->book) }}" style="font-weight:600;font-size:0.9rem;">{{ $review->book->title }}</a>
            </div>
            <div style="display:flex;align-items:center;gap:0.5rem;margin-top:0.2rem;">
              <span class="stars" style="font-size:0.82rem;">{{ str_repeat('★',$review->rating) }}{{ str_repeat('☆',5-$review->rating) }}</span>
              <span style="font-size:0.78rem;color:var(--text-muted);">{{ $review->created_at->diffForHumans() }}</span>
            </div>
          </div>
        </div>
        <div style="font-family:'Playfair Display',serif;font-weight:700;margin-bottom:0.3rem;">{{ $review->title }}</div>
        <div style="font-size:0.92rem;color:#3a2e1a;line-height:1.7;">{{ Str::words($review->body,50) }}</div>
        <div style="margin-top:0.5rem;"><a href="{{ route('books.show',$review->book) }}#review-{{ $review->id }}" style="font-size:0.85rem;">Read full review →</a></div>
      </div>
      @empty
      <div class="empty-state"><div class="empty-icon">💬</div><p>No reviews yet.</p></div>
      @endforelse
    </div>
  </div>

  <div>
    <div class="section-title" style="font-size:1.1rem;">Top Members</div>
    <div style="background:#fff;border-radius:12px;box-shadow:var(--shadow);overflow:hidden;">
      @forelse($members as $member)
      <a href="{{ route('profile.show',$member->username) }}" style="display:flex;align-items:center;gap:0.85rem;padding:0.85rem 1.1rem;border-bottom:1px solid var(--border);text-decoration:none;color:inherit;">
        <div class="avatar avatar-sm" style="flex-shrink:0;background:var(--cream);color:var(--amber);font-weight:700;">{{ strtoupper(substr($member->username,0,1)) }}</div>
        <div style="flex:1;">
          <div style="font-weight:600;font-size:0.9rem;color:var(--ink);">{{ $member->username }}</div>
          <div style="font-size:0.78rem;color:var(--text-muted);">{{ $member->reviews_count }} review{{ $member->reviews_count!=1?'s':'' }}</div>
        </div>
        @if($loop->first)<span style="font-size:0.75rem;background:var(--amber);color:#fff;padding:0.15rem 0.5rem;border-radius:10px;">Top</span>@endif
      </a>
      @empty
      <div style="padding:1.5rem;text-align:center;color:var(--text-muted);">No members yet.</div>
      @endforelse
    </div>

    <div style="margin-top:1.5rem;background:#fff;border-radius:12px;padding:1.25rem;box-shadow:var(--shadow);text-align:center;">
      <div style="font-size:2rem;margin-bottom:0.5rem;">📖</div>
      <p style="font-size:0.9rem;color:var(--text-muted);margin-bottom:1rem;">Share your love of books with thousands of readers.</p>
      @guest<a href="{{ route('register') }}" class="btn btn-primary" style="width:100%;justify-content:center;">Join Folio Free</a>
      @else<a href="{{ route('books.create') }}" class="btn btn-primary" style="width:100%;justify-content:center;">+ Add a Book</a>@endguest
    </div>
  </div>
</div>
@endsection
