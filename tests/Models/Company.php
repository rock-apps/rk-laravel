<?php

namespace Rockapps\RkLaravel\Tests\Models;

use Rockapps\RkLaravel\Models\ModelBase;
use Rockapps\RkLaravel\Traits\HasAddress;
use Rockapps\RkLaravel\Traits\HasAddresses;

class Company extends ModelBase
{
    use HasAddress, HasAddresses;
    // Disable Laravel's mass assignment protection
    protected $guarded = [];
}
