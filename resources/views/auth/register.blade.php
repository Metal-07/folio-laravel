@extends('layouts.app')
@section('title', 'Join Folio — Book Review Community')
@section('content')
<div style="max-width:460px;margin:2rem auto;">
  <div style="text-align:center;margin-bottom:2rem;">
    <div style="font-size:2.5rem;margin-bottom:0.5rem;">✨</div>
    <h1 style="font-family:'Playfair Display',serif;font-size:1.8rem;font-weight:900;">Join Folio</h1>
    <p style="color:var(--text-muted);">Create your free account and start sharing reviews</p>
  </div>
  <div style="background:#fff;border-radius:12px;padding:2rem;box-shadow:var(--shadow);">
    <form method="POST" action="{{ route('register') }}">
      @csrf
      <div class="form-group">
        <label>Full Name</label>
        <input type="text" name="name" value="{{ old('name') }}" placeholder="Your name" required>
        @error('name')<div class="error-msg">{{ $message }}</div>@enderror
      </div>
      <div class="form-group">
        <label>Username</label>
        <input type="text" name="username" value="{{ old('username') }}" placeholder="Choose a username" required>
        @error('username')<div class="error-msg">{{ $message }}</div>@enderror
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" placeholder="your@email.com" required>
        @error('email')<div class="error-msg">{{ $message }}</div>@enderror
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" placeholder="Min 8 characters" required>
        @error('password')<div class="error-msg">{{ $message }}</div>@enderror
      </div>
      <div class="form-group">
        <label>Confirm Password</label>
        <input type="password" name="password_confirmation" placeholder="Confirm password" required>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;font-size:1rem;padding:0.7rem;margin-top:0.5rem;">Create Account</button>
    </form>
    <p style="text-align:center;margin-top:1.25rem;font-size:0.9rem;color:var(--text-muted);">Already a member? <a href="{{ route('login') }}">Sign in →</a></p>
  </div>
</div>
@endsection
