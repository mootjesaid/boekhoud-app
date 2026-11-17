
<?php

use App\Domain\Customers\Data\CustomerRules;
use Illuminate\Support\Facades\Validator;

test('verplichte klantgegevens mogen niet ontbreken', function () {
    $validator = Validator::make([], CustomerRules::rules());

    expect($validator->fails())->toBeTrue()
        ->and($validator->errors()->keys())->toContain(
            'type',
            'name',
            'country_code',
            'address_line_1',
            'city',
        );
});

test('geldige klantgegevens worden geaccepteerd', function () {
    $validator = Validator::make([
        'type' => 'business',
        'name' => 'Testbedrijf',
        'email' => 'info@example.com',
        'country_code' => 'NL',
        'address_line_1' => 'Teststraat 1',
        'city' => 'Deventer',
        'default_currency' => 'EUR',
    ], CustomerRules::rules());

    expect($validator->passes())->toBeTrue();
});

test('een ongeldig e-mailadres wordt geweigerd', function () {
    $validator = Validator::make([
        'type' => 'business',
        'name' => 'Testbedrijf',
        'email' => 'geen-geldig-emailadres',
        'country_code' => 'NL',
        'address_line_1' => 'Teststraat 1',
        'city' => 'Deventer',
    ], CustomerRules::rules());

    expect($validator->fails())->toBeTrue()
        ->and($validator->errors()->has('email'))->toBeTrue();
});
