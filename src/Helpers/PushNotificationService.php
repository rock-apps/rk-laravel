<?php

namespace Rockapps\RkLaravel\Helpers;

use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Models\User;

class PushNotificationService
{
    public static function findUsersByKey($key)
    {
        if ($key === 'ALL') {
            return User::all();
        }

        throw new ResourceException('O grupo de destinarios não foi configurado.');
    }
}
