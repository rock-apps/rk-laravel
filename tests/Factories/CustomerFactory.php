<?php

/** @var Factory $factory */

use Faker\Generator as Faker;
use Illuminate\Database\Eloquent\Factory;
use Rockapps\RkLaravel\Models\Address;
use Rockapps\RkLaravel\Models\User;
use Rockapps\RkLaravel\Tests\Models\Company;
use Rockapps\RkLaravel\Tests\Models\Customer;

$factory->define(Customer::class, function (Faker $faker) {
    return app(Illuminate\Database\Eloquent\Factory::class)
        ->raw(User::class,[]);

});
