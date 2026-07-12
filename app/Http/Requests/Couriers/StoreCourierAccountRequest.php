<?php

namespace App\Http\Requests\Couriers;

use App\Models\CourierAccount;
use App\Services\Couriers\CourierManager;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreCourierAccountRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', CourierAccount::class) ?? false;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $couriers = app(CourierManager::class);

        return [
            'courier' => ['required', Rule::in(array_keys($couriers->available()))],
            'label' => [
                'required', 'string', 'max:100',
                Rule::unique(CourierAccount::class, 'label')
                    ->where('tenant_id', $this->user()?->tenant_id)
                    ->where('courier', $this->string('courier')->value()),
            ],
            'credentials' => ['required', 'array'],
            'credentials.*' => ['nullable', 'string', 'max:500'],
            'sandbox' => ['sometimes', 'boolean'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $courier = $this->string('courier')->value();
            $fields = app(CourierManager::class)->credentialFields()[$courier] ?? [];
            $credentials = (array) $this->input('credentials', []);

            foreach ($fields as $field) {
                if (empty($credentials[$field])) {
                    $validator->errors()->add(
                        "credentials.{$field}",
                        'The '.str_replace('_', ' ', $field).' is required for this courier.'
                    );
                }
            }
        });
    }
}
