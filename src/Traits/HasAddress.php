<?php

namespace Rockapps\RkLaravel\Traits;

use Illuminate\Database\Eloquent\Collection;
use Rockapps\RkLaravel\Models\Address;

/**
 * Trait HasAddress
 * @package Rockapps\RkLaravel\Traits
 *
 * @property Collection|Address[] $address
 */
trait HasAddress
{
    public function address()
    {
        return $this->morphOne(Address::class, 'related');
    }
}
