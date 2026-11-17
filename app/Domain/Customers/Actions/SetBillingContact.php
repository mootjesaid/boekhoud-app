<?php

namespace App\Domain\Customers\Actions;

use App\Domain\Customers\Models\Customer;
use App\Domain\Customers\Models\CustomerContact;
use Illuminate\Validation\ValidationException;

class SetBillingContact
{
    /**
     * @return void
     *
     * this function sets the billing contact for a customer
     */
    public function execute(Customer $customer, CustomerContact $contact): void
    {
        if ($contact->customer_id !== $customer->id) {
            throw ValidationException::withMessages([
                'contact' => 'Deze contactpersoon hoort niet bij deze klant.',
            ]);
        }

        $customer->billing_contact_id = $contact->id;
        $customer->save();
    }
}
