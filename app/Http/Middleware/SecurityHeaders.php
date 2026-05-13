<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-XSS-Protection', '1; mode=block');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        $csp = "default-src 'self'; script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.jsdelivr.net https://js.stripe.com https://fonts.googleapis.com; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdn.jsdelivr.net; img-src 'self' data: https:; font-src 'self' https://fonts.gstatic.com; connect-src 'self' https://api.stripe.com; frame-src 'self' https://js.stripe.com;";

        if (app()->environment('local')) {
            $csp = "default-src 'self'; script-src 'self' 'unsafe-inline' 'unsafe-eval' http://127.0.0.1:5173 https://cdn.jsdelivr.net https://js.stripe.com https://fonts.googleapis.com; style-src 'self' 'unsafe-inline' http://127.0.0.1:5173 https://fonts.googleapis.com https://cdn.jsdelivr.net; img-src 'self' data: https: http://127.0.0.1:5173; font-src 'self' https://fonts.gstatic.com; connect-src 'self' http://127.0.0.1:5173 ws://127.0.0.1:5173 https://api.stripe.com; frame-src 'self' https://js.stripe.com;";
        }

        $response->headers->set('Content-Security-Policy', $csp);

        return $response;
    }
}
