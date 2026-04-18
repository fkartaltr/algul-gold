<?php

namespace App\Services;

use App\Models\MarketBase;
use App\Models\Product;

/**
 * web-algul-3/script.js getMillemRatio + computeProductPrices + refreshMillemComputedValues / refreshCostComputedValues
 */
class AlgulPriceCalculator
{
    public static function millemRatio(float $value): float
    {
        return $value > 10 ? $value / 1000.0 : $value;
    }

    /**
     * Perakende alış/satış (canlı tabloda gösterilen değerler).
     *
     * @return array{buy: float, sell: float}
     */
    public static function retailPrices(Product $product, MarketBase $bases): array
    {
        $ratioBuy = self::millemRatio((float) $product->milyem_buy);
        $ratioSell = self::millemRatio((float) $product->milyem_sell);

        if ($product->base === 'silver') {
            return [
                'buy' => (float) $bases->silver_buy * $ratioBuy,
                'sell' => (float) $bases->silver_sell * $ratioSell,
            ];
        }

        return [
            'buy' => (float) $bases->gold_buy * $ratioBuy,
            'sell' => (float) $bases->gold_sell * $ratioSell,
        ];
    }

    /**
     * Maliyet önizlemesi (paneldeki ikinci tablo — v3 costSettings).
     *
     * @return array{buy: float, sell: float}
     */
    public static function costPreviewPrices(Product $product, MarketBase $bases): array
    {
        $ratioBuy = self::millemRatio((float) $product->cost_buy);
        $ratioSell = self::millemRatio((float) $product->cost_sell);

        if ($product->base === 'silver') {
            return [
                'buy' => (float) $bases->silver_buy * $ratioBuy,
                'sell' => (float) $bases->silver_sell * $ratioSell,
            ];
        }

        return [
            'buy' => (float) $bases->gold_buy * $ratioBuy,
            'sell' => (float) $bases->gold_sell * $ratioSell,
        ];
    }

    public static function applyRetailToProduct(Product $product, MarketBase $bases): void
    {
        $p = self::retailPrices($product, $bases);
        $product->buy_price = round($p['buy'], 2);
        $product->sell_price = round($p['sell'], 2);
        $product->save();
    }
}
