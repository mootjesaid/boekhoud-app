<?php

use App\Domain\Customers\Actions\SetBillingContact;
use App\Domain\Customers\Models\Customer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;

uses(RefreshDatabase::class);

test('een contactpersoon kan als factuurcontact worden ingesteld', function () {
    $customer = Customer::create([
        'type' => 'business',
        'name' => 'Testbedrijf',
        'country_code' => 'NL',
        'address_line_1' => 'Teststraat 1',
        'city' => 'Deventer',
    ]);

    $contact = $customer->contacts()->create([
        'name' => 'Jan Jansen',
        'email' => 'jan@example.com',
    ]);

    (new SetBillingContact)->execute($customer, $contact);

    expect($customer->fresh()->billing_contact_id)->toBe($contact->id);
});

test('een contactpersoon van een andere klant wordt geweigerd', function () {
    $customer = Customer::create([
        'type' => 'business',
        'name' => 'Bedrijf A',
        'country_code' => 'NL',
        'address_line_1' => 'Straat 1',
        'city' => 'Deventer',
    ]);

    $otherCustomer = Customer::create([
        'type' => 'business',
        'name' => 'Bedrijf B',
        'country_code' => 'NL',
        'address_line_1' => 'Straat 2',
        'city' => 'Deventer',
    ]);

    $contact = $otherCustomer->contacts()->create([
        'name' => 'Jan Jansen',
    ]);

    expect(fn () => (new SetBillingContact)->execute($customer, $contact))
        ->toThrow(ValidationException::class)
        ->and($customer->fresh()->billing_contact_id)->toBeNull();

});
