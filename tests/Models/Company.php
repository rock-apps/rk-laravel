<?php

namespace Rockapps\RkLaravel\Tests\Models;

use Rockapps\RkLaravel\Interfaces\HasBankAccountInterface;
use Rockapps\RkLaravel\Models\ModelBase;
use Rockapps\RkLaravel\Traits\HasAddress;
use Rockapps\RkLaravel\Traits\HasAddresses;
use Rockapps\RkLaravel\Traits\HasBankAccounts;

class Company extends ModelBase implements HasBankAccountInterface
{
    use HasAddress, HasAddresses, HasBankAccounts;
    // Disable Laravel's mass assignment protection
    protected $guarded = [];
}
