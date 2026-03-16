<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class PakistaniPhoneRule implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, \Closure $fail): void
    {
        // Accept formats like: 03001234567, +923001234567, 00923001234567
//        if (!preg_match('/^(03[0-9]{9}|00923[0-9]{9}|\+923[0-9]{9})$/', $value)) {
//            $fail('The :attribute must be a valid phone number.');
//        }
        if (!preg_match('/^3[0-9]{9}$/', $value)) {
            $fail('The :attribute must be a valid phone number.');
        }

    }
}
