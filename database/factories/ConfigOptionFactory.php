<?php

/** @var Factory $factory */

use Rockapps\RkLaravel\Models\ConfigOption;
use Faker\Generator as Faker;
use Illuminate\Database\Eloquent\Factory;

$factory->define(ConfigOption::class, function (Faker $faker) {
    //$status = \App\Models\ConfigOption::whereType(\App\Constants\Constants::STATUS_PROJETOS)->inRandomOrder()->firstOrFail();
    return [
        ###### REPLACE-FACTORY-START ######
		'slug' => $faker->words(3,true),
		'type' => $faker->words(3,true),
		'name' => $faker->words(3,true),
		'short_name' => $faker->words(3,true),
		'object_type' => $faker->words(3,true),
		'description' => $faker->words(3,true),
		'active' => $faker->boolean(),
		'system' => $faker->boolean(),
		'readonly' => $faker->boolean(),
		'color' => $faker->words(3,true),
		'back_color' => $faker->words(3,true),
		'icon' => $faker->words(3,true),
		'icon_family' => $faker->words(3,true),
		'parent_id' => $faker->numberBetween(0,10000),
		'image' => $faker->numberBetween(0,10000),
		'sequence' => $faker->numberBetween(0,10000),
		'meta' => $faker->words(3,true),
		'company_id' => $faker->numberBetween(0,10000),
		'tenant_id' => $faker->numberBetween(0,10000),
		'user_id' => $faker->numberBetween(0,10000),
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
        'type' =>$faker->word(),
        'name' =>$faker->word(),
        'description' =>$faker->sentences(3,1),
//        'object_type' =>$faker->word(),
        'active' =>true,
        'color' =>$faker->hexColor,
        'back_color' =>$faker->hexColor,
    ];
});

