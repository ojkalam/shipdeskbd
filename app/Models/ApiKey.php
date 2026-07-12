<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Database\Factories\ApiKeyFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property Carbon|null $last_used_at
 */
class ApiKey extends Model
{
    use BelongsToTenant;

    /** @use HasFactory<ApiKeyFactory> */
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'name',
        'key_prefix',
        'key_hash',
        'is_active',
        'last_used_at',
        'created_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'last_used_at' => 'datetime',
        ];
    }

    /**
     * Generate a new plaintext key (shown once) with its storable attributes.
     *
     * @return array{plain: string, key_prefix: string, key_hash: string}
     */
    public static function generate(): array
    {
        $plain = 'sdk_'.Str::random(40);

        return [
            'plain' => $plain,
            'key_prefix' => substr($plain, 0, 12),
            'key_hash' => hash('sha256', $plain),
        ];
    }

    public static function findByPlainKey(string $plain): ?self
    {
        return static::query()
            ->withoutGlobalScopes()
            ->where('key_hash', hash('sha256', $plain))
            ->where('is_active', true)
            ->first();
    }
}
