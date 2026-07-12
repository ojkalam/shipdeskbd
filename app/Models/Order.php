<?php

namespace App\Models;

use App\Enums\OrderChannel;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Models\Concerns\BelongsToTenant;
use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

/**
 * @property OrderStatus $status
 * @property OrderChannel $channel
 * @property PaymentMethod $payment_method
 * @property int $subtotal_paisa
 * @property int $delivery_charge_paisa
 * @property int $discount_paisa
 * @property int $total_paisa
 * @property int $cod_amount_paisa
 * @property Carbon|null $approved_at
 * @property Carbon|null $delivered_at
 */
class Order extends Model
{
    use BelongsToTenant;

    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    use LogsActivity;

    protected $fillable = [
        'tenant_id',
        'customer_id',
        'warehouse_id',
        'assignee_id',
        'order_number',
        'channel',
        'external_ref',
        'status',
        'payment_method',
        'subtotal_paisa',
        'delivery_charge_paisa',
        'discount_paisa',
        'total_paisa',
        'cod_amount_paisa',
        'ship_name',
        'ship_phone',
        'ship_address',
        'ship_city',
        'ship_zone',
        'ship_area',
        'source_ip',
        'notes',
        'approved_at',
        'delivered_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class,
            'channel' => OrderChannel::class,
            'payment_method' => PaymentMethod::class,
            'subtotal_paisa' => 'integer',
            'delivery_charge_paisa' => 'integer',
            'discount_paisa' => 'integer',
            'total_paisa' => 'integer',
            'cod_amount_paisa' => 'integer',
            'approved_at' => 'datetime',
            'delivered_at' => 'datetime',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['status', 'assignee_id', 'total_paisa', 'notes', 'ship_address'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->useLogName('order');
    }

    /**
     * @return BelongsTo<Customer, $this>
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * @return BelongsTo<Warehouse, $this>
     */
    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    /**
     * @return HasMany<OrderItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * @return HasMany<Shipment, $this>
     */
    public function shipments(): HasMany
    {
        return $this->hasMany(Shipment::class);
    }

    public function shippingAddress(): string
    {
        return implode(', ', array_filter([
            $this->ship_address,
            $this->ship_area,
            $this->ship_zone,
            $this->ship_city,
        ]));
    }
}
