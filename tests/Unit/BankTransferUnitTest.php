<?php

namespace Rockapps\RkLaravel\Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Models\BankTransfer;
use Rockapps\RkLaravel\Tests\Models\Company;
use Rockapps\RkLaravel\Tests\UnitTestCase;

class BankTransferUnitTest extends UnitTestCase
{
    use RefreshDatabase;

    /** @test */
    function bank_transfer_create()
    {
        /** @var Company $company */
        /** @var BankTransfer $transfer */
        $company = factory(Company::class)->create();
        $transfer = factory(BankTransfer::class)->state('manual')->create([
            'transfered_id' => $company->id,
            'transfered_type' => Company::class,
        ]);
        $this->assertDatabaseHas('bank_transfers', $transfer->toArray());
        $this->assertEquals($company->bankTransfers()->first()->id, $transfer->id);
        $this->assertEquals($transfer->transfered->id, $company->id);
        $this->assertEquals(BankTransfer::STATUS_TRANSFERRED, $transfer->status);
    }

    /**
     * @test
     */
//    function bank_transfer_create_in_pagar_me()
//    {
//        /** @var BankTransfer $transfer */
//        $transfer = factory(BankTransfer::class)->state('pgm')->create();
//        $this->assertNotEmpty($transfer->pgm_transfer_id);
//        $this->assertEquals($transfer->transfered_type$company->bankAccounts()->first()->id, $bank->id);
//    }
}
