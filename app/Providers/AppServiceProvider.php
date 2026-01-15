<?php

namespace App\Providers;

use App\Repositories\Contracts\OtpRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Repositories\Contracts\PasswordResetRepositoryInterface;
use App\Repositories\Eloquent\OtpRepository;
use App\Repositories\Eloquent\UserRepository;
use App\Repositories\Eloquent\PasswordResetRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // ربط العقد بالتنفيذ
        $this->app->bind(
            UserRepositoryInterface::class,
            UserRepository::class
        );
        $this->app->bind(
            OtpRepositoryInterface::class,
            OtpRepository::class
        );

        $this->app->bind(
            PasswordResetRepositoryInterface::class,
            PasswordResetRepository::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Fix SSL certificate issue for OAuth in local development
        if (app()->environment('local')) {
            // Configure Guzzle HTTP client to skip SSL verification for Socialite
            $this->app->singleton(\GuzzleHttp\Client::class, function () {
                return new \GuzzleHttp\Client([
                    'verify' => false, // Disable SSL verification in local development only
                ]);
            });
        }
    }
}
