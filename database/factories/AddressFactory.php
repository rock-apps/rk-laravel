<?php

/** @var Factory $factory */

use Faker\Generator as Faker;
use Illuminate\Database\Eloquent\Factory;
use Rockapps\RkLaravel\Models\Address;

$factory->define(Address::class, function (Faker $faker) {

    $faker->addProvider(new \Faker\Provider\pt_BR\Address($faker));
    return [
        'name' => $faker->randomElement(['Casa', 'Trabalho']),
        'street' => $faker->streetName,
        'complement' => $faker->randomElement([null, $faker->secondaryAddress]),
        'number' => $faker->numberBetween(1, 5000),
        'city' => $faker->city,
        'state' => $faker->regionAbbr, // pt-br
        'district' => $faker->city,
        'country' => $faker->country,
        'zipcode' => '22621140',
    ];
});
