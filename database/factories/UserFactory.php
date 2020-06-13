<?php

/** @var Factory $factory */

use Faker\Generator as Faker;
use Illuminate\Database\Eloquent\Factory;
use Rockapps\RkLaravel\Models\User;

$factory->define(User::class, function (Faker $faker) {
    $faker->addProvider(new \Faker\Provider\pt_BR\Person($faker));
    return [
        'name' => $faker->name,
        'email' => $faker->email,
        'password' => '12345678',
        'document' => $faker->cpf,
        'birth_date' => '1990-01-01',
        'telephone' => '21999998888',
        'mobile' => '21999998888',
        'gender' => $faker->randomElement([User::GENDER_MALE,User::GENDER_MALE]),
    ];
});
