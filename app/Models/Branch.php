<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    protected $fillable = [
        'name',
        'address',
        'phone',
        'maps_url',
        'instagram_url',
        'whatsapp_url',
        'highlighted',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'highlighted' => 'boolean',
        ];
    }
}
