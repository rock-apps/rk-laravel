<?php

namespace Rockapps\RkLaravel\Models;

use Rockapps\RkLaravel\Traits\HasAddress;
use Rockapps\RkLaravel\Traits\HasAddresses;

class User extends ModelBase
{
    use HasAddress, HasAddresses;
    // Disable Laravel's mass assignment protection
    protected $guarded = [];
}
