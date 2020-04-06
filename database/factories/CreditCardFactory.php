<?php

/** @var Factory $factory */

use Faker\Generator as Faker;
use Illuminate\Database\Eloquent\Factory;
use Rockapps\RkLaravel\Models\CreditCard;
use Rockapps\RkLaravel\Tests\Models\Customer;

$factory->define(CreditCard::class, function (Faker $faker) {
    return [
        'pgm_card_id' => $faker->numberBetween(100000, 999999),
        'brand' => 'visa',
        'last_digits' => '1234',
        'valid' => 1,
        'holder_name' => 'Usuário Teste',
        'expiration_date' => '1225',
        'default' => $faker->randomElement([0, 1]),
        'owner_id' => factory(Customer::class)->create()->id,
        'owner_type' => Customer::class,
    ];
});
