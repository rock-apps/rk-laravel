<?php

/** @var Factory $factory */

use Faker\Generator as Faker;
use Illuminate\Database\Eloquent\Factory;
use Rockapps\RkLaravel\Helpers\PagarMe\PagarMeCreditCard;
use Rockapps\RkLaravel\Helpers\PagarMe\PagarMeCustomer;
use Rockapps\RkLaravel\Interfaces\PurchaseableInterface;
use Rockapps\RkLaravel\Models\Address;
use Rockapps\RkLaravel\Models\CreditCard;
use Rockapps\RkLaravel\Models\Payment;
use Rockapps\RkLaravel\Tests\Models\Customer;
use Rockapps\RkLaravel\Tests\Models\Order;

$factory->define(Order::class, function (Faker $faker) {
    $customer = factory(Customer::class)->create();
    return [
        'comments_operator' => $faker->sentence,
        'value' => $faker->numberBetween(100000, 999999) + $faker->numberBetween(0, 99) / 100,
        'status' => PurchaseableInterface::STATUS_PENDING,
        'owner_id' => $customer->id,
        'owner_type' => Customer::class,
        'address_id' => factory(Address::class)->create([
            'related_type' => Customer::class,
            'related_id' => $customer->id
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
