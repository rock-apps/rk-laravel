<?php

namespace Rockapps\RkLaravel\Traits;

use Illuminate\Database\Eloquent\Collection;
use Rockapps\RkLaravel\Models\Address;
use Rockapps\RkLaravel\Models\CreditCard;

/**
 * Trait HasAddress
 * @package Rockapps\RkLaravel\Traits
 *
 * @property Collection|Address[] $address
 */
trait Payable
{
    public function creditCards()
    {
        return $this->morphMany(CreditCard::class,'owner');
    }

}
