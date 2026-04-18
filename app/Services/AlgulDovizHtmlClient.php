<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * kur.doviz.com sayfaları: önce tarayıcıya yakın başlıklarla doğrudan URL, sonra allorigins yedek.
 */
class AlgulDovizHtmlClient
{
    private const ALLORIGINS_RAW_PREFIX = 'https://api.allorigins.win/raw?url=';

    public function fetchHtml(string $url): string
    {
        $headers = [
            'Accept' => 'text/html,application/xhtml+xml;q=0.9,*/*;q=0.8',
            'Accept-Language' => 'tr-TR,tr;q=0.9',
            'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/123.0.0.0 Safari/537.36',
        ];

        $lastStatus = null;

        try {
            $direct = Http::timeout(25)->withHeaders($headers)->get($url);
            if ($direct->successful()) {
                return $direct->body();
            }
            $lastStatus = $direct->status();
        } catch (\Throwable) {
        }

        $proxyUrl = self::ALLORIGINS_RAW_PREFIX.rawurlencode($url);
        try {
            $proxied = Http::timeout(25)->withHeaders($headers)->get($proxyUrl);
            if ($proxied->successful()) {
                return $proxied->body();
            }
            $lastStatus = $proxied->status();
        } catch (\Throwable) {
        }

        throw new RuntimeException(
            'Sayfa alınamadı: '.$url
            .($lastStatus !== null ? ' (son HTTP '.$lastStatus.')' : '')
        );
    }
}
