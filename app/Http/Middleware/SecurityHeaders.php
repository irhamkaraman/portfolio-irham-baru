<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

/**
 * Security Headers global — aktif di server mana pun (Nginx/OpenResty 1Panel
 * mengabaikan .htaccess, jadi header wajib dikirim dari PHP middleware).
 *
 * Konsisten dengan public/.htaccess (Apache). Tanpa 'unsafe-eval' di
 * script-src — semua JS halaman aktif sudah lewat Vite (file eksternal),
 * script inline & event handler inline sudah dipindah ke app.js.
 *
 * HSTS hanya dikirim saat request benar-benar HTTPS ATAU di produksi,
 * supaya localhost HTTP (php artisan serve) tidak rusak.
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        if (!method_exists($response, 'header')) {
            return $response;
        }

        $response->header('X-Content-Type-Options', 'nosniff');
        $response->header('X-Frame-Options', 'SAMEORIGIN');
        $response->header('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->header('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        // HSTS hanya pada koneksi aman / produksi. Tidak dikirim ke HTTP localhost.
        $isSecure = $request->isSecure()
            || $request->header('X-Forwarded-Proto') === 'https'
            || App::isProduction();

        if ($isSecure) {
            $response->header(
                'Strict-Transport-Security',
                'max-age=31536000; includeSubDomains'
            );
        }

        $response->header('Content-Security-Policy', $this->csp());

        return $response;
    }

    /**
     * CSP ketat tanpa 'unsafe-eval'.
     *
     * script-src: hanya 'self' — semua JS halaman aktif lewat Vite (file
     * eksternal di /build). TIDAK ada 'unsafe-inline' dan TIDAK ada
     * 'unsafe-eval'. (Alpine, Cropper, lucide, SweetAlert2 semuanya file
     * eksternal — tidak butuh inline/eval.)
     *
     * style-src: 'self' 'unsafe-inline' — style inline (skill bar, aspect-ratio,
     * animation-delay) masih dipakai; 'unsafe-inline' untuk style TIDAK
     * berisiko XSS sama seperti script.
     *
     * img-src: 'self' data: https: blob: — blob: untuk preview Cropper.js
     * (createObjectURL), data: untuk avatar/skill inline & fallback hero.
     *
     * frame-src: Google Maps + OpenStreetMap untuk iframe peta kontak.
     */
    protected function csp(): string
    {
        return implode('; ', [
            "default-src 'self'",
            "script-src 'self'",
            "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com",
            "font-src 'self' https://fonts.gstatic.com data:",
            "img-src 'self' data: blob: https:",
            "frame-src https://www.google.com https://maps.google.com https://www.openstreetmap.org",
            "connect-src 'self'",
            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self'",
            "frame-ancestors 'self'",
            "upgrade-insecure-requests",
        ]);
    }
}
