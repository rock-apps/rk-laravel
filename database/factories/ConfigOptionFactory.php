<?php

/** @var Factory $factory */

use Faker\Generator as Faker;
use Illuminate\Database\Eloquent\Factory;
use Rockapps\RkLaravel\Models\ConfigOption;

$factory->define(ConfigOption::class, function (Faker $faker) {
    //$status = \Rockapps\RkLaravel\Models\ConfigOption::whereType(\Rockapps\RkLaravel\Constants\Constants::STATUS_PROJETOS)->inRandomOrder()->firstOrFail();
    return [
        ###### REPLACE-FACTORY-START ######
		'active' => $faker->boolean(),
		'back_color' => $faker->words(3,true),
		'color' => $faker->words(3,true),
		'company_id' => null,
		'description' => $faker->words(3,true),
		'icon' => $faker->words(3,true),
		'icon_family' => $faker->words(3,true),
		'image' => $faker->numberBetween(0,10000),
		'meta' => $faker->words(3,true),
		'name' => $faker->words(3,true),
		'object_type' => $faker->words(3,true),
		'parent_id' => null,
		'readonly' => $faker->boolean(),
		'sequence' => $faker->numberBetween(0,10000),
		'short_name' => $faker->words(3,true),
		'slug' => $faker->words(3,true),
		'system' => $faker->boolean(),
		'tenant_id' => null,
		'type' => $faker->words(3,true),
		'user_id' => null,
		###### REPLACE-FACTORY-END ######
        'slug' => null,
//        'type' => null,
//        'name' => null,
        'short_name' => null,
        'object_type' => null,
//        'description' => null,
//        'active' => null,
        'system' => false,
        'readonly' => false,
//        'color' => null,
//        'back_color' => null,
        'icon' => null,
        'icon_family' => null,
        'parent_id' => null,
        'image' => null,
        'sequence' => null,
        'meta' => null,
        'company_id' => null,
        'tenant_id' => null,
        'user_id' => null,
        'type' => $faker->word(),
        'name' => $faker->word(),
        'description' => $faker->sentences(3, 1),
//        'object_type' =>$faker->word(),
        'active' => true,
        'color' => $faker->hexColor,
        'back_color' => $faker->hexColor,
    ];
});

