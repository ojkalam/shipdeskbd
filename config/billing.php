<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Subscription billing
    |--------------------------------------------------------------------------
    */

    // Plan slug new tenants are trialed on (must exist in the plans table).
    'trial_plan' => env('BILLING_TRIAL_PLAN', 'lite'),

    // Trial length in days for newly registered tenants.
    'trial_days' => (int) env('BILLING_TRIAL_DAYS', 14),

    // Paid subscription period length in days.
    'period_days' => (int) env('BILLING_PERIOD_DAYS', 30),

];
