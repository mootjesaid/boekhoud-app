<?php

namespace App\Domain\Customers\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property string $id
 * @property string $type
 * @property string $name
 * @property string|null $email
 * @property string|null $phone
 * @property string|null $vat_number
 * @property string|null $registration_number
 * @property string $country_code
 * @property string $address_line_1
 * @property string|null $address_line_2
 * @property string|null $postal_code
 * @property string $city
 * @property string $default_currency
 * @property string|null $billing_contact_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class Customer extends Model
{
    use HasUuids;

    protected $fillable = [
        'type',
        'name',
        'email',
        'phone',
        'vat_number',
        'registration_number',
        'country_code',
        'address_line_1',
        'address_line_2',
        'postal_code',
        'city',
        'default_currency',
    ];

    public function contacts(): HasMany
    {
        return $this->hasMany(CustomerContact::class);
    }

    public function billingContact(): BelongsTo
    {
        return $this->belongsTo(CustomerContact::class, 'billing_contact_id');
    }
}
