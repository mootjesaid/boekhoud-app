<?php

namespace App\Domain\Customers\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $id
 * @property string $customer_id
 * @property string $name
 * @property string|null $email
 * @property string|null $phone
 * @property string|null $job_title
 */
class CustomerContact extends Model
{
    use HasUuids;

    protected $fillable = [
        'customer_id',
        'name',
        'email',
        'phone',
        'job_title',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
