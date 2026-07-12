<?php

namespace App\Http\Requests\Orders;

use App\Enums\OrderStatus;
use App\Models\Order;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TransitionOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        $order = $this->route('order');
        $target = OrderStatus::tryFrom((string) $this->input('status'));

        if (! $order instanceof Order || $target === null) {
            return true; // let validation produce the error message
        }

        return $this->user()?->can('transition', [$order, $target]) ?? false;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::enum(OrderStatus::class)],
            'restore_warehouse_id' => [
                'nullable',
                Rule::exists('warehouses', 'id')->where('tenant_id', $this->user()?->tenant_id),
            ],
        ];
    }
}
