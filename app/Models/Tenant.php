<?php

namespace App\Models;

use Database\Factories\TenantFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property array<string, mixed>|null $settings
 * @property int $sms_credits
 */
class Tenant extends Model
{
    /** @use HasFactory<TenantFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'status',
        'settings',
        'sms_credits',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'settings' => 'array',
        ];
    }

    /**
     * @return HasMany<User, $this>
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * @return HasMany<TenantInvitation, $this>
     */
    public function invitations(): HasMany
    {
        return $this->hasMany(TenantInvitation::class);
    }

    /**
     * @return HasMany<Subscription, $this>
     */
    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    /**
     * The tenant's currently valid subscription (trialing or active), if any.
     */
    public function currentSubscription(): ?Subscription
    {
        return $this->subscriptions()
            ->withoutGlobalScopes()
            ->current()
            ->latest('id')
            ->first();
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Per-event SMS notification setting, falling back to config defaults.
     *
     * @return array{enabled: bool, template: string}
     */
    public function smsSettingFor(string $event): array
    {
        $stored = $this->settings['sms_notifications'][$event] ?? [];
        $default = config('sms.events.'.$event);

        return [
            'enabled' => (bool) ($stored['enabled'] ?? ($default !== null)),
            'template' => (string) (($stored['template'] ?? null) ?: ($default['template'] ?? '')),
        ];
    }
}
