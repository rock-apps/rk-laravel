<?php

namespace Rockapps\RkLaravel\Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Tests\Models\Customer;
use Rockapps\RkLaravel\Tests\Models\Post;
use Rockapps\RkLaravel\Tests\TestCase;

class GeographicalTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    function comment_create()
    {
        /** @var Customer $customer */
        $customer = \factory(Customer::class)->create();
        $customer->latitude = -22.999375;
        $customer->longitude = -43.351161;
        $customer->save();

        $downtown_lat = -23.005063;
        $downtown_lng = -43.318374;
//        ~4km


        $customer_in_radius = Customer::geofence($downtown_lat, $downtown_lng, 3, 5)->get();
        $this->assertEquals(1,$customer_in_radius->count());


    }
}
