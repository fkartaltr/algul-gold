<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminAuditLog;
use App\Models\MarketBase;
use App\Models\Product;
use App\Services\AlgulPriceCalculator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProductMillemController extends Controller
{    /**
     * Yalnızca milyem; gösterilen (yayımlanan) fiyat = gram altın/gümüş baz × milyem oranı.
     */
    public function update(Request $request): RedirectResponse
    {        $data = $request->validate([
            'items' => ['required', 'array'],
            'items.*.id' => ['required', 'integer', 'exists:products,id'],
            'items.*.milyem_buy' => ['required', 'numeric', 'min:0'],
            'items.*.milyem_sell' => ['required', 'numeric', 'min:0'],
        ]);

        $mb = MarketBase::current();

        DB::transaction(function () use ($data, $mb) {
            foreach ($data['items'] as $row) {
                $product = Product::query()->findOrFail((int) $row['id']);
                $product->update([
                    'milyem_buy' => round((float) $row['milyem_buy'], 4),
                    'milyem_sell' => round((float) $row['milyem_sell'], 4),
                ]);
                $product->refresh();
                AlgulPriceCalculator::applyRetailToProduct($product, $mb);
            }
        });

        AdminAuditLog::record(Auth::user(), 'millem_bulk_update', [
            'count' => count($data['items']),
        ]);

        return back()->with('status', 'Milyem kaydedildi. Site fiyatları gram altın / gram gümüş bazı × milyem oranı ile yeniden hesaplandı.');
    }

    /**
     * Maliyet çarpanları — yalnızca yönetici paneli; canlı fiyatları etkilemez.
     */
    public function updateCosts(Request $request): RedirectResponse
    {        $data = $request->validate([
            'items' => ['required', 'array'],
            'items.*.id' => ['required', 'integer', 'exists:products,id'],
            'items.*.cost_buy' => ['required', 'numeric', 'min:0'],
            'items.*.cost_sell' => ['required', 'numeric', 'min:0'],
        ]);

        DB::transaction(function () use ($data) {
            foreach ($data['items'] as $row) {
                Product::query()->whereKey((int) $row['id'])->update([
                    'cost_buy' => round((float) $row['cost_buy'], 4),
                    'cost_sell' => round((float) $row['cost_sell'], 4),
                ]);
            }
        });

        AdminAuditLog::record(Auth::user(), 'cost_bulk_update', [
            'count' => count($data['items']),
        ]);

        return back()->with('status', 'Maliyet bilgileri kaydedildi (yalnızca bu panelde görünür; yayımlanan fiyatlar değişmedi).');
    }
}
