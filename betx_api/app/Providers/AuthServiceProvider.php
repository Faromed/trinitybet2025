<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use App\Models\User;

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
        // Définit une "Gate" nommée 'is-admin'
        Gate::define('is-admin', function (User $user) {
            return $user->role === 'admin';
        });

        // NOTE: N'oubliez pas d'ajouter au moins un utilisateur en BDD avec role = 'admin'
    }
}
