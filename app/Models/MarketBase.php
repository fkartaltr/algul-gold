<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MarketBase extends Model
{
    protected $fillable = [
        'gold_buy',
        'gold_sell',
        'silver_buy',
        'silver_sell',
    ];

    protected function casts(): array
    {
        return [
            'gold_buy' => 'decimal:4',
            'gold_sell' => 'decimal:4',
            'silver_buy' => 'decimal:4',
            'silver_sell' => 'decimal:4',
        ];
    }

    public static function current(): self
    {
        $row = static::query()->orderBy('id')->first();
        if ($row) {
            return $row;
        }

        return static::query()->create([
            'gold_buy' => 6843.77,
            'gold_sell' => 7030.76,
            'silver_buy' => 88.13,
            'silver_sell' => 91.46,
        ]);
    }
}
