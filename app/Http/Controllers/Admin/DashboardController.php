<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminAuditLog;
use App\Models\ContactMessage;
use App\Models\MarketBase;
use App\Models\Product;
use App\Services\AlgulMarketSyncService;
use App\Services\AlgulPriceCalculator;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function index(): View
    {
        $raw = Cache::get(AlgulMarketSyncService::LAST_MARKET_SYNC_CACHE_KEY);
        $lastMarketSync = is_string($raw) ? Carbon::parse($raw) : null;
        $marketBase = MarketBase::current();
        $products = Product::query()->orderBy('sort_order')->get();
        $contactMessages = ContactMessage::query()
            ->latest()
            ->limit(200)
            ->get();
        $auditLogs = AdminAuditLog::query()
            ->with('user')
            ->latest()
            ->limit(75)
            ->get();

        $previews = [];
        foreach ($products as $product) {
            $previews[$product->id] = [
                'retail' => AlgulPriceCalculator::retailPrices($product, $marketBase),
                'cost' => AlgulPriceCalculator::costPreviewPrices($product, $marketBase),
            ];
        }

        return view('admin.dashboard', compact('products', 'contactMessages', 'auditLogs', 'marketBase', 'previews', 'lastMarketSync'));
    }
}
