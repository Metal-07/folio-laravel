<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Auto-create UserProfile when User is created
        \App\Models\User::created(function ($user) {
            \App\Models\UserProfile::firstOrCreate(['user_id' => $user->id]);
        });
    }
}
