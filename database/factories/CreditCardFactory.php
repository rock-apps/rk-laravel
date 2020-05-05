<?php

/** @var Factory $factory */

use Faker\Generator as Faker;
use Illuminate\Database\Eloquent\Factory;
use Rockapps\RkLaravel\Helpers\PagarMe\PagarMeCreditCard;
use Rockapps\RkLaravel\Models\CreditCard;
use Rockapps\RkLaravel\Tests\Models\Customer;

$factory->define(CreditCard::class, function (Faker $faker) {

    $exp = '1223';

    return [
        'pgm_card_id' => '12345678',
        'brand' => 'visa',
        'last_digits' => '1234',
        'valid' => 1,
        'holder_name' => 'Usuário Teste',
        'expiration_date' => $exp,
        'default' => $faker->randomElement([0, 1]),
        'owner_id' => factory(\Rockapps\RkLaravel\Models\User::class)->create()->id,
        'owner_type' => \Rockapps\RkLaravel\Models\User::class,
    ];
});

$factory->state(CreditCard::class, 'pgm', function () {

    $customer = factory(Customer::class)->state('pgm')->create();
    $number = '4242424242424242';
    $cvv = '123';
    $exp = '1223';

    $pgm_card = PagarMeCreditCard::create($customer->name, $number, $exp, $cvv, $customer);
    return [
        'pgm_card_id' => $pgm_card->pgm_card_id,
        'owner_id' => factory(Customer::class)->create()->id,
        'owner_type' => Customer::class,
    ];
});
