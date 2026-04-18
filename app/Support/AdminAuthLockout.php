<?php

namespace App\Support;

use App\Models\AdminAuditLog;
use Illuminate\Support\Facades\Cache;

/**
 * Yönetici giriş / şifre doğrulama denemeleri: aynı IP için art arda hatalarda geçici engel.
 */
class AdminAuthLockout
{
    public const MAX_FAILURES = 5;

    public const BAN_SECONDS = 3600;

    public const FAILURE_TTL_SECONDS = 3600;

    public static function banKey(string $ip): string
    {
        return 'admin_auth_ban:'.$ip;
    }

    public static function failKey(string $ip): string
    {
        return 'admin_auth_fail:'.$ip;
    }

    public static function isBanned(string $ip): bool
    {
        return Cache::has(self::banKey($ip));
    }

    public static function registerFailure(string $ip): void
    {
        $fk = self::failKey($ip);
        $n = (int) Cache::get($fk, 0) + 1;
        Cache::put($fk, $n, now()->addSeconds(self::FAILURE_TTL_SECONDS));

        if ($n >= self::MAX_FAILURES) {
            Cache::put(self::banKey($ip), true, now()->addSeconds(self::BAN_SECONDS));
            Cache::forget($fk);
            AdminAuditLog::record(null, 'admin_ip_banned', [
                'ip' => $ip,
                'ban_seconds' => self::BAN_SECONDS,
            ]);
        }
    }

    public static function clearFailures(string $ip): void
    {
        Cache::forget(self::failKey($ip));
    }
}
