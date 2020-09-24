<?php

/** @var Factory $factory */

use Faker\Generator as Faker;
use Illuminate\Database\Eloquent\Factory;
use Rockapps\RkLaravel\Interfaces\PurchaseableInterface;
use Rockapps\RkLaravel\Models\Address;
use Rockapps\RkLaravel\Tests\Models\Order;
use Rockapps\RkLaravel\Models\User;

$factory->define(Order::class, function (Faker $faker) {
    $user = factory(User::class)->create();
    return [
        'comments_operator' => $faker->sentence,
        'value' => $faker->numberBetween(100000, 999999) + $faker->numberBetween(0, 99) / 100,
        'status' => PurchaseableInterface::STATUS_PENDING_PURCHASE,
        'owner_id' => $user->id,
        'owner_type' => User::class,
        'address_id' => factory(Address::class)->create([
            'related_type' => User::class,
            'related_id' => $user->id
        ])->id,
    ];
});
//$factory->state(Order::class, 'cash', function ($faker) {
//    return [
//        'payer_id' => $customer->id,
//        'payer_type' => Customer::class,
//        'gateway' => Payment::GATEWAY_CASH,
//    ];
//});
