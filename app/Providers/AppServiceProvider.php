<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Super Administrators implicitly pass every permission check.
        Gate::before(function (?User $user) {
            return $user?->hasRole('Super Administrator') ? true : null;
        });
    }
}
