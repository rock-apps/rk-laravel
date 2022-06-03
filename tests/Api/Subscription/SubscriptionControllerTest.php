<?php

namespace Rockapps\RkLaravel\Tests\Api\Subscription;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RkRoleTableSeeder;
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

    /* @var Model|User */
    public $user;
    /**
     * @var Model|Plan
     */
    public $plan;

    public function setUp(): void
    {
        parent::setUp();
        $this->setupMigration('/../..');

        (new RkRoleTableSeeder())->run();

    }

    public function testSubscribePgmWithCrediCard(): void
    {
        $this->user = factory(User::class)->state('pgm')->create(['email' => 'test@email.com', 'password' => '123456']);
        $this->plan = factory(Plan::class)->state('pgm')->create();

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

    public function testSubscribeWithBalance(): void
    {
        /** @var User $user */
        /** @var Plan $planr */
        $user = User::factory();
        $plan = Plan::factory();
        $this->callStoreByUri($user, 422, 'v1/subscriptions/subscribe-balance', [
            'plan_id' => $plan->id
        ])->assertJsonFragment(['message' => 'Saldo suficiente para assinar este plano']);
    }


    public function testIndexSubscriptions(): void
    {
        /** @var User $user */
        $user = User::factory();
        factory(Subscription::class, 2)->states('free-lifetime-active')->create([
            'subscriber_type' => get_class($user),
            'subscriber_id' => $user->id,
        ]);

        $this->callIndexByUri($user, 200, '/v1/subscriptions', null, 2);

        $this->callIndexByUri($user, 200, 'v1/subscriptions', ['page' => 1, 'per_page' => 2], 2)
            ->assertJsonStructure(['meta' => ['pagination' => ['total', 'count', 'per_page', 'current_page', 'total_pages']]]);
    }


    public function testGetSubscriptionSelectGateway(): void
    {
        /** @var User $user */
        $user = User::factory();
        $this->callIndexByUri($user, 200, 'v1/subscriptions/select/gateways')
            ->assertJsonFragment(["error" => ["errors" =>
                [
                    "message" => ["The message field is required."],
                    "message.data" => ["The message.data field is required."]
                ],
                "message" => "The given data was invalid.", "status_code" => 422
            ]]);
    }

}
