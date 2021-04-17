<?php

namespace Rockapps\RkLaravel\Services;

use Rockapps\RkLaravel\Events\InvitedUserSignedUp;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Models\User;

class SignUpService
{
    public static function run(User $new_user)
    {
        /** @var User $user_model */
        /** @var User $user_in_platform */
        $user_model = config('rk-laravel.user.model');

        /**
         * Adicionar créditos ou bônus de entrada
         */
    }
}
