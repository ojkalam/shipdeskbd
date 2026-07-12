<?php

namespace App\Enums;

enum SubscriptionStatus: string
{
    case Trialing = 'trialing';
    case Active = 'active';
    case Cancelled = 'cancelled';
    case Expired = 'expired';
}
