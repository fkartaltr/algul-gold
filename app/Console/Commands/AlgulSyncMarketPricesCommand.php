<?php

namespace App\Console\Commands;

use App\Services\AlgulMarketSyncService;
use Illuminate\Console\Command;

class AlgulSyncMarketPricesCommand extends Command
{
    protected $signature = 'algul:sync-market-prices';

    protected $description = 'Harem gram altın/gümüş ve Altınkaynak döviz kurlarını çekip veritabanını günceller';

    public function handle(AlgulMarketSyncService $sync): int
    {
        $sync->syncAllQuietly();

        return self::SUCCESS;
    }
}
