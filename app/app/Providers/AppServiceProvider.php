<?php

namespace App\Providers;

use App\Models\Newsitem;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('admin', function (User $user) {
            return $user->role === 'admin';
        });

        Gate::define('update', function (User $user, Newsitem $newsitem) {
            return $user->role === 'admin' || $newsitem->writer_id === $user->id;
        });
    }
}
