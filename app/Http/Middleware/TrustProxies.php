<?php

namespace App\Http\Middleware;

use Illuminate\Http\Middleware\TrustProxies as Middleware;
use Illuminate\Http\Request;

class TrustProxies extends Middleware
{
    /**
     * The trusted proxies for this application.
     *
     * Setup: app di belakang Nginx (1Panel) + Cloudflare.
     * Nginx menimpa X-Forwarded-Proto dari skema koneksi asli ($scheme),
     * jadi header proxy TIDAK bisa di-spoof oleh client langsung —
     * aman mempercayai semua proxy di setup ini. Ini membuat
     * $request->isSecure() & X-Forwarded-Proto dihormati dengan benar,
     * sehingga HSTS (SecurityHeaders) dan URL generation memakai HTTPS.
     *
     * @var array<int, string>|string|null
     */
    protected $proxies = '*';

    /**
     * The headers that should be used to detect proxies.
     *
     * @var int
     */
    protected $headers =
        Request::HEADER_X_FORWARDED_FOR |
        Request::HEADER_X_FORWARDED_HOST |
        Request::HEADER_X_FORWARDED_PORT |
        Request::HEADER_X_FORWARDED_PROTO |
        Request::HEADER_X_FORWARDED_AWS_ELB;
}
