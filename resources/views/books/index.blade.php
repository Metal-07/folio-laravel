@php use Illuminate\Support\Str; @endphp
@extends('layouts.app')
@section('title', 'Browse Books — Folio')
@section('content')

<div class="page-header">
  <h1>Browse Books</h1>
  <p>{{ $books->count() }} book{{ $books->count() != 1 ? 's' : '' }} in our library</p>
</div>

<form method="GET" class="search-bar">
  <div class="form-group" style="flex:2;"><input type="text" name="q" value="{{ request('q') }}" placeholder="Search books, authors..."></div>
  <div class="form-group" style="flex:1;">
    <select name="genre">
      <option value="">All Genres</option>
      @foreach($genres as $key => $label)
      <option value="{{ $key }}" {{ request('genre')==$key?'selected':'' }}>{{ $label }}</option>
      @endforeach
    </select>
  </div>
  <div style="display:flex;gap:0.5rem;">
    <button type="submit" class="btn btn-primary">Search</button>
    <a href="{{ route('books.index') }}" class="btn btn-secondary">Clear</a>
  </div>
</form>

<div style="display:flex;align-items:center;gap:0.5rem;margin-bottom:1.5rem;flex-wrap:wrap;">
  <span style="font-size:0.85rem;color:var(--text-muted);">Sort by:</span>
  @foreach(['newest'=>'Newest','rating'=>'Top Rated','reviews'=>'Most Reviewed','title'=>'A–Z'] as $key=>$label)
  <a href="?{{ http_build_query(array_merge(request()->except('sort'),['sort'=>$key])) }}" class="btn btn-sm {{ $sort==$key?'btn-primary':'btn-secondary' }}">{{ $label }}</a>
  @endforeach
  @auth<a href="{{ route('books.create') }}" class="btn btn-sm btn-outline" style="margin-left:auto;">+ Add Book</a>@endauth
</div>

@if($books->count())
<div class="grid-4">
  @foreach($books as $book)
  <a href="{{ route('books.show', $book) }}" style="text-decoration:none;color:inherit;">
    <div class="card" style="height:100%;display:flex;flex-direction:column;">
      <div class="book-cover">
        @if($book->cover_image)<img src="{{ asset('storage/'.$book->cover_image) }}" alt="{{ $book->title }}">
        @else<div class="book-cover-placeholder">📖</div>@endif
      </div>
      <div class="card-body" style="flex:1;display:flex;flex-direction:column;">
        <div class="book-title">{{ $book->title }}</div>
        <div class="book-author">by {{ $book->author }}</div>
        @if($book->description)<div style="font-size:0.82rem;color:var(--text-muted);margin-bottom:0.5rem;line-height:1.5;">{{ Str::words($book->description,15) }}</div>@endif
        <div style="margin-top:auto;">
          @if($book->reviews_avg_rating)
          <div style="display:flex;align-items:center;gap:0.4rem;margin-bottom:0.4rem;">
            <span class="stars" style="font-size:0.82rem;">{{ str_repeat('★',round($book->reviews_avg_rating)) }}{{ str_repeat('☆',5-round($book->reviews_avg_rating)) }}</span>
            <span style="font-size:0.78rem;color:var(--text-muted);">{{ number_format($book->reviews_avg_rating,1) }} ({{ $book->reviews_count }})</span>
          </div>
          @else<div style="font-size:0.78rem;color:var(--text-muted);margin-bottom:0.4rem;">No reviews yet</div>@endif
          <span class="genre-badge">{{ \App\Models\Book::GENRES[$book->genre] ?? $book->genre }}</span>
        </div>
      </div>
    </div>
  </a>
  @endforeach
</div>
@else
<div class="empty-state"><div class="empty-icon">🔍</div><p>No books found.</p><a href="{{ route('books.index') }}" class="btn btn-secondary">Clear search</a></div>
@endif
@endsection
