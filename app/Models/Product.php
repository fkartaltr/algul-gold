<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'slug',
        'base',
        'name',
        'buy_price',
        'sell_price',
        'milyem_buy',
        'milyem_sell',
        'cost_buy',
        'cost_sell',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'buy_price' => 'decimal:2',
            'sell_price' => 'decimal:2',
            'milyem_buy' => 'decimal:6',
            'milyem_sell' => 'decimal:6',
            'cost_buy' => 'decimal:6',
            'cost_sell' => 'decimal:6',
        ];
    }

    public function isSilverBase(): bool
    {
        return $this->base === 'silver';
    }
}
