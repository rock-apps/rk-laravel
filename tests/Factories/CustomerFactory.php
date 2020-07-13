<?php

/** @var Factory $factory */

use Faker\Generator as Faker;
use Illuminate\Database\Eloquent\Factory;
use Rockapps\RkLaravel\Models\User;
use Rockapps\RkLaravel\Tests\Models\Customer;

$factory->define(Customer::class, function (Faker $faker) {
    return app(Illuminate\Database\Eloquent\Factory::class)
        ->raw(User::class, [
            'birth_date' => null,// Se ativar, o customer será integrado no Pagarme (verificar o boot no model)
            'document' => null
        ]);
});

$factory->state(Customer::class, 'pgm', [
    'birth_date' => '1980-01-01',// Se ativar, o customer será integrado no Pagarme (verificar o boot no model)
    'document' => '57566542087'
]);


$factory->state(Customer::class, 'bank', [
    'can_pay_with_bank' => true,
]);
$factory->state(Customer::class, 'cash', [
    'can_pay_with_cash' => true,
]);
$factory->state(Customer::class, 'boleto', [
    'can_pay_with_boleto' => true,
]);
$factory->state(Customer::class, 'balance', [
    'can_pay_with_balance' => true,
]);
$factory->state(Customer::class, 'cc', [
    'can_pay_with_cc' => true,
]);
