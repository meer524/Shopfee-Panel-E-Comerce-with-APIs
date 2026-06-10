<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Http\Request;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Pagination\Paginator;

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
        // ✅ Public routes — 100 requests/minute per IP (from documentation)
        RateLimiter::for('public', function (Request $request) {
            return Limit::perMinute(100)
                        ->by($request->ip())
                        ->response(function () {
                
                        return response()->json([
                            'success' => false,
                            'error'   => [
                                'code'    => 'TOO_MANY_REQUESTS',
                                'message' => 'Too many requests. Please slow down.'
                            ]
                        ], 429);
                    });
        });


        // ✅ Authenticated routes — 300 requests/minute (from documentation)
        RateLimiter::for('authenticated', function (Request $request) {
            return Limit::perMinute(300)
                        ->by($request->user()?->id ?: $request->ip())
                        ->response(function () {
                            return response()->json([
                                'success' => false,
                                'error'   => [
                                    'code'    => 'TOO_MANY_REQUESTS',
                                    'message' => 'Too many requests. Please slow down.'
                                ]
                            ], 429);
                        });
        });

        Paginator::useBootstrapFive();
    }
}
