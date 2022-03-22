<?php

namespace Rockapps\RkLaravel\Services;

use Rockapps\RkLaravel\Events\InvitedUserSignedUp;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Models\OrderVirtualUnit;
use Rockapps\RkLaravel\Models\User;

class MenuService
{
    public static function run(User $user):array
    {
        return [];
    }
}
