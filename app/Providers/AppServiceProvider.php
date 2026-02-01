<?php

namespace App\Providers;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Cache\RateLimiting\Limit;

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
        // Logout rate limiter
        RateLimiter::for('logout', function ($request) {
            // Use user ID if authenticated, fallback to IP
            $userId = $request->attributes->get('user_id') ?? $request->ip();
            return Limit::perMinute(10)->by($userId);
        });

        RateLimiter::for('login', function ($request) {
            $email = (string) $request->input('txtEmail'); 
            $ip = $request->ip(); // client IP
            $key = sha1($email . '|' . $ip); // combine email + IP
            return Limit::perMinute(5)->by($key);
        });

        RateLimiter::for('check-api', function ($request) {
            $txtApiKey = (string) $request->input('txtApiKey'); 
            $ip = $request->ip(); // client IP
            $key = sha1($txtApiKey . '|' . $ip); 
            return Limit::perMinute(5)->by($key);
        });

        RateLimiter::for('recover-account', function ($request) {
            // Use user ID if authenticated, fallback to IP
            $userId = $request->attributes->get('user_id') ?? $request->ip();
            return Limit::perMinute(3)->by($userId);
        });

        RateLimiter::for('create-account', function ($request) {
            // Use user ID if authenticated, fallback to IP
            $userId = $request->attributes->get('user_id') ?? $request->ip();
            return Limit::perMinute(3)->by($userId);
        });

        // Authenticated API endpoints (general)
        RateLimiter::for('limit-api-auth', function ($request) {
            $userId = $request->attributes->get('user_id') ?? $request->ip();
            return Limit::perMinute(60)->by($userId); // 60 requests per minute per user
        });


        // create Admin limiter 
        RateLimiter::for('create-admin', function ($request) {
            $userId = $request->attributes->get('user_id') ?? $request->ip();
            return Limit::perMinute(5)->by($userId);
        });


    }
}
