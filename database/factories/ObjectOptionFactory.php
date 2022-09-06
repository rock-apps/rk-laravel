<?php

/** @var Factory $factory */

use Rockapps\RkLaravel\Models\ConfigOption;
use Rockapps\RkLaravel\Models\ObjectOption;
use Faker\Generator as Faker;
use Illuminate\Database\Eloquent\Factory;

$factory->define(ObjectOption::class, function (Faker $faker) {
    $c = ConfigOption::query()->inRandomOrder()->firstOrFail();
    return [
        ###### REPLACE-FACTORY-START ######
		'config_option_id' => $c->id,
		'object_id' => null,
		'object_type' => $faker->words(3,true),
		###### REPLACE-FACTORY-END ######
		'object_type' => null,
    ];
});

