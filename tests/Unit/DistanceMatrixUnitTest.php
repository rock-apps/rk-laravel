<?php

namespace Rockapps\RkLaravel\Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Models\DistanceMatrix;
use Rockapps\RkLaravel\Tests\UnitTestCase;

class DistanceMatrixUnitTest extends UnitTestCase
{
    use RefreshDatabase;


    function test_distance_matrix():void
    {
        $dm = DistanceMatrix::findByLatLongOrCreate(
            -22.999290, -43.360212,
            -23.004909, -43.319255,
            DistanceMatrix::CREATE_MODE_HAVERSINE
        );
        $this->assertGreaterThan(6781, $dm->distance);

        $dm = DistanceMatrix::findByLatLongOrCreate(
            -22.999290, -43.360212,
            -23.004909, -43.319255,
            DistanceMatrix::CREATE_MODE_VINCENTY
        );
        $this->assertCount(2, DistanceMatrix::all());

        $this->assertGreaterThan(6781, $dm->distance);

    }

}
