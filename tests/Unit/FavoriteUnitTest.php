<?php

namespace Rockapps\RkLaravel\Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Models\Favorite;
use Rockapps\RkLaravel\Tests\Models\Company;
use Rockapps\RkLaravel\Tests\Models\Customer;
use Rockapps\RkLaravel\Tests\UnitTestCase;

class FavoriteUnitTest extends UnitTestCase
{
    use RefreshDatabase;

    /** @test */
    function chat_create()
    {
        /** @var Customer $customer1 */
        /** @var Customer $customer2 */
        /** @var Company $company1 */
        /** @var Company $company2 */
        $customer1 = \factory(Customer::class)->create();
        $customer2 = \factory(Customer::class)->create();
        $company1 = \factory(Company::class)->create();
        $company2 = \factory(Company::class)->create();

        $this->assertTrue($customer1->favorite($company1, true));
        $this->assertDatabaseHas('favorites', [
            'favoritable_type' => \get_class($company1),
            'favoritable_id' => $company1->id,
            'favoriter_type' => \get_class($customer1),
            'favoriter_id' => $customer1->id,
        ]);

        $favorite = Favorite::query()
            ->where('favoritable_type',\get_class($company1))
            ->where('favoritable_id',$company1->id)
            ->where('favoriter_type', \get_class($customer1))
            ->where('favoriter_id', $customer1->id)
            ->get()->first();

        $this->assertEquals($favorite->favoritable->id, $company1->id);
        $this->assertEquals($favorite->favoriter->id, $customer1->id);


        $this->assertTrue($customer1->favorite($company2, true));
        $this->assertTrue($customer1->favorite($company2, true)); // Validação para ver se não vai contar dobrado
        $this->assertEquals(2, $customer1->favorites()->count());
        $this->assertTrue($customer1->favorite($company2, false));
        $this->assertEquals(1, $customer1->favorites()->count());

        $this->assertTrue($customer2->favorite($company1, true));
        $this->assertEquals(2, $company1->favorites()->count());

        $this->assertTrue($customer1->favorite($company1, false));
        $this->assertEquals(1, $company1->favorites()->count());
        $this->assertDatabaseMissing('favorites', [
            'favoritable_type' => \get_class($company1),
            'favoritable_id' => $company1->id,
            'favoriter_type' => \get_class($customer1),
            'favoriter_id' => $customer1->id,
        ]);

        $this->assertTrue($customer2->favorite($company2, true));
        $this->assertTrue($customer2->hasFavorited($company2));
        $this->assertTrue($company2->isFavoritedBy($customer2));

    }
}
