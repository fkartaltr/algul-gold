<?php

namespace App\Console\Commands;

use App\Models\ContactMessage;
use Illuminate\Console\Command;

class PruneContactMessagesCommand extends Command
{
    protected $signature = 'contact:prune-messages';

    protected $description = '30 günden eski iletişim mesajlarını siler';

    public function handle(): int
    {
        $cutoff = now()->subDays(30);
        $deleted = ContactMessage::query()->where('created_at', '<', $cutoff)->delete();
        if ($deleted > 0) {
            $this->info("Silinen mesaj: {$deleted}");
        }

        return self::SUCCESS;
    }
}
