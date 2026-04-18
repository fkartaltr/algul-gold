<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\IpUtils;
use Symfony\Component\HttpFoundation\Response;

/**
 * ADMIN_ALLOWED_IPS doluysa yalnızca eşleşen IP’lerden /yonetici erişimine izin verir.
 */
class EnsureAdminAllowedIp
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->routeIs('admin.logout')) {
            return $next($request);
        }

        $allowed = array_values(array_filter(config('admin.allowed_ips', [])));

        if ($allowed === []) {
            return $next($request);
        }

        $ip = (string) $request->ip();

        foreach ($allowed as $rule) {
            if (IpUtils::checkIp($ip, (string) $rule)) {
                return $next($request);
            }
        }

        abort(403, 'Bu ağ adresinden yönetici paneline erişim tanımlı değil.');
    }
}
