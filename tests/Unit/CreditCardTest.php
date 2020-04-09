<?php

namespace Rockapps\RkLaravel\Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Helpers\PagarMe\PagarMeCreditCard;
use Rockapps\RkLaravel\Helpers\PagarMe\PagarMeCustomer;
use Rockapps\RkLaravel\Tests\Models\Customer;
use Rockapps\RkLaravel\Tests\TestCase;

class CreditCardTest extends TestCase
{
    use RefreshDatabase;


    /** @test */
    function credit_card_create_in_pagar_me()
    {
        $customer = factory(Customer::class)->state('pgm')->create();

        $number = '4242424242424242';
        $cvv = '123';
        $exp = '1223';

        $card1 = PagarMeCreditCard::create($customer->name, $number, $exp, $cvv, $customer);
        $this->assertNotNull($card1->pgm_card_id);
        $this->assertDatabaseHas('credit_cards',$card1->getAttributes());
        PagarMeCreditCard::create($customer->name, $number, $exp, $cvv, $customer);
        PagarMeCreditCard::create($customer->name, $number, $exp, $cvv, $customer);
        $card2 = PagarMeCreditCard::create($customer->name, $number, $exp, $cvv, $customer);
        try {
            PagarMeCreditCard::create($customer->name, $number, $exp, $cvv, $customer);
        } catch (ResourceException $e) {
            $this->assertEquals('Não é permitido ter mais do que 4 cartões cadastrados.', $e->getMessage());
        }
        $this->assertEquals(4, $customer->creditCards->count());

        $card2->setDefault();

        $this->assertTrue($card2->default);
        $this->assertEquals(1, $customer->creditCards()->where('default', 1)->count());

    }
}
