<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class RouteServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        RateLimiter::for('firebase-login', function (Request $request) {
            $key = 'firebase-login:' . ($request->ip() ?? 'unknown');
            return Limit::perMinute(10)->by($key);
        });

        parent::boot();
    }
}


