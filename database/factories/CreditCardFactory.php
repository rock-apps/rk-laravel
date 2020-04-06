<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use Faker\Generator as Faker;
use Rockapps\RkLaravel\Models\CreditCard;
use Rockapps\RkLaravel\Models\User;

$factory->define(CreditCard::class, function (Faker $faker) {
    return [
        'pgm_card_id' => $faker->numberBetween(100000, 999999),
        'brand' => 'visa',
        'last_digits' => '1234',
        'valid' => 1,
        'holder_name' => 'Usuário Teste',
        'expiration_date' => '1225',
        'default' => $faker->randomElement([0, 1]),
        'owner_id' => factory(User::class)->create()->id,
        'owner_type' => User::class,
    ];
});
