<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserProfile;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show(string $username)
    {
        $targetUser = User::where('username', $username)->firstOrFail();
        $profile    = UserProfile::firstOrCreate(['user_id' => $targetUser->id]);
        $reviews    = $targetUser->reviews()->with('book')->latest()->get();

        $readingList = $targetUser->readingList()->with('book')->latest()->get();
        $readingByStatus = [
            'want'    => $readingList->where('status', 'want'),
            'reading' => $readingList->where('status', 'reading'),
            'read'    => $readingList->where('status', 'read'),
        ];

        return view('books.profile', compact('targetUser', 'profile', 'reviews', 'readingByStatus'));
    }

    public function edit()
    {
        $profile = UserProfile::firstOrCreate(['user_id' => Auth::id()]);
        $genres  = Book::GENRES;
        return view('books.profile_edit', compact('profile', 'genres'));
    }

    public function update(Request $request)
    {
        $profile = UserProfile::firstOrCreate(['user_id' => Auth::id()]);

        $data = $request->validate([
            'bio'           => 'nullable|max:500',
            'avatar'        => 'nullable|image|max:2048',
            'favorite_genre'=> 'nullable|in:' . implode(',', array_keys(Book::GENRES)),
            'website'       => 'nullable|url',
            'reading_goal'  => 'nullable|integer|min:0',
        ]);

        if ($request->hasFile('avatar')) {
            if ($profile->avatar) Storage::disk('public')->delete($profile->avatar);
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $profile->update($data);
        return redirect()->route('profile.show', Auth::user()->username)->with('success', 'Profile updated!');
    }
}
