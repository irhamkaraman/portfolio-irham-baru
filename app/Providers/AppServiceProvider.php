<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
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
        // Paksa semua URL generator (route(), asset(), form action) memakai
        // HTTPS di produksi. Di belakang proxy Cloudflare/Nginx, Laravel bisa
        // melihat skema HTTP (koneksi origin ke Nginx) dan menghasilkan URL
        // http:// pada <form action> — membuat CSP form-action 'self' memblokir
        // submit. forceScheme('https') menyelesaikannya secara permanen.
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
