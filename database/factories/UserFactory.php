<?php

/** @var Factory $factory */

use Faker\Generator as Faker;
use Illuminate\Database\Eloquent\Factory;
use Rockapps\RkLaravel\Models\User;

$factory->define(User::class, function (Faker $faker) {
    return [
        'name' => $faker->name,
        'email' => $faker->email,
        'password' => '12345678',
        'document' => '10684584700',
        'birth_date' => '1990-01-01',
        'mobile' => '21999998888'
    ];
});
