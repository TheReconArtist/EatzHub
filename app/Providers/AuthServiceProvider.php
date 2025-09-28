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
        // Registrar políticas
        
        // Definir gates para los diferentes roles
        Gate::define('admin', function ($user) {
            return $user->role === 'admin';
        });
        
        Gate::define('restaurant', function ($user) {
            return $user->role === 'restaurant';
        });
        
        Gate::define('seller', function ($user) {
            return $user->role === 'seller';
        });
        
        Gate::define('customer', function ($user) {
            return $user->role === 'customer';
        });
    }
} 