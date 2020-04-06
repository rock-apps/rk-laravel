<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use Faker\Generator as Faker;
use Rockapps\RkLaravel\Models\User;

$factory->define(\Rockapps\RkLaravel\Models\BankAccount::class, function (Faker $faker) {
    return [

        'pgm_bank_id' => $faker->numberBetween(100000, 999999),
        'bank_code' => $faker->numberBetween(2, 300),
        'agencia' => $faker->numberBetween(1000, 9999),
        'agencia_dv' => $faker->randomElement([$faker->numberBetween(0, 9),null]),
        'conta' => $faker->numberBetween(1000, 9999),
        'conta_dv' => $faker->randomElement([$faker->numberBetween(0, 9),null]),
        'document_number' => 10684584700,
        'legal_name' => $faker->name,
        'type' => $faker->randomElement(\Rockapps\RkLaravel\Models\BankAccount::TYPES),
        'owner_id' => factory(User::class)->create()->id,
        'owner_type' => User::class,
    ];
});
