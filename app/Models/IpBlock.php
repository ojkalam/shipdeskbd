<?php

namespace App\Models;

use Database\Factories\IpBlockFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * IP blocklist row. tenant_id null = platform-wide block. Deliberately NOT
 * tenant-scoped via the global scope so global rows stay visible; queries
 * filter explicitly.
 */
class IpBlock extends Model
{
    /** @use HasFactory<IpBlockFactory> */
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'ip',
        'reason',
        'created_by',
    ];

    public static function isBlocked(string $ip, ?int $tenantId = null): bool
    {
        return static::query()
            ->where('ip', $ip)
            ->where(function ($query) use ($tenantId) {
                $query->whereNull('tenant_id')
                    ->when($tenantId !== null, fn ($q) => $q->orWhere('tenant_id', $tenantId));
            })
            ->exists();
    }
}
