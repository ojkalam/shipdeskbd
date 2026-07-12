<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Database\Factories\CustomerFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property array<int, string>|null $tags
 * @property array<string, mixed>|null $courier_area_map
 */
class Customer extends Model
{
    use BelongsToTenant;

    /** @use HasFactory<CustomerFactory> */
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'name',
        'phone',
        'email',
        'address_line',
        'city',
        'zone',
        'area',
        'courier_area_map',
        'tags',
        'notes',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'courier_area_map' => 'array',
            'tags' => 'array',
        ];
    }

    public function fullAddress(): string
    {
        return implode(', ', array_filter([
            $this->address_line,
            $this->area,
            $this->zone,
            $this->city,
        ]));
    }
}
