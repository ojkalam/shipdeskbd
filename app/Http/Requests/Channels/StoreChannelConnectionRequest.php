<?php

namespace App\Http\Requests\Channels;

use App\Models\ChannelConnection;
use App\Services\Channels\ChannelManager;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreChannelConnectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', ChannelConnection::class) ?? false;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'type' => ['required', Rule::in(array_keys(app(ChannelManager::class)->available()))],
            'label' => [
                'required', 'string', 'max:100',
                Rule::unique(ChannelConnection::class, 'label')
                    ->where('tenant_id', $this->user()?->tenant_id)
                    ->where('type', $this->string('type')->value()),
            ],
            'credentials' => ['required', 'array'],
            'credentials.*' => ['nullable', 'string', 'max:500'],
            'warehouse_id' => [
                'nullable',
                Rule::exists('warehouses', 'id')->where('tenant_id', $this->user()?->tenant_id),
            ],
            'push_stock' => ['sometimes', 'boolean'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $type = $this->string('type')->value();
            $fields = app(ChannelManager::class)->credentialFields()[$type] ?? [];
            $credentials = (array) $this->input('credentials', []);

            foreach ($fields as $field) {
                if (empty($credentials[$field])) {
                    $validator->errors()->add(
                        "credentials.{$field}",
                        'The '.str_replace('_', ' ', $field).' is required for this channel.'
                    );
                }
            }

            if ($type === 'woocommerce' && ! empty($credentials['store_url']) && ! str_starts_with((string) $credentials['store_url'], 'http')) {
                $validator->errors()->add('credentials.store_url', 'The store URL must start with http(s)://.');
            }
        });
    }
}
