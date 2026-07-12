<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Database\Factories\ChannelConnectionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property array<string, mixed> $credentials
 * @property array<string, mixed>|null $settings
 * @property Carbon|null $last_synced_at
 */
class ChannelConnection extends Model
{
    use BelongsToTenant;

    /** @use HasFactory<ChannelConnectionFactory> */
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'type',
        'label',
        'credentials',
        'settings',
        'status',
        'last_synced_at',
        'last_error',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'credentials' => 'encrypted:array',
            'settings' => 'array',
            'last_synced_at' => 'datetime',
        ];
    }

    public function credential(string $key): ?string
    {
        $value = $this->credentials[$key] ?? null;

        return $value !== null ? (string) $value : null;
    }

    public function setting(string $key, mixed $default = null): mixed
    {
        return $this->settings[$key] ?? $default;
    }

    public function pushesStock(): bool
    {
        return (bool) $this->setting('push_stock', false)
            && $this->status === 'connected';
    }
}
