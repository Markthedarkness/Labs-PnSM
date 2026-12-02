<?php

namespace App\Providers;

use App\Models\Blog;
use App\Policies\BlogPolicy;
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
        // Реєстрація політики для Blog
        Gate::policy(Blog::class, BlogPolicy::class);

        // Глобальне правило: адміністратор може все
        Gate::before(function ($user, string $ability) {
            return $user->hasRole('admin') ? true : null;


            Gate::define('viewStats', function ($user) {
                return $user->hasRole('admin');
            });
        });
    }
}
