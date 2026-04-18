<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminAuditLog;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function update(Request $request, Product $product): RedirectResponse
    {        $data = $request->validate([
            'buy_price' => ['required', 'numeric', 'min:0'],
            'sell_price' => ['required', 'numeric', 'min:0'],
        ]);

        $product->update($data);

        AdminAuditLog::record(Auth::user(), 'product_update', [
            'product' => $product->name,
            'slug' => $product->slug,
            'buy_price' => (string) $product->buy_price,
            'sell_price' => (string) $product->sell_price,
        ]);

        return back()->with('status', 'Ürün fiyatları güncellendi.');
    }
}
