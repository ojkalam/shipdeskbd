<?php

namespace App\Http\Requests\Billing;

use App\Models\Plan;
use App\Services\Payments\PaymentManager;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StartCheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('billing.manage') ?? false;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'plan' => [
                'required', 'string',
                Rule::exists(Plan::class, 'slug')->where('is_active', true),
            ],
            'gateway' => [
                'required', 'string',
                Rule::in(array_keys(app(PaymentManager::class)->available())),
            ],
        ];
    }
}
