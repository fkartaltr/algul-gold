<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Oturum açık yönetici için kısa ömürlü şifre doğrulama bayrağı (GET panel).
 * Başarılı GET yanıtından sonra bayrak silinir; sayfa yenilenince tekrar /yonetici/dogrula istenir.
 * POST/PUT bu middleware’e takılmaz; aynı sayfa oturumunda formlar çalışır.
 */
class EnsureAdminSensitiveUnlocked
{
    public const SESSION_KEY = 'admin_sensitive_unlocked';

    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->get(self::SESSION_KEY)) {
            return redirect()->guest(route('admin.reauth'));
        }

        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        if (! $request->isMethod('GET')) {
            return;
        }

        if ($response->getStatusCode() >= 400) {
            return;
        }

        $request->session()->forget(self::SESSION_KEY);
    }
}
