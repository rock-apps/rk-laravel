<?php

namespace Rockapps\RkLaravel\Models;

use Rockapps\RkLaravel\Traits\HasAddress;
use Rockapps\RkLaravel\Traits\HasAddresses;

class UserDevice extends ModelBase
{
    // Disable Laravel's mass assignment protection
    protected $guarded = [];
}
