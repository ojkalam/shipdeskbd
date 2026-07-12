<?php

namespace App\Http\Requests\Members;

use App\Enums\TenantRole;
use App\Models\TenantInvitation;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreInvitationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', TenantInvitation::class) ?? false;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'email' => [
                'required', 'string', 'lowercase', 'email', 'max:255',
                Rule::unique(User::class, 'email'),
                Rule::unique(TenantInvitation::class, 'email')
                    ->where('tenant_id', $this->user()?->tenant_id)
                    ->whereNull('accepted_at'),
            ],
            'role' => ['required', 'string', Rule::in(TenantRole::invitable())],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.unique' => 'This email already belongs to a member or has a pending invitation.',
        ];
    }
}
