<?php

namespace App\Support;

/**
 * Türkçe gösterim ve HTML number input için ondalık sondaki 0'ları kırpar.
 */
final class TrDecimal
{
    /**
     * Binlik ayırıcı nokta, ondalık virgül (ör. 1.234,56).
     */
    public static function tr(float $value, int $maxDecimals = 4): string
    {
        $s = number_format($value, $maxDecimals, ',', '.');
        $parts = explode(',', $s, 2);
        if (count($parts) === 1) {
            return $parts[0];
        }
        $dec = rtrim($parts[1], '0');

        return $dec === '' ? $parts[0] : $parts[0].','.$dec;
    }

    /**
     * HTML &lt;input type="number"&gt; için nokta ondalık, binlik yok.
     */
    public static function htmlFloat(float $value, int $maxDecimals = 4): string
    {
        $s = number_format($value, $maxDecimals, '.', '');
        if (str_contains($s, '.')) {
            $s = rtrim(rtrim($s, '0'), '.');
        }

        return $s === '' ? '0' : $s;
    }
}
