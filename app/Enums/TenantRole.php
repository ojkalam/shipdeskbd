<?php

namespace App\Enums;

enum TenantRole: string
{
    case Owner = 'owner';
    case Admin = 'admin';
    case Staff = 'staff';

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Roles that can be granted through an invitation.
     *
     * @return array<int, string>
     */
    public static function invitable(): array
    {
        return [self::Admin->value, self::Staff->value];
    }
}
