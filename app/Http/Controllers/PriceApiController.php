<?php

namespace App\Http\Controllers;

use App\Models\ExchangeRate;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;

class PriceApiController extends Controller
{
    public function index(): JsonResponse
    {
        $products = Product::query()->orderBy('sort_order')->get(['id', 'name', 'buy_price', 'sell_price', 'updated_at']);
        $rates = ExchangeRate::query()->orderBy('sort_order')->get(['code', 'buy', 'sell', 'updated_at']);

        $updatedAt = collect([$products->max('updated_at'), $rates->max('updated_at')])
            ->filter()
            ->max();

        $updatedClock = $updatedAt !== null
            ? Carbon::parse($updatedAt)->timezone((string) config('app.timezone'))->format('H:i:s')
            : null;

        return response()->json([
            'updated_at' => $updatedClock,
            'products' => $products->map(fn (Product $p) => [
                'id' => $p->id,
                'name' => $p->name,
                'buy' => $this->formatTrNumber($p->buy_price),
                'sell' => $this->formatTrNumber($p->sell_price),
            ]),
            'rates' => $rates->map(fn (ExchangeRate $r) => [
                'code' => $r->code,
                'buy' => $this->formatTrNumber($r->buy),
                'sell' => $this->formatTrNumber($r->sell),
            ]),
        ]);
    }

    private function formatTrNumber(float|string $value): string
    {
        return number_format((float) $value, 2, ',', '.');
    }
}