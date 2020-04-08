<?php

/** @var Factory $factory */

use Faker\Generator as Faker;
use Illuminate\Database\Eloquent\Factory;
use Rockapps\RkLaravel\Helpers\PagarMe\PagarMeCreditCard;
use Rockapps\RkLaravel\Helpers\PagarMe\PagarMeCustomer;
use Rockapps\RkLaravel\Models\Address;
use Rockapps\RkLaravel\Models\CreditCard;
use Rockapps\RkLaravel\Models\Payment;
use Rockapps\RkLaravel\Tests\Models\Customer;
use Rockapps\RkLaravel\Tests\Models\Order;

$factory->define(Order::class, function (Faker $faker) {
    $customer = factory(Customer::class)->create();
    return [
        'credit_card_id' => null,
        'address_id' => factory(Address::class)->create([
            'related_type' => Customer::class,
            'related_id' => $customer->id
        ])->id,
        'gateway' => $faker->randomElement(Payment::GATEWAYS),
        'comments_operator' => $faker->sentence,
        'boleto_instructions' => null,
        'boleto_expiration_date' => null,
        'boleto_barcode' => null,
        'value' => $faker->numberBetween(100000, 999999) + $faker->numberBetween(0, 99) / 100,
        'status' => Payment::STATUS_NOT_STARTED,
        'pgm_transaction_id' => null,
        'payer_id' => $customer->id,
        'payer_type' => Customer::class,
//        'purchaseable_id' => factory(Customer::class)->create()->id,
//        'purchaseable_type' => Customer::class,
    ];
});
$factory->state(Payment::class, 'cash', function ($faker) {
    $customer = factory(Customer::class)->create([
        'can_pay_with_cash' => true,
    ]);
    return [
        'payer_id' => $customer->id,
        'payer_type' => Customer::class,
        'gateway' => Payment::GATEWAY_CASH,
    ];
});
