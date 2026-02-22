<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use App\Domain\Auth\FirebaseTokenVerifier;
use App\Domain\Users\UserRepository;
use App\Domain\Templates\HtmlSanitizer;

use App\Infrastructure\Firebase\KreaitFirebaseTokenVerifier;
use App\Infrastructure\Persistence\Eloquent\EloquentUserRepository;
use App\Infrastructure\Sanitization\PurifierHtmlSanitizer;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;



class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
	$this->app->bind(FirebaseTokenVerifier::class, KreaitFirebaseTokenVerifier::class);
        $this->app->bind(UserRepository::class, EloquentUserRepository::class);
        $this->app->bind(HtmlSanitizer::class, PurifierHtmlSanitizer::class); 
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
	RateLimiter::for('firebase-login', function (\Illuminate\Http\Request $request) {
            // IP-based (seguro y simple). Si quieres endurecerlo:
            // $key = 'firebase-login:' . sha1(($request->ip() ?? 'na').'|'.$request->userAgent());
            $key = 'firebase-login:' . ($request->ip() ?? 'unknown');

            return Limit::perMinute(10)->by($key);
        });
    }
}
