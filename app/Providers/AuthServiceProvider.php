<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        //
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        Gate::define('admin', function ($user) {
            return $user->role === 'admin';
        });

        // The analytics pages call authorize() on these; without a definition every user, admins included, got a 403.
        Gate::define('viewAnalytics', fn ($user) => ($user->role ?? null) === 'admin');
        Gate::define('exportAnalytics', fn ($user) => ($user->role ?? null) === 'admin');
    }
}
