<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Database\Factories\CourierAccountFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property array<string, mixed> $credentials
 */
class CourierAccount extends Model
{
    use BelongsToTenant;

    /** @use HasFactory<CourierAccountFactory> */
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'courier',
        'label',
        'credentials',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'credentials' => 'encrypted:array',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return HasMany<Shipment, $this>
     */
    public function shipments(): HasMany
    {
        return $this->hasMany(Shipment::class);
    }

    public function credential(string $key): ?string
    {
        $value = $this->credentials[$key] ?? null;

        return $value !== null ? (string) $value : null;
    }
}
