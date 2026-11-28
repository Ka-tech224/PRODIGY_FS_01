<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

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
        $this->configurePasswordDefaults();
        $this->configureUrlScheme();
    }

    /**
     * Define the single password policy used by every rule that calls
     * Password::defaults() (registration now, password change later).
     */
    private function configurePasswordDefaults(): void
    {
        Password::defaults(function (): Password {
            return Password::min(8)
                ->mixedCase()
                ->numbers()
                ->symbols()
                // Checks the Have I Been Pwned database in production only,
                // so local development and tests never make network calls.
                ->when(
                    app()->isProduction(),
                    fn (Password $rule): Password => $rule->uncompromised(),
                );
        });
    }

    /**
     * Force HTTPS URL generation in production (unchanged behavior).
     */
    private function configureUrlScheme(): void
    {
        if (app()->isProduction()) {
            URL::forceHttps();
        }
    }
}