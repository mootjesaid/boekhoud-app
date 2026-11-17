<?php

namespace App\Livewire\Forms;

use App\Domain\Customers\Data\CustomerRules;
use Livewire\Form;

class CustomerForm extends Form
{
    public string $type = 'business';

    public string $name = '';

    public ?string $email = null;

    public ?string $phone = null;

    public ?string $vat_number = null;

    public ?string $registration_number = null;

    public string $country_code = 'NL';

    public string $address_line_1 = '';

    public ?string $address_line_2 = null;

    public ?string $postal_code = null;

    public string $city = '';

    public string $default_currency = 'EUR';

    protected function rules(): array
    {
        return CustomerRules::rules();
    }
}
