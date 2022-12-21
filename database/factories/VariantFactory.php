<?php

/** @var Factory $factory */

use Faker\Generator as Faker;
use Illuminate\Database\Eloquent\Factory;
use Rockapps\RkLaravel\Models\Parameter;
use Rockapps\RkLaravel\Models\Variant;

$factory->define(Variant::class, function (Faker $faker) {
    //$status = \App\Models\ConfigOption::whereType(\Rockapps\RkLaravel\Constants\Constants::STATUS_PROJETOS)->inRandomOrder()->firstOrFail();
    return [
        ###### REPLACE-FACTORY-START ######
		###### REPLACE-FACTORY-END ######
        'name' => 'Variant Teste',
        'type' => 'cor',
        'value' => $faker->colorName,
        'value_cast' => Parameter::TYPE_STRING,
        'description' => $faker->sentence,
        'icon' => 'fa fa-home',
        'color' => $faker->hexColor,
        'sequence' => $faker->randomNumber(1),
    ];
});

