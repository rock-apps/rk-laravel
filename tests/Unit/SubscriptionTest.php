<?php

namespace Rockapps\RkLaravel\Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Helpers\PagarMe\PagarMe;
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
        $subscription = factory(Subscription::class)->states('free-lifetime-active')->create();
        $this->assertDatabaseHas('subscriptions', $subscription->getAttributes());
        $this->assertDatabaseHas('plans', $subscription->plan->getAttributes());
        $this->assertDatabaseHas('companies', $subscription->subscriber->getAttributes());
        $this->assertDatabaseHas('users', $subscription->payer->getAttributes());
        $this->assertEquals(Subscription::STATUS_NOT_STARTED, $subscription->status);
        $this->assertFalse($subscription->isActive());

        $subscription->apply(Subscription::STATUS_ACTIVE_MANUAL);
        $this->assertEquals(Subscription::STATUS_ACTIVE_MANUAL, $subscription->status);
        $this->assertTrue($subscription->isActive());

        $subscription->apply(Subscription::STATUS_CANCELED);
        $this->assertFalse($subscription->isActive());

    }

    /** @test */
    function subscription_create_with_pgm_cc()
    {
        /** @var Subscription $subscription */
        $subscription = factory(Subscription::class)->states('pgm-credit-card')->create();
        $this->assertDatabaseHas('subscriptions', $subscription->getAttributes());
        $this->assertDatabaseHas('plans', $subscription->plan->getAttributes());
        $this->assertDatabaseHas('companies', $subscription->subscriber->getAttributes());
        $this->assertDatabaseHas('users', $subscription->payer->getAttributes());
        $this->assertEquals(Subscription::STATUS_PAID, $subscription->status);
        $this->assertTrue($subscription->isActive());

        $pgm_subscription = PagarMe::initApi()->subscriptions()->get(['id'=>$subscription->pgm_subscription_id]);
        $this->assertEquals('paid', $pgm_subscription->status);


        $subscription->apply(Subscription::STATUS_CANCELED);

        $this->assertFalse($subscription->isActive());

        $pgm_subscription = PagarMe::initApi()->subscriptions()->get(['id'=>$subscription->pgm_subscription_id]);
        $this->assertEquals('canceled', $pgm_subscription->status);

    }


}
