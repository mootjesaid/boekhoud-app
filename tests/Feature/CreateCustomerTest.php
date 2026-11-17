<?php

use App\Domain\Customers\Actions\CreateCustomer;
use App\Domain\Customers\Models\Customer;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('een klant kan worden aangemaakt', function () {
    $customer = (new CreateCustomer)->execute([
        'type' => 'business',
        'name' => 'Testbedrijf',
        'country_code' => 'NL',
        'address_line_1' => 'Teststraat 1',
        'city' => 'Deventer',
    ]);

    expect($customer)->toBeInstanceOf(Customer::class)
        ->and($customer->exists)->toBeTrue()
        ->and($customer->name)->toBe('Testbedrijf');
});
