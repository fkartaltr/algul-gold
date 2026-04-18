<?php

namespace App\Services;

use App\Models\ExchangeRate;
use App\Models\MarketBase;
use App\Models\Product;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Harem gram + Altınkaynak kurlarını veritabanına yazar (web-algul-3 kaynakları).
 */
class AlgulMarketSyncService
{
    public const LAST_MARKET_SYNC_CACHE_KEY = 'algul:last_market_sync';

    public function __construct(
        private readonly AlgulHaremGramParser $harem,
        private readonly AlgulAltinkaynakParser $altinkaynak,
    ) {}

    public function syncAllQuietly(): void
    {
        $this->syncHaremQuietly();
        $this->syncAltinkaynakQuietly();
    }

    public function syncHaremQuietly(): bool
    {
        try {
            $data = $this->harem->fetchGramBases();
        } catch (\Throwable $e) {
            Log::warning('Algul Harem senkronu başarısız: '.$e->getMessage());

            return false;
        }

        try {
            DB::transaction(function () use ($data) {
                $mb = MarketBase::current();
                $mb->update([
                    'gold_buy' => $data['gold']['buy'],
                    'gold_sell' => $data['gold']['sell'],
                    'silver_buy' => $data['silver']['buy'],
                    'silver_sell' => $data['silver']['sell'],
                ]);
                $mb->refresh();

                Product::query()->orderBy('sort_order')->each(function (Product $product) use ($mb) {
                    AlgulPriceCalculator::applyRetailToProduct($product, $mb);
                });
            });
        } catch (\Throwable $e) {
            Log::warning('Algul Harem DB güncellemesi başarısız: '.$e->getMessage());

            return false;
        }

        $this->touchLastSyncCache();

        return true;
    }

    public function syncAltinkaynakQuietly(): bool
    {
        try {
            DB::transaction(function () {
                foreach (AlgulAltinkaynakParser::PAIRS as $row) {
                    $rates = $this->altinkaynak->fetchPair($row['slug']);
                    ExchangeRate::query()->where('code', $row['pair'])->update([
                        'buy' => $rates['buy'],
                        'sell' => $rates['sell'],
                    ]);
                }
            });
        } catch (\Throwable $e) {
            Log::warning('Algul Altınkaynak senkronu başarısız: '.$e->getMessage());

            return false;
        }

        $this->touchLastSyncCache();

        return true;
    }

    private function touchLastSyncCache(): void
    {
        Cache::put(
            self::LAST_MARKET_SYNC_CACHE_KEY,
            now()->timezone(config('app.timezone'))->toIso8601String(),
            now()->addDays(2)
        );
    }
}
