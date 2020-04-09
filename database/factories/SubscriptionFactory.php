<?php

/** @var Factory $factory */

use Faker\Generator as Faker;
use Illuminate\Database\Eloquent\Factory;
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
        'status' => Subscription::STATUS_ACTIVE_MANUAL,
        'mode' => Subscription::MODE_LIFETIME,
        'gateway' => Subscription::GATEWAY_MANUAL,
        'comments_operator' => $faker->sentence,
        'payer_type' => Customer::class,
        'payer_id' => $customer->id,
        'subscriber_type' => Company::class,
        'subscriber_id' => $company->id,
    ];
});


$factory->state(Subscription::class, 'pgm', function (Faker $faker) {
    return [
        'status' => Subscription::STATUS_,
        'mode' => Subscription::MODE_RECURRENT,
        'gateway' => Subscription::GATEWAY_PAGARME,
        'comments_operator' => $faker->sentence,
    ];
});


