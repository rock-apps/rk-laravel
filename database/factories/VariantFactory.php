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
        'color' => $faker->words(3, true),
        'description' => $faker->words(3, true),
        'icon' => $faker->words(3, true),
        'icon_family' => $faker->words(3, true),
        'image' => $faker->words(3, true),
        'name' => $faker->words(3, true),
        'sequence' => $faker->numberBetween(0, 10000),
        'style' => $faker->words(3, true),
        'type' => $faker->words(3, true),
        'url' => $faker->words(3, true),
        'value' => $faker->words(3, true),
        'value_cast' => $faker->words(3, true),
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

