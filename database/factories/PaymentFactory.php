<?php

/** @var Factory $factory */

use Faker\Generator as Faker;
use Illuminate\Database\Eloquent\Factory;
use Rockapps\RkLaravel\Models\Address;
use Rockapps\RkLaravel\Models\CreditCard;
use Rockapps\RkLaravel\Models\Payment;
use Rockapps\RkLaravel\Tests\Models\Customer;

$factory->define(Payment::class, function (Faker $faker) {
    $customer = factory(Customer::class)->create();
    $address = factory(Address::class)->create([
        'related_type' => Customer::class,
        'related_id' => $customer->id
    ]);
    return [
        'credit_card_id' => factory(CreditCard::class)->create([
            'owner_id' => $customer->id,
            'owner_type' => Customer::class,
        ])->id,
        'address_id' => factory(Address::class)->create([
            'related_type' => Customer::class,
            'related_id' => $customer->id
        ])->id,
        'gateway' => $faker->randomElement(Payment::GATEWAYS),
        'comments_operator' => $faker->sentence,
        'boleto_instructions' => $faker->sentence,
        'boleto_expiration_date' => $faker->date(),
        'boleto_barcode' => $faker->uuid,
        'value' => $faker->numberBetween(100000, 999999) + $faker->numberBetween(0, 99) / 100,
        'status' => $faker->randomElement(Payment::STATUSES),
        'pgm_transaction_id' => $faker->numberBetween(100000, 999999),
        'payer_id' => $customer->id,
        'payer_type' => Customer::class,
//        'purchaseable_id' => factory(Customer::class)->create()->id,
//        'purchaseable_type' => Customer::class,
    ];
});
