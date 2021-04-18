<?php

namespace Rockapps\RkLaravel\Services;

use Rockapps\RkLaravel\Events\InvitedUserSignedUp;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Models\User;

class UserGetBalanceService
{
    public static function run(User $user)
    {
//        $user = $user->getProjectUser();

        return 0;
    }
}
