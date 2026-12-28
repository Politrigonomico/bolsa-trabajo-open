<?php

namespace App\Providers;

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
        $path = storage_path('app/private/marca.json');
        if (is_file($path)) {
            $marca = json_decode(file_get_contents($path), true);
            config(['municipio.institucion'=>$marca['institucion'],'municipio.color'=>$marca['color']]);
        }
        \Illuminate\Support\Facades\RateLimiter::for('login', function (\Illuminate\Http\Request $request) {
            $account = hash('sha256', mb_strtolower(trim((string) $request->input('name'))));
            return [
                \Illuminate\Cache\RateLimiting\Limit::perMinute(30)->by('login-ip:'.$request->ip()),
                \Illuminate\Cache\RateLimiting\Limit::perMinute(5)->by('login-account:'.$account.':'.$request->ip()),
            ];
        });
        config(['dompdf.options.enable_remote' => false, 'dompdf.options.enable_php' => false,
            'dompdf.options.enable_javascript' => false]);
        \Carbon\Carbon::setLocale('es');
        setlocale(LC_TIME, 'es_ES.UTF8', 'es_ES', 'spanish');
    }
}

