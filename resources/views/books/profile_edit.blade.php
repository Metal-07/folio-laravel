@extends('layouts.app')
@section('title', 'Edit Profile — Folio')
@section('content')
<div style="max-width:600px;margin:0 auto;">
  <div class="page-header"><h1>Edit Profile</h1><p>Update your public profile information.</p></div>
  <div style="background:#fff;border-radius:12px;padding:2rem;box-shadow:var(--shadow);">
    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
      @csrf @method('PUT')
      <div class="form-group"><label>Bio</label><textarea name="bio" rows="4" placeholder="Tell the community about yourself...">{{ old('bio',$profile->bio) }}</textarea></div>
      <div class="form-group"><label>Avatar</label><input type="file" name="avatar" accept="image/*">
        @if($profile->avatar)<div style="margin-top:0.5rem;"><img src="{{ asset('storage/'.$profile->avatar) }}" style="height:60px;border-radius:50%;"></div>@endif
      </div>
      <div class="form-group"><label>Favorite Genre</label>
        <select name="favorite_genre"><option value="">— Select —</option>
          @foreach($genres as $key=>$label)<option value="{{ $key }}" {{ old('favorite_genre',$profile->favorite_genre)==$key?'selected':'' }}>{{ $label }}</option>@endforeach
        </select>
      </div>
      <div class="form-group"><label>Website</label><input type="url" name="website" value="{{ old('website',$profile->website) }}" placeholder="https://yourwebsite.com"></div>
      <div class="form-group"><label>Annual Reading Goal</label><input type="number" name="reading_goal" value="{{ old('reading_goal',$profile->reading_goal) }}" placeholder="e.g. 24" min="0"></div>
      <div style="display:flex;gap:0.75rem;">
        <button type="submit" class="btn btn-primary">Save Changes</button>
        <a href="{{ route('profile.show',auth()->user()->username) }}" class="btn btn-secondary">Cancel</a>
      </div>
    </form>
  </div>
</div>
@endsection
