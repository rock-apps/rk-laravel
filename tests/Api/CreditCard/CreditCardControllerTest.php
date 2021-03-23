<?php

namespace Rockapps\RkLaravel\Tests\Api\CreditCard;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\HelpersTests\ApiCrudTestTrait;
use Rockapps\RkLaravel\HelpersTests\MigrationTestTrait;
use Rockapps\RkLaravel\Models\CreditCard;
use Rockapps\RkLaravel\Models\User;
use Rockapps\RkLaravel\Tests\RequestTestCase;

class CreditCardControllerTest extends RequestTestCase
{
    use RefreshDatabase;
    use ApiCrudTestTrait;
    use MigrationTestTrait;

    /* @var \Illuminate\Database\Eloquent\Model|User */
    public $user;

    public function setUp(): void
    {
        parent::setUp();
        $this->setupMigration('/../..');

        (new \RkRoleTableSeeder())->run();

        $this->user = factory(User::class)->state('pgm')->create(['email' => 'test@email.com', 'password' => '123456']);
    }

    public function testGetAndCreateCreditCards()
    {
        /** @var CreditCard $card */
        $card = factory(CreditCard::class)->create([
            'owner_type' => get_class($this->user),
            'owner_id' => $this->user->id,
        ]);

        $this->callStoreByUri($card->owner, 201, 'v1/credit-cards', [
            'holder_name' => 'José Yoda',
            'expiration_date' => '1235',
            'number' => 4242424242424242,
            'cvv' => 123,
            'default' => true,
        ]);

        $response = $this->callIndexByUri($card->owner, 200, 'v1/credit-cards', [
            'page' => 1,
            'per_page' => 2
        ])
            ->assertJsonStructure(['meta' => ['pagination' => ['total', 'count', 'per_page', 'current_page', 'total_pages']]]);

        $json = $response->decodeResponseJson();

        $this->assertCount(2, $json['data']);
    }


}
