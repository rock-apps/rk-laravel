<?php

namespace Rockapps\RkLaravel\Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Helpers\PagarMe\PagarMeBankAccount;
use Rockapps\RkLaravel\Helpers\PagarMe\PagarMeReceiver;
use Rockapps\RkLaravel\Models\BankAccount;
use Rockapps\RkLaravel\Tests\Models\Company;
use Rockapps\RkLaravel\Tests\UnitTestCase;

class BankAccountUnitTest extends UnitTestCase
{
    use RefreshDatabase;

    /** @test */
    function bank_account_create()
    {
        $company = factory(Company::class)->create();
        $bank = factory(BankAccount::class)->create([
            'owner_id' => $company->id,
            'owner_type' => Company::class,
        ]);
        $this->assertDatabaseHas('bank_accounts', $bank->toArray());
        $this->assertEquals($company->bankAccounts()->first()->id, $bank->id);
        $this->assertEquals($bank->owner->id, $company->id);
    }

    /** @test */
    function bank_account_create_in_pagar_me()
    {
        $company = factory(Company::class)->create();

        $bank = PagarMeBankAccount::create($company, 1, 123, null, 12345, 1, 10684584700, 'John Doe', BankAccount::TYPES[1]);
        $this->assertNotEmpty($bank->pgm_bank_id);
        $this->assertEquals($company->bankAccounts()->first()->id, $bank->id);

        $bank = PagarMeReceiver::create($bank, 'monthly', true, 5);
        $this->assertNotEmpty($bank->pgm_recipient_id);

        /** @var BankAccount $bank2 */
        $bank2 = factory(BankAccount::class)->state('pgm')->create();
        $this->assertNotEmpty($bank2->pgm_bank_id);

    }
}
