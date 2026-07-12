<?php

namespace App\Models;

use Database\Factories\PhoneRiskCacheFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * Platform-wide cached delivery history per phone (TTL-driven).
 *
 * @property int $total_parcels
 * @property int $delivered
 * @property int $returned
 * @property Carbon $fetched_at
 */
class PhoneRiskCache extends Model
{
    /** @use HasFactory<PhoneRiskCacheFactory> */
    use HasFactory;

    protected $table = 'phone_risk_cache';

    protected $fillable = [
        'phone',
        'total_parcels',
        'delivered',
        'returned',
        'raw',
        'fetched_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'total_parcels' => 'integer',
            'delivered' => 'integer',
            'returned' => 'integer',
            'raw' => 'array',
            'fetched_at' => 'datetime',
        ];
    }

    public function isFresh(): bool
    {
        return $this->fetched_at->gt(now()->subHours((int) config('fraud.cache_ttl_hours')));
    }
}
