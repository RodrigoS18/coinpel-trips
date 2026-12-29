<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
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
        RateLimiter::for('password-actions', function (Request $request) {
            return Limit::perMinute(5)
                ->by($request->user()->id)
                ->response(function (Request $request, array $headers) {
                    return back()
                        ->withErrors([
                            'current_password' => 'Muitas tentativas. Aguarde um minuto e tente novamente.',
                        ])
                        ->withHeaders($headers);
                });
        });
    }
}
