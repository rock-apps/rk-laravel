<?php

namespace Rockapps\RkLaravel\Tests\Api\Subscription;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\HelpersTests\ApiCrudTestTrait;
use Rockapps\RkLaravel\HelpersTests\MigrationTestTrait;
use Rockapps\RkLaravel\Models\Address;
use Rockapps\RkLaravel\Models\CreditCard;
use Rockapps\RkLaravel\Models\Plan;
use Rockapps\RkLaravel\Models\Subscription;
use Rockapps\RkLaravel\Models\User;
use Rockapps\RkLaravel\Tests\RequestTestCase;

class SubscriptionControllerTest extends RequestTestCase
{
    use RefreshDatabase;
    use ApiCrudTestTrait;
    use MigrationTestTrait;

    /* @var \Illuminate\Database\Eloquent\Model|User */
    public $user;
    /**
     * @var \Illuminate\Database\Eloquent\Model|Plan
     */
    public $plan;

    public function setUp(): void
    {
        parent::setUp();
        $this->setupMigration('/../..');

        (new \RkRoleTableSeeder())->run();

        $this->user = factory(User::class)->state('pgm')->create(['email' => 'test@email.com', 'password' => '123456']);
        $this->plan = factory(Plan::class)->state('pgm')->create();


    }

    public function testSubscribePgmWithCrediCard()
    {
        /** @var CreditCard $card */
        $card = factory(CreditCard::class)->state('pgm')->create([
            'owner_type' => get_class($this->user),
            'owner_id' => $this->user->id,
        ]);

        $this->callStoreByUri($card->owner, 422, 'v1/subscriptions/subscribe', [
            'plan_id' => $this->plan->id,
            'credit_card_id' => $card->id,
        ])->assertJsonFragment(['message' => 'É necessário que o cliente tenha ao menos um endereço cadastrado']);

        factory(Address::class)->create([
            'related_id' => $this->user->id,
            'related_type' => get_class($this->user),
        ]);

        $json = $this->callStoreByUri($card->owner, 201, 'v1/subscriptions/subscribe', [
            'plan_id' => $this->plan->id,
            'credit_card_id' => $card->id,
        ])->decodeResponseJson();

        $subscription = Subscription::findOrFail($json['data']['id']);
        $this->assertEquals(Subscription::STATUS_PAID, $subscription->status);
    }

    public function testSubscribeWithBalance()
    {
        $this->callStoreByUri($this->user, 422, 'v1/subscriptions/subscribe-balance', [
            'plan_id' => $this->plan->id
        ])->assertJsonFragment(['message' => 'Saldo suficiente para assinar este plano']);
    }

    public function testSubscribeWithAppleIAP()
    {
        Plan::create([
            'gateway' => Plan::GATEWAY_IAP,
            'name' => 'Plano Platinum',
            'code' => 'PLAT',
            'value' => 22.99,
            'days' => 30,
            'trial_days' => 0,
            'apple_product_id' => 'br.com.rk.laravel',
            'payment_method' => 'boleto,credit_card',
            'color' => '#000000',
            'charges' => null,
            'installments' => 1,
            'active' => true,
            'invoice_reminder' => 4,
        ]);

        $iap_receipt_id_subscription = 'AAAAA';

        $this->callStoreByUri($this->user, 422, 'v1/subscriptions/subscribe-iap-ios', [
            'iap_receipt_id' => $iap_receipt_id_subscription
        ])->assertJsonFragment(['message' => 'APPLE_IAP_SECRET não definido']);

//        $json = $this->callStoreByUri($this->user, 201, 'v1/subscriptions/subscribe-iap-ios', [
//            'iap_receipt_id' => $iap_receipt_id_subscription
//            'plan_id' => $plan->id // não precisa passar pois a compra já está vinculada ao 'apple_product_id'
//        ])->decodeResponseJson();

//        $subscription = Subscription::findOrFail($json['data']['id']);
//        $this->assertEquals(Subscription::STATUS_PAID, $subscription->status);
    }

}
