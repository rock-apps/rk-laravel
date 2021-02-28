<?php

namespace Rockapps\RkLaravel\Tests\Api\BankAccount;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Helpers\Gerador;
use Rockapps\RkLaravel\HelpersTests\ApiCrudTestTrait;
use Rockapps\RkLaravel\HelpersTests\MigrationTestTrait;
use Rockapps\RkLaravel\Models\BankAccount;
use Rockapps\RkLaravel\Models\User;
use Rockapps\RkLaravel\Tests\RequestTestCase;

class BankAccountControllerTest extends RequestTestCase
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

        $this->user = factory(User::class)->create(['email' => 'test@email.com', 'password' => '123456']);

    }

    public function testGetBankAccounts()
    {
        /** @var BankAccount $bank */
        $bank = factory(BankAccount::class)->create([
            'owner_type' => get_class($this->user),
            'owner_id' => $this->user->id,
        ]);

        $this->callStoreByUri($bank->owner, 201, 'v1/bank-accounts', [
            'bank_code' => 1,
            'agencia' => 1234,
            'agencia_dv' => 1,
            'conta' => 1234,
            'conta_dv' => 1,
            'document_number' => Gerador::CPF(),
            'legal_name' => $this->faker->name,
            'type' => $this->faker->randomElement(\Rockapps\RkLaravel\Models\BankAccount::TYPES),
        ]);

        $response = $this->callIndexByUri($bank->owner, 200, 'v1/bank-accounts', [
            'page' => 1,
            'per_page' => 2
        ])
            ->assertJsonStructure(['meta' => ['pagination' => ['total', 'count', 'per_page', 'current_page', 'total_pages']]]);

        $json = $response->decodeResponseJson();

        $this->assertCount(2, $json['data']);
    }

    public function testCreateBankAccount()
    {
        $this->callStoreByUri($this->user, 201, 'v1/bank-accounts', [
            'bank_code' => 1,
            'agencia' => 1234,
            'agencia_dv' => 1,
            'conta' => 1234,
            'conta_dv' => 1,
            'document_number' => Gerador::CPF(),
            'legal_name' => $this->faker->name,
            'type' => $this->faker->randomElement(\Rockapps\RkLaravel\Models\BankAccount::TYPES),
        ])
            ->assertJsonFragment([
                'bank_code' => '1',
                'agencia' => '1234',
            ]);

        $this->assertDatabaseHas('bank_accounts', [
            'bank_code' => 1,
            'agencia' => 1234,
        ]);
    }

}
