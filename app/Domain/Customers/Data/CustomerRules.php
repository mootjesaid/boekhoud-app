<?php

namespace App\Domain\Customers\Data;

final class CustomerRules
{
    public static function rules(): array
    {
        return [
            'type' => ['required', 'in:business,individual'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'vat_number' => ['nullable', 'string', 'max:255'],
            'registration_number' => ['nullable', 'string', 'max:255'],
            'country_code' => ['required', 'string', 'size:2'],
            'address_line_1' => ['required', 'string', 'max:255'],
            'address_line_2' => ['nullable', 'string', 'max:255'],
            'postal_code' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'default_currency' => ['sometimes', 'in:EUR,USD,GBP'],
        ];
    }
}
