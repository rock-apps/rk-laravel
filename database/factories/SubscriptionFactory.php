<?php

/** @var Factory $factory */

use Faker\Generator as Faker;
use Illuminate\Database\Eloquent\Factory;
use Rockapps\RkLaravel\Helpers\PagarMe\PagarMe;
use Rockapps\RkLaravel\Helpers\PagarMe\PagarMeCustomer;
use Rockapps\RkLaravel\Models\CreditCard;
use Rockapps\RkLaravel\Models\Plan;
use Rockapps\RkLaravel\Models\Subscription;
use Rockapps\RkLaravel\Tests\Models\Company;
use Rockapps\RkLaravel\Tests\Models\Customer;

$factory->define(Subscription::class, function (Faker $faker) {
    $customer = factory(Customer::class)->create();
    $company = factory(Company::class)->create();
    $plan = factory(Plan::class)->create();
    return [
        'plan_id' => $plan->id,
        'status' => Subscription::STATUS_NOT_STARTED,
//        'mode' => Subscription::MODE_LIFETIME,
//        'gateway' => Subscription::GATEWAY_MANUAL,
//        'payment_method' => Subscription::PAYMENT_METHOD_FREE,
        'comments_operator' => $faker->sentence,
        'payer_type' => Customer::class,
        'payer_id' => $customer->id,
        'subscriber_type' => Company::class,
        'subscriber_id' => $company->id,
    ];
});

$factory->state(Subscription::class, 'free-lifetime-active', function (Faker $faker) {
    return [
        'mode' => Subscription::MODE_LIFETIME,
        'gateway' => Subscription::GATEWAY_MANUAL,
        'payment_method' => Subscription::PAYMENT_METHOD_FREE,
    ];
});


$factory->state(Subscription::class, 'pgm-credit-card', function (Faker $faker) {

    $customer = factory(Customer::class)->states('pgm', 'cc', 'boleto')->create();

    $card = factory(CreditCard::class)->create([
        'owner_id' => $customer->id,
        'owner_type' => Customer::class,
    ]);

    $plan = factory(Plan::class)->state('pgm')->create();
    return [
        'plan_id' => $plan->id,
        'status' => Subscription::STATUS_NOT_STARTED,
        'mode' => Subscription::MODE_RECURRENT,
        'payment_method' => Subscription::PAYMENT_METHOD_CREDIT_CARD,
        'gateway' => Subscription::GATEWAY_PAGARME,
        'comments_operator' => $faker->sentence,
        'payer_type' => Customer::class,
        'payer_id' => $customer->id,
        'credit_card_id' => $card->id,
    ];
});

$factory->state(Subscription::class, 'pgm-trial', function (Faker $faker) {

    $customer = factory(Customer::class)->states('pgm', 'cc', 'boleto')->create();

    $card = factory(CreditCard::class)->create([
        'owner_id' => $customer->id,
        'owner_type' => Customer::class,
    ]);

    $plan = factory(Plan::class)->states('pgm','trial')->create();
    return [
        'plan_id' => $plan->id,
        'status' => Subscription::STATUS_NOT_STARTED,
        'mode' => Subscription::MODE_RECURRENT,
        'payment_method' => Subscription::PAYMENT_METHOD_CREDIT_CARD,
        'gateway' => Subscription::GATEWAY_PAGARME,
        'comments_operator' => $faker->sentence,
        'payer_type' => Customer::class,
        'payer_id' => $customer->id,
        'credit_card_id' => $card->id,
    ];
});

$factory->state(Subscription::class, 'pgm-boleto', function (Faker $faker) {

    $customer = factory(Customer::class)->states('pgm', 'cc', 'boleto')->create();

    $plan = factory(Plan::class)->state('pgm')->create();
    return [
        'plan_id' => $plan->id,
        'status' => Subscription::STATUS_NOT_STARTED,
        'mode' => Subscription::MODE_RECURRENT,
        'payment_method' => Subscription::PAYMENT_METHOD_BOLETO,
        'gateway' => Subscription::GATEWAY_PAGARME,
        'comments_operator' => $faker->sentence,
        'payer_type' => Customer::class,
        'payer_id' => $customer->id,
    ];
});


