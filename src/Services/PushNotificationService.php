<?php

namespace Rockapps\RkLaravel\Services;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Models\PushNotification;
use Rockapps\RkLaravel\Models\Role;
use Rockapps\RkLaravel\Models\Team;
use Rockapps\RkLaravel\Models\User;

class PushNotificationService
{
    public static function destinations(): Collection
    {
        return collect([
            ['id' => 1, 'key' => 'USERS_ALL', 'label' => 'Todos os Usuários'],
            ['id' => 2, 'key' => 'USERS_ADMIN', 'label' => 'Todos os Administradores'],
            ['id' => 3, 'key' => 'USER', 'label' => 'Usuário'],
            ['id' => 4, 'key' => 'TEAM', 'label' => 'Time'],
            ['id' => 5, 'key' => 'ROLE', 'label' => 'Papel'],
            ['id' => 9999, 'key' => 'CUSTOM', 'label' => 'Customizado'],
        ]);
    }

    public static function findUsersByKey($key, PushNotification $pushNotification): Collection
    {
        switch ($key) {
            case 'USERS_ALL':
                return User::all();
            case 'USERS_ADMIN':
                return User::withRole('admin')->all();
            case 'USER':
                return collect([User::findOrFail($pushNotification->destination_model_id)]);
            case 'TEAM':
                return Team::findOrFail($pushNotification->destination_model_id)->users;
            case 'ROLE':
                $role = Role::findOrFail($pushNotification->destination_model_id);
                return User::withRole($role->name)->get();
            default:

        }

        throw new ResourceException('O grupo de destinatários não foi configurado.');
    }
}
