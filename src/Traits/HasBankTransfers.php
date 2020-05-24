<?php

namespace Rockapps\RkLaravel\Traits;

use Illuminate\Database\Eloquent\Collection;
use Rockapps\RkLaravel\Models\Address;
use Rockapps\RkLaravel\Models\BankTransfer;

/**
 * Trait HasBankTransfers
 * @package Rockapps\RkLaravel\Traits
 *
 * @property Collection|Address[] $address
 */
trait HasBankTransfers
{
    public function bankTransfers()
    {
        return $this->morphMany(BankTransfer::class, 'transfered');
    }
}
