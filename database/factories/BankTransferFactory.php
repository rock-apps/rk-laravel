<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use Faker\Generator as Faker;
use Rockapps\RkLaravel\Models\User;

$factory->define(\Rockapps\RkLaravel\Models\BankTransfer::class, function (Faker $faker) {
    return [
        'pgm_transfer_id' => null,
        'pgm_recipient_id' => null,
        'pgm_transaction_id' => null,
        'gateway' => \Rockapps\RkLaravel\Models\BankTransfer::GATEWAY_MANUAL,
        'comments_operator' => 'Faker',
        'bank_account_id' => null,
        'transfered_id' => factory(User::class)->create()->id,
        'transfered_type' => User::class,
        'type' => \Rockapps\RkLaravel\Models\BankTransfer::TYPE_MANUAL,
        'status' => \Rockapps\RkLaravel\Models\BankTransfer::STATUS_TRANSFERRED,
        'fee' => 1.5,
        'value' => $faker->numberBetween(5, 300),
    ];
});

$factory->state(\Rockapps\RkLaravel\Models\BankTransfer::class, 'manual', []);

$factory->state(\Rockapps\RkLaravel\Models\BankTransfer::class, 'pgm', function (Faker $faker) {

    /** @var \Rockapps\RkLaravel\Models\BankAccount $bank_account */
    $bank_account = factory(\Rockapps\RkLaravel\Models\BankAccount::class)->state('pgm')->create();

    $transfer = \Rockapps\RkLaravel\Helpers\PagarMe\PagarMeBankTransfer::create($bank_account, 20.5);
    $transfer->id = null;

//    return [
//        'pgm_transfer_id' => null,
//        'pgm_recipient_id' => null,
//        'pgm_transaction_id' => null,
//        'gateway' => \Rockapps\RkLaravel\Models\BankTransfer::GATEWAY_PAGARME,
//        'comments_operator' => 'Faker',
//        'bank_account_id' => $bank_account->id,
//        'transfered_id' => $bank_account->owner_type,
//        'transfered_type' => $bank_account->owner_id,
//        'type' => \Rockapps\RkLaravel\Models\BankTransfer::TYPE_MANUAL,
//        'status' => \Rockapps\RkLaravel\Models\BankTransfer::STATUS_TRANSFERRED,
//        'fee' => 3.5,
//        'value' => 20.5,
//    ];

    return $transfer->getAttributes();


});

