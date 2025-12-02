<?php

namespace App\Providers;

use App\Auth\LegacyUserProvider;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Auth;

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
        // Register custom user provider untuk legacy database
        Auth::provider('legacy', function ($app, array $config) {
            return new LegacyUserProvider();
        });
    }
}
