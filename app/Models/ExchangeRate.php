<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExchangeRate extends Model
{
    protected $fillable = [
        'code',
        'buy',
        'sell',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'buy' => 'decimal:4',
            'sell' => 'decimal:4',
        ];
    }
}
