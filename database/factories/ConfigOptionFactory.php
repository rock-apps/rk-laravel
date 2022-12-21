<?php

/** @var Factory $factory */

use Faker\Generator as Faker;
use Illuminate\Database\Eloquent\Factory;
use Rockapps\RkLaravel\Models\ConfigOption;

$factory->define(ConfigOption::class, function (Faker $faker) {
    //$status = \Rockapps\RkLaravel\Models\ConfigOption::whereType(\Rockapps\RkLaravel\Constants\Constants::STATUS_PROJETOS)->inRandomOrder()->firstOrFail();
    return [
        ###### REPLACE-FACTORY-START ######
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

