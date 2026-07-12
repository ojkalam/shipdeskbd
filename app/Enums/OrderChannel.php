<?php

namespace App\Enums;

enum OrderChannel: string
{
    case Manual = 'manual';
    case WooCommerce = 'woocommerce';
    case Shopify = 'shopify';
    case Api = 'api';
}
