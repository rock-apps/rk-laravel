<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use Faker\Generator as Faker;
use Rockapps\RkLaravel\Models\Product;

$factory->define(Product::class, function (Faker $faker) {
    $company = \Rockapps\RkLaravel\Models\Company::all()->random(1)->first();
    $category = factory(\Rockapps\RkLaravel\Models\Category::class)->create([
        'model_type' => Product::class
    ]);

    $n1 = ['Bolo', 'Corte', 'Hambúrguer', 'Prato', 'Churrasco', 'Assado'];
    $n2 = ['Especial', 'de Chocolate', 'de Costela', 'de Frango', 'de Linguiça', 'com Bacon'];

    return [
        'name' => $faker->randomElement($n1) . ' ' . $faker->randomElement($n2),
        'comments' => $faker->paragraph(1),
        'active' => true,
        'image' => $faker->imageUrl(),
        'unit_value' => $faker->randomFloat(1, 7, 30),
        'company_id' => $company ? $company->id : null,
        'category_id' => $category ? $category->id : null,
    ];
});
