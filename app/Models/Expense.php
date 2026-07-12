<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Database\Factories\ExpenseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $amount_paisa
 * @property Carbon $spent_on
 */
class Expense extends Model
{
    use BelongsToTenant;

    /** @use HasFactory<ExpenseFactory> */
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'category',
        'channel',
        'amount_paisa',
        'spent_on',
        'notes',
        'created_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount_paisa' => 'integer',
            'spent_on' => 'date',
        ];
    }
}
