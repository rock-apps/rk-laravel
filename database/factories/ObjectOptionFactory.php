<?php

/** @var Factory $factory */

use Rockapps\RkLaravel\Models\ObjectOption;
use Faker\Generator as Faker;
use Illuminate\Database\Eloquent\Factory;

$factory->define(ObjectOption::class, function (Faker $faker) {
    //$status = \App\Models\ConfigOption::whereType(\Rockapps\RkLaravel\Constants\Constants::STATUS_PROJETOS)->inRandomOrder()->firstOrFail();
    return [
        ###### REPLACE-FACTORY-START ######
		'config_option_id' => null,
		'object_id' => null,
		'object_type' => $faker->words(3,true),
		###### REPLACE-FACTORY-END ######
    ];
});

