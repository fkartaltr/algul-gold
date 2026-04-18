<?php

namespace App\Services;

use DOMDocument;
use DOMElement;
use RuntimeException;

/**
 * altin.doviz.com/harem HTML ayrıştırması — web-algul-3/script.js updateHaremGramBasePricesFromDoviz ile uyumlu.
 */
class AlgulHaremGramParser
{
    public function __construct(
        private readonly AlgulDovizHtmlClient $client,
    ) {}

    /**
     * @return array{gold: array{buy: float, sell: float}, silver: array{buy: float, sell: float}}
     */
    public function fetchGramBases(): array
    {
        $url = 'https://altin.doviz.com/harem';
        $html = $this->client->fetchHtml($url);

        $gramAltin = null;
        $gramGumus = null;

        libxml_use_internal_errors(true);
        $doc = new DOMDocument;
        $doc->loadHTML('<?xml encoding="utf-8" ?>'.$html);
        libxml_clear_errors();

        $rows = $doc->getElementsByTagName('tr');
        for ($i = 0; $i < $rows->length; $i++) {
            $tr = $rows->item($i);
            if (! $tr instanceof DOMElement) {
                continue;
            }
            if ($gramAltin === null) {
                $altin = $this->extractBuySellFromTrRow($tr, '/harem/gram-altin');
                if ($altin !== null) {
                    $gramAltin = $altin;
                }
            }
            if ($gramGumus === null) {
                $gumus = $this->extractBuySellFromTrRow($tr, '/harem/gumus');
                if ($gumus !== null) {
                    $gramGumus = $gumus;
                }
            }
        }

        if ($gramAltin === null || $gramGumus === null) {
            $text = $this->normalizeTr((string) $doc->textContent);
            if ($gramAltin === null) {
                if (preg_match(
                    '/gram\s+altin[\s\S]{0,450}?alis\s*([0-9\.,]+)\s*satis\s*([0-9\.,]+)/u',
                    $text,
                    $m
                )) {
                    $gramAltin = [
                        'buy' => $this->parseTrNumber($m[1]),
                        'sell' => $this->parseTrNumber($m[2]),
                    ];
                }
            }
            if ($gramGumus === null) {
                if (preg_match(
                    '/gram\s+gumus[\s\S]{0,450}?alis\s*([0-9\.,]+)\s*satis\s*([0-9\.,]+)/u',
                    $text,
                    $m
                )) {
                    $gramGumus = [
                        'buy' => $this->parseTrNumber($m[1]),
                        'sell' => $this->parseTrNumber($m[2]),
                    ];
                }
            }
        }

        if ($gramAltin === null || $gramGumus === null) {
            throw new RuntimeException('Gram Altın / Gram Gümüş verisi bulunamadı.');
        }

        foreach (['buy', 'sell'] as $k) {
            if (! is_finite($gramAltin[$k]) || ! is_finite($gramGumus[$k])) {
                throw new RuntimeException('Gram Altın / Gram Gümüş sayıları geçersiz.');
            }
        }

        return [
            'gold' => $gramAltin,
            'silver' => $gramGumus,
        ];
    }

    /**
     * @return array{buy: float, sell: float}|null
     */
    private function extractBuySellFromTrRow(DOMElement $tr, string $expectedLinkIncludes): ?array
    {
        $links = $tr->getElementsByTagName('a');
        $found = false;
        for ($i = 0; $i < $links->length; $i++) {
            $href = $links->item($i)?->getAttribute('href') ?? '';
            if (str_contains($href, $expectedLinkIncludes)) {
                $found = true;
                break;
            }
        }
        if (! $found) {
            return null;
        }

        $tds = $tr->getElementsByTagName('td');
        if ($tds->length < 2) {
            return null;
        }

        $buyText = $tds->item(1)?->textContent ?? '';
        $sellText = $tds->length >= 3 ? ($tds->item(2)?->textContent ?? '') : $buyText;

        $buy = $this->parseTrNumber($buyText);
        $sell = $this->parseTrNumber($sellText);

        if (! is_finite($buy) || ! is_finite($sell)) {
            return null;
        }

        return ['buy' => $buy, 'sell' => $sell];
    }

    private function parseTrNumber(string $value): float
    {
        $n = (float) str_replace(',', '.', str_replace('.', '', trim($value)));

        return $n;
    }

    private function normalizeTr(string $str): string
    {
        $s = mb_strtolower($str, 'UTF-8');
        $map = [
            'ç' => 'c', 'ğ' => 'g', 'ı' => 'i', 'ö' => 'o', 'ş' => 's', 'ü' => 'u',
            'Ç' => 'c', 'Ğ' => 'g', 'İ' => 'i', 'Ö' => 'o', 'Ş' => 's', 'Ü' => 'u',
        ];

        return strtr($s, $map);
    }
}
