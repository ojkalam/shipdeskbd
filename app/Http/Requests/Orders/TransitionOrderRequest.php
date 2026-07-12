<?php

namespace App\Http\Requests\Orders;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Services\Fraud\FraudScoreService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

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
            'override_risk' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * Approval gate: a red delivery-success badge requires an explicit override.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $order = $this->route('order');
            $target = OrderStatus::tryFrom((string) $this->input('status'));

            if (! $order instanceof Order || $target !== OrderStatus::Approved || $this->boolean('override_risk')) {
                return;
            }

            $score = app(FraudScoreService::class)->score($order->ship_phone);

            if ($score->band() === 'red') {
                $validator->errors()->add(
                    'risk',
                    'This customer has a poor delivery success rate ('
                    .number_format(($score->successRate ?? 0) * 100)
                    .'%). Tick "approve anyway" to override.'
                );
            }
        });
    }
}
