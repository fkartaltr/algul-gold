<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdminAuditLog extends Model
{
    protected $fillable = [
        'user_id',
        'action',
        'meta',
        'ip_address',
        'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'meta' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function record(?User $user, string $action, ?array $meta = null): void
    {
        static::query()->create([
            'user_id' => $user?->id,
            'action' => $action,
            'meta' => $meta,
            'ip_address' => request()->ip(),
            'user_agent' => \Illuminate\Support\Str::limit((string) request()->userAgent(), 512, ''),
        ]);
    }
}
