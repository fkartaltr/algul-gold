<?php

namespace App\Services;

use RuntimeException;

/**
 * Altınkaynak döviz sayfaları — ör. USD: …/altinkaynak/amerikan-dolari
 * (https://kur.doviz.com/altinkaynak/{slug})
 */
class AlgulAltinkaynakParser
{
    private const BASE = 'https://kur.doviz.com/altinkaynak';

    /** @var array<int, array{pair: string, slug: string}> */
    public const PAIRS = [
        ['pair' => 'USD', 'slug' => 'amerikan-dolari'],
        ['pair' => 'EUR', 'slug' => 'euro'],
        ['pair' => 'GBP', 'slug' => 'sterlin'],
        ['pair' => 'CHF', 'slug' => 'isvicre-frangi'],
        ['pair' => 'CAD', 'slug' => 'kanada-dolari'],
    ];

    public function __construct(
        private readonly AlgulDovizHtmlClient $client,
    ) {}

    /**
     * @return array{buy: float, sell: float}
     */
    public function fetchPair(string $slug): array
    {
        $url = self::BASE.'/'.$slug;
        $html = $this->client->fetchHtml($url);

        if (! preg_match(
            '/Alış\s*\/\s*Satış\s*([0-9\.,]+)\s*\/\s*([0-9\.,]+)/u',
            $html,
            $m
        )) {
            throw new RuntimeException('Alış/Satış parse edilemedi: '.$slug);
        }

        $buy = $this->parseTrNumber($m[1]);
        $sell = $this->parseTrNumber($m[2]);

        if (! is_finite($buy) || ! is_finite($sell)) {
            throw new RuntimeException('Buy/Sell geçersiz: '.$slug);
        }

        return ['buy' => $buy, 'sell' => $sell];
    }

    private function parseTrNumber(string $value): float
    {
        return (float) str_replace(',', '.', str_replace('.', '', trim($value)));
    }
}
