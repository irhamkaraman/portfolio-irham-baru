<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Proteksi SEO/GEO admin: pastikan seluruh halaman admin & login
 * tidak pernah diindeks / diikuti / di-archive / di-snippet oleh bot.
 * Menambah header X-Robots-Tag di samping <meta name="robots"> di layout.
 */
class NoIndexAdminHeaders
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        if (method_exists($response, 'header')) {
            $response->header(
                'X-Robots-Tag',
                'noindex, nofollow, noarchive, nosnippet'
            );
        }

        return $response;
    }
}
