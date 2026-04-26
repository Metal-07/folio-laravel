@extends('layouts.app')
@section('title', 'Sign In — Folio')
@section('content')
<div style="max-width:420px;margin:2rem auto;">
  <div style="text-align:center;margin-bottom:2rem;">
    <div style="font-size:2.5rem;margin-bottom:0.5rem;">📚</div>
    <h1 style="font-family:'Playfair Display',serif;font-size:1.8rem;font-weight:900;">Welcome back</h1>
    <p style="color:var(--text-muted);">Sign in to your Folio account</p>
  </div>
  <div style="background:#fff;border-radius:12px;padding:2rem;box-shadow:var(--shadow);">
    <form method="POST" action="{{ route('login') }}">
      @csrf
      @if($errors->any())<div class="alert alert-error">Invalid email or password.</div>@endif
      <div class="form-group"><label>Email</label><input type="email" name="email" value="{{ old('email') }}" placeholder="your@email.com" required></div>
      <div class="form-group"><label>Password</label><input type="password" name="password" placeholder="Password" required></div>
      <div style="display:flex;align-items:center;gap:0.5rem;margin-bottom:1rem;">
        <input type="checkbox" name="remember" id="remember">
        <label for="remember" style="margin:0;font-size:0.85rem;font-weight:400;">Remember me</label>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;font-size:1rem;padding:0.7rem;">Sign In</button>
    </form>
    <p style="text-align:center;margin-top:1.25rem;font-size:0.9rem;color:var(--text-muted);">Don't have an account? <a href="{{ route('register') }}">Join Folio free →</a></p>
  </div>
</div>
@endsection
