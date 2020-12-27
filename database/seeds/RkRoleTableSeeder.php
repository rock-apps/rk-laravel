<?php

use Rockapps\RkLaravel\Constants\Constants;
use Illuminate\Database\Seeder;
use Rockapps\RkLaravel\Models\Permission;
use Rockapps\RkLaravel\Models\Role;

class RkRoleTableSeeder extends Seeder
{
    public function run()
    {
        if(env('DB_CONNECTION') !== 'sqlite') {
//            \DB::statement('SET FOREIGN_KEY_CHECKS = 0');
        }
        Eloquent::unguard();
        Role::truncate();

        $editCompany = new Permission();
        $editCompany->name = 'edit-company';
        $editCompany->save();

        /** @var Role $role_admin */
        Role::firstOrCreate([
            'name' => Constants::ROLE_ADMIN,
            'display_name' => "Administrador",
        ]);
        /** @var Role $role_admin */
        Role::firstOrCreate([
            'name' => Constants::ROLE_CUSTOMER,
            'display_name' => "Cliente",
        ]);
        Role::firstOrCreate([
            'name' => Constants::ROLE_COMPANY,
            'display_name' => "Empresa",
        ]);

        /** @var Role $role_customer */
        Role::firstOrCreate([
            'name' => Constants::ROLE_USER,
            'display_name' => "Usuário",
        ]);


    }
}
