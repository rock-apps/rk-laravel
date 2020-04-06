<?php

namespace App\Transformers;

use App\Models\Location;
use League\Fractal\TransformerAbstract;

class LocationTransformer extends TransformerAbstract
{
    /**
     * A Fractal transformer.
     *
     * @param Location $location
     * @return array
     */
    public function transform(Location $location)
    {
        $return = [
            'id' => (int)$location->id,
            'address' => (string)$location->address,
            'complement' => (string)$location->complement,
            'reference' => (string)$location->reference,
        ];

        return $return;
    }
}
