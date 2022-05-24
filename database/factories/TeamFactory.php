<?php

/** @var Factory $factory */

use Rockapps\RkLaravel\Models\Team;
use Faker\Generator as Faker;
use Illuminate\Database\Eloquent\Factory;

$factory->define(Team::class, function (Faker $faker) {
    return \Rockapps\RkLaravel\Models\ConfigOption::factory([
        'type'=>\Rockapps\RkLaravel\Constants\Constants::CO_TIMES
    ],1,[],false)->toArray();
});

//$factory->state(Team::class, Team::CONSTA, function () {
//    return ['mode' => 'ABCDEF'];
//});


