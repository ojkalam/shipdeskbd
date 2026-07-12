<?php

namespace App\Services\Couriers;

use App\Models\CourierAccount;
use App\Services\Couriers\Contracts\CourierAdapter;
use InvalidArgumentException;

class CourierManager
{
    /**
     * @return array<string, string> courier name => label
     */
    public function available(): array
    {
        return [
            'steadfast' => 'Steadfast',
            'pathao' => 'Pathao',
            'redx' => 'RedX',
        ];
    }

    /**
     * Credential fields required per courier (used by the account form).
     *
     * @return array<string, array<int, string>>
     */
    public function credentialFields(): array
    {
        return [
            'steadfast' => ['api_key', 'secret_key'],
            'pathao' => ['client_id', 'client_secret', 'username', 'password', 'store_id'],
            'redx' => ['access_token'],
        ];
    }

    public function adapterFor(CourierAccount $account): CourierAdapter
    {
        return $this->adapter($account->courier, $account->credentials);
    }

    /**
     * @param  array<string, mixed>  $credentials
     */
    public function adapter(string $courier, array $credentials): CourierAdapter
    {
        return match ($courier) {
            'steadfast' => new SteadfastAdapter($credentials),
            'pathao' => new PathaoAdapter($credentials),
            'redx' => new RedxAdapter($credentials),
            default => throw new InvalidArgumentException("Unknown courier [{$courier}]."),
        };
    }
}
