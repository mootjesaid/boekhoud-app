<?php

namespace App\Domain\Customers\Actions;

use App\Domain\Customers\Models\Customer;

class CreateCustomer
{
    public function execute(array $data): Customer
    {
        return Customer::create($data);
    }
}
