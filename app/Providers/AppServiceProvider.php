<?php

namespace App\Providers;

use Carbon\Carbon;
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
        RateLimiter::for('login', function (Request $request) {
            $account = hash('sha256', mb_strtolower(trim((string) $request->input('name'))));

            return [
                Limit::perMinute(30)->by('login-ip:'.$request->ip()),
                Limit::perMinute(5)->by('login-account:'.$account.':'.$request->ip()),
            ];
        });
        config(['dompdf.options.enable_remote' => false, 'dompdf.options.enable_php' => false,
            'dompdf.options.enable_javascript' => false]);
        Carbon::setLocale('es');
        setlocale(LC_TIME, 'es_ES.UTF8', 'es_ES', 'spanish');
    }
}
