<?php

namespace Rockapps\RkLaravel\Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Helpers\PagarMe\PagarMeCreditCard;
use Rockapps\RkLaravel\Helpers\PagarMe\PagarMeCustomer;
use Rockapps\RkLaravel\Models\CreditCard;
use Rockapps\RkLaravel\Models\User;
use Rockapps\RkLaravel\Models\UserDevice;
use Rockapps\RkLaravel\Tests\Models\Customer;
use Rockapps\RkLaravel\Tests\TestCase;

class CreditCardTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    function credit_card_create()
    {
        $customer = factory(Customer::class)->create();
        $card = factory(CreditCard::class)->create([
            'owner_id' => $customer->id,
            'owner_type' => Customer::class,
        ]);
        $this->assertGreaterThan(0, $card->id);
        $this->assertEquals($customer->creditCards()->first()->id, $card->id);
    }

    /** @test */
    function credit_card_create_in_pagar_me()
    {
        $customer = factory(Customer::class)->create();
        PagarMeCustomer::save($customer);
        $this->assertNotNull($customer->pgm_customer_id);

        $number = '4242424242424242';
        $cvv = '123';
        $exp = '1223';

        $card1 = PagarMeCreditCard::create($customer->name, $number, $exp, $cvv, $customer);
        $this->assertNotNull($card1->pgm_card_id);
        PagarMeCreditCard::create($customer->name, $number, $exp, $cvv, $customer);
        PagarMeCreditCard::create($customer->name, $number, $exp, $cvv, $customer);
        $card2 = PagarMeCreditCard::create($customer->name, $number, $exp, $cvv, $customer);
        $this->assertEquals(4, $customer->creditCards->count());
        $this->expectExceptionMessage('Não é permitido ter mais do que 4 cartões cadastrados.');
        PagarMeCreditCard::create($customer->name, $number, $exp, $cvv, $customer);

        $card2->setDefault();
        $this->assertTrue($card2->default);
        $this->assertEquals(1, $customer->creditCards()->where('default', 1)->count());

    }
}
