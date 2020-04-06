<?php

/** @var Factory $factory */

use Faker\Generator as Faker;
use Illuminate\Database\Eloquent\Factory;
use Rockapps\RkLaravel\Models\CreditCard;
use Rockapps\RkLaravel\Models\Payment;
use Rockapps\RkLaravel\Models\User;

$factory->define(Payment::class, function (Faker $faker) {
    return [
        'credit_card_id' => factory(CreditCard::class)->create()->id,
        'gateway' => $faker->randomElement(Payment::GATEWAYS),
        'comments_operator' => $faker->sentence,
        'boleto_instructions' => $faker->sentence,
        'boleto_expiration_date' => $faker->date(),
        'boleto_barcode' => $faker->uuid,
        'value' => $faker->numberBetween(100000, 999999) + $faker->numberBetween(0, 99) / 100,
        'status' => $faker->randomElement(Payment::STATUSES),
        'pgm_payment_id' => $faker->numberBetween(100000, 999999),
        'payable_id' => factory(User::class)->create()->id,
        'payable_type' => User::class,
        'relateable_id' => factory(User::class)->create()->id,
        'relateable_type' => User::class,
    ];
});
