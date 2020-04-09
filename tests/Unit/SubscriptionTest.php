<?php

namespace Rockapps\RkLaravel\Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Models\Payment;
use Rockapps\RkLaravel\Models\Plan;
use Rockapps\RkLaravel\Models\Subscription;
use Rockapps\RkLaravel\Tests\Models\Customer;
use Rockapps\RkLaravel\Tests\Models\Order;
use Rockapps\RkLaravel\Tests\TestCase;

class SubscriptionTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    function subscription_create_manual_expiration()
    {
        /** @var Subscription $subscription */
        $subscription = factory(Subscription::class)->create();
        $this->assertDatabaseHas('subscriptions', $subscription->getAttributes());
        $this->assertDatabaseHas('plans', $subscription->plan->getAttributes());
        $this->assertDatabaseHas('companies', $subscription->subscriber->getAttributes());
        $this->assertDatabaseHas('users', $subscription->payer->getAttributes());
        $this->assertGreaterThan(Subscription::STATUS_INACTIVE, $subscription->status);
    }

    /** @test */
    function subscription_create_with_payment()
    {

    }
    /** @test */
    function purchaseable_create_with_payment()
    {
        $customer = factory(Customer::class)->state('cash')->create();
//        $order = factory(Order::class)->create();

        /** @var Order $order */
        $order = factory(Order::class)->create();
        $payment = new Payment([
            'value' => 150.50,
            'gateway' => Payment::GATEWAY_CASH,
            'payer_id' => $customer->id,
            'payer_type' => Customer::class,
            'purchaseable_type' => Order::class,
            'purchaseable_id' => $order->id,
        ]);
        $payment->charge('TEST_CASH');
        $this->assertDatabaseHas('payments', $payment->getAttributes());
        $this->assertFalse($payment->isPaid());
        $this->assertDatabaseHas('orders', $order->getAttributes());
        $this->assertFalse($order->isConfirmed());
        $this->assertEquals($order->status, Order::STATUS_PENDING);

        $payment->apply(Payment::STATUS_PAID);
        $this->assertTrue($payment->isPaid());
        $order = $order->refresh();
        $this->assertTrue($order->isConfirmed());
        $this->assertEquals($order->status, Order::STATUS_CONFIRMED);


        $payment->apply(Payment::STATUS_CANCELED);
        $this->assertFalse($payment->isPaid());
        $order = $order->refresh();
        $this->assertFalse($order->isConfirmed());
        $this->assertEquals($order->status, Order::STATUS_BLOCKED);

    }

}
