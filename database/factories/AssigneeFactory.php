<?php

/** @var Factory $factory */

use Faker\Generator as Faker;
use Illuminate\Database\Eloquent\Factory;
use Rockapps\RkLaravel\Models\Assignee;

$factory->define(Assignee::class, function (Faker $faker) {
    return [
//        'assignee_type' => $faker->words(3,true),
//        'assignee_id' => $faker->numberBetween(0,10000),
//        'object_type' => $faker->words(3,true),
//        'object_id' => $faker->numberBetween(0,10000),
        'can_read' => $faker->boolean(),
        'can_write' => $faker->boolean(),
    ];
});
