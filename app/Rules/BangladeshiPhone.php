<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class BangladeshiPhone implements ValidationRule
{
    /**
     * Valid after normalization: 11 digits, starts 01, operator digit 3-9.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || preg_match('/^01[3-9]\d{8}$/', $value) !== 1) {
            $fail('The :attribute must be a valid Bangladeshi mobile number (01XXXXXXXXX).');
        }
    }

    /**
     * Normalize user input to the canonical 01XXXXXXXXX form:
     * strips spaces/dashes and a leading +88 / 88 country code.
     */
    public static function normalize(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $digits = preg_replace('/[^0-9]/', '', $value) ?? '';

        if (str_starts_with($digits, '880')) {
            $digits = substr($digits, 2);
        }

        return $digits;
    }
}
