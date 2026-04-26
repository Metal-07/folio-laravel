@extends('layouts.app')
@section('title', (isset($book) ? 'Edit' : 'Add') . ' Book — Folio')
@section('content')

<div style="max-width:680px;margin:0 auto;">
  <div class="breadcrumb">
    <a href="{{ route('books.index') }}" style="color:var(--text-muted);">Books</a> /
    @isset($book)<a href="{{ route('books.show',$book) }}" style="color:var(--text-muted);">{{ $book->title }}</a> / @endisset
    <span>{{ isset($book) ? 'Edit' : 'Add' }} Book</span>
  </div>
  <div class="page-header">
    <h1>{{ isset($book) ? 'Edit' : 'Add a' }} Book</h1>
    <p>{{ isset($book) ? 'Update the book details.' : 'Share a great book with the community.' }}</p>
  </div>

  <div style="background:#fff;border-radius:12px;padding:2rem;box-shadow:var(--shadow);">
    <form method="POST" action="{{ isset($book) ? route('books.update',$book) : route('books.store') }}" enctype="multipart/form-data">
      @csrf
      @isset($book)@method('PUT')@endisset

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
        <div class="form-group" style="grid-column:1/-1;">
          <label>Book Title *</label>
          <input type="text" name="title" value="{{ old('title', $book->title ?? '') }}" placeholder="Book title">
          @error('title')<div class="error-msg">{{ $message }}</div>@enderror
        </div>
        <div class="form-group" style="grid-column:1/-1;">
          <label>Author *</label>
          <input type="text" name="author" value="{{ old('author', $book->author ?? '') }}" placeholder="Author name">
          @error('author')<div class="error-msg">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
          <label>Genre</label>
          <select name="genre">
            @foreach($genres as $key => $label)
            <option value="{{ $key }}" {{ old('genre', $book->genre ?? 'fiction')==$key?'selected':'' }}>{{ $label }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label>Published Year</label>
          <input type="number" name="published_year" value="{{ old('published_year', $book->published_year ?? '') }}" placeholder="e.g. 1984">
        </div>
        <div class="form-group" style="grid-column:1/-1;">
          <label>Description</label>
          <textarea name="description" rows="5" placeholder="A brief description...">{{ old('description', $book->description ?? '') }}</textarea>
        </div>
        <div class="form-group">
          <label>ISBN</label>
          <input type="text" name="isbn" value="{{ old('isbn', $book->isbn ?? '') }}" placeholder="ISBN (optional)">
        </div>
        <div class="form-group">
          <label>Cover Image</label>
          <input type="file" name="cover_image" accept="image/*">
          @isset($book)@if($book->cover_image)<div style="margin-top:0.5rem;"><img src="{{ asset('storage/'.$book->cover_image) }}" style="height:80px;border-radius:4px;"></div>@endif@endisset
        </div>
      </div>

      <div style="display:flex;gap:0.75rem;margin-top:0.5rem;">
        <button type="submit" class="btn btn-primary">{{ isset($book) ? 'Update' : 'Add' }} Book</button>
        <a href="{{ isset($book) ? route('books.show',$book) : route('books.index') }}" class="btn btn-secondary">Cancel</a>
      </div>
    </form>
  </div>
</div>
@endsection
