<?php

namespace App\Models;

use Database\Factories\CourierAreaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Platform-wide cache of courier coverage areas (not tenant-scoped).
 *
 * @property array<string, mixed>|null $raw
 */
class CourierArea extends Model
{
    /** @use HasFactory<CourierAreaFactory> */
    use HasFactory;

    protected $fillable = [
        'courier',
        'type',
        'external_id',
        'name',
        'parent_external_id',
        'raw',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'raw' => 'array',
        ];
    }
}
