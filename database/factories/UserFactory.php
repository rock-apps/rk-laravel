<?php

/** @var Factory $factory */

use Faker\Generator as Faker;
use Illuminate\Database\Eloquent\Factory;
use Rockapps\RkLaravel\Models\User;

$factory->define(User::class, function (Faker $faker) {
    return [

        'name' => $faker->name,
        'email' => $faker->name,
        'password' => $faker->name,
    ];
});
