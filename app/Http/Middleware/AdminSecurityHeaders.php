<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Yönetici alanı için güvenlik başlıkları (CSP, HSTS, tıklama kaçırma sınırı).
 */
class AdminSecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var Response $response */
        $response = $next($request);

        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
        $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin');

        $hsts = (int) config('admin.hsts_seconds', 0);
        if ($hsts > 0 && $request->isSecure()) {
            $response->headers->set(
                'Strict-Transport-Security',
                'max-age='.$hsts.'; includeSubDomains'
            );
        }

        if (config('admin.enable_csp', true)) {
            $csp = (string) config('admin.content_security_policy', '');
            if ($csp !== '') {
                $response->headers->set('Content-Security-Policy', $csp);
            }
        }

        return $response;
    }
}
