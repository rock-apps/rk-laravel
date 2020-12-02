<?php

/** @var Factory $factory */

use Faker\Generator as Faker;
use Illuminate\Database\Eloquent\Factory;
use Rockapps\RkLaravel\Helpers\PagarMe\PagarMeCustomer;
use Rockapps\RkLaravel\Models\User;

$factory->define(User::class, function (Faker $faker) {
    $faker->addProvider(new \Faker\Provider\pt_BR\Person($faker));
    return [
        'name' => $faker->name,
        'email' => $faker->email,
        'password' => '12345678',
        'document' => $faker->cpf,
        'birth_date' => '1990-01-01',
        'mobile' => $faker->numerify('###########'),
        'telephone' => $faker->numerify('###########'),
        'gender' => $faker->randomElement([User::GENDER_MALE,User::GENDER_MALE]),
    ];
});

$factory->state(User::class, 'pgm', [
    'birth_date' => '1980-01-01',// Se ativar, o user será integrado no Pagarme (verificar o boot no model)
    'document' => '57566542087'
]);
$factory->afterCreatingState(User::class, 'pgm', function(User $user) {

    if (!$user->pgm_customer_id && $user->document && $user->birth_date) {
        PagarMeCustomer::save($user);
    }
});


$factory->state(User::class, 'bank', [
    'can_pay_with_bank' => true,
]);
$factory->state(User::class, 'cash', [
    'can_pay_with_cash' => true,
]);
$factory->state(User::class, 'boleto', [
    'can_pay_with_boleto' => true,
]);
$factory->state(User::class, 'balance', [
    'can_pay_with_balance' => true,
]);
$factory->state(User::class, 'cc', [
    'can_pay_with_cc' => true,
]);
