<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Product;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $products = Product::query()->orderBy('sort_order')->get();
        $branches = Branch::query()->orderBy('sort_order')->get();

        return view('home', compact('products', 'branches'));
    }
}