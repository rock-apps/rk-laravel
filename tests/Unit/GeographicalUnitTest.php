<?php

namespace Rockapps\RkLaravel\Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Helpers\GoogleMapsDistanceMatrix;
use Rockapps\RkLaravel\Helpers\GoogleMapsGeoDecode;
use Rockapps\RkLaravel\Tests\Models\Customer;
use Rockapps\RkLaravel\Tests\UnitTestCase;

class GeographicalUnitTest extends UnitTestCase
{
    use RefreshDatabase;

    function geo_radius()
    {
        /** @var Customer $customer */
        $customer = \factory(Customer::class)->create();
        $customer->latitude = -22.999375;
        $customer->longitude = -43.351161;
        $customer->save();

        $downtown_lat = -23.005063;
        $downtown_lng = -43.318374;

        /* Não funciona pois o SQLite não suporta as funções internas */
//        $customer_in_radius = Customer::geofence($downtown_lat, $downtown_lng, 3, 5)->get();
//        $this->assertEquals(1, $customer_in_radius->count());
    }

    /** @test */
    function geo_google_maps_distancematrix()
    {
        /** @var Customer $customer */
        $customer = \factory(Customer::class)->create();
        $customer->latitude = -22.999375;
        $customer->longitude = -43.351161;
        $customer->save();

        $downtown_lat = -23.005063;
        $downtown_lng = -43.318374;

        /**
         * Precisa ativar a API Google. Pode demorar uns minutos até ativar,
         */
        $geo = new GoogleMapsDistanceMatrix();
        $geo->addOriginByLatLong($customer->latitude, $customer->longitude);
        $geo->addDestinationByLatLong($downtown_lat, $downtown_lng);
        $geo->calculate();

        $this->assertEquals(5578, $geo->getDistance()[0]);
        $this->assertGreaterThanOrEqual(9, $geo->getDurationInMinutes());
        $this->assertLessThanOrEqual(13, $geo->getDurationInMinutes());
//        $this->assertEquals([["hours" => 0, "minutes" => 11]], $geo->getDuration());

    }

    /** @test */
    function geo_google_maps_decode()
    {
        /** @var Customer $customer */
        $customer = \factory(Customer::class)->create();
        $customer->latitude = -22.999375;
        $customer->longitude = -43.351161;
        $customer->save();

        /**
         * Precisa ativar a API Google. Pode demorar uns minutos até ativar,
         */
        $geo = new GoogleMapsGeoDecode();
        $geo->geoDecode('Av das américas', 4999, 'Rio de Janeiro', 'RJ', 'Brasil');
        $this->assertEquals(-23.0004635,$geo->getLat());
        $this->assertEquals(-43.3625835,$geo->getLong());

        $geo->geoDecode('Barrashopping',null,null,null,null);
        $this->assertEquals(-22.9976583,$geo->getLat());
        $this->assertEquals(-43.3581268,$geo->getLong());
    }

}
