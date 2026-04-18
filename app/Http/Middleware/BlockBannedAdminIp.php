<?php

namespace App\Http\Middleware;

use App\Support\AdminAuthLockout;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BlockBannedAdminIp
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->routeIs('admin.logout')) {
            return $next($request);
        }

        if (! AdminAuthLockout::isBanned($request->ip())) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Bu IP adresinden yönetici girişi geçici olarak engellendi.',
            ], 429);
        }

        return response()
            ->view('admin.ip-blocked', [], 429)
            ->header('Retry-After', (string) AdminAuthLockout::BAN_SECONDS);
    }
}
