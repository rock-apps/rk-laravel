<?php

namespace Rockapps\RkLaravel\Transformers;

use League\Fractal\TransformerAbstract;
use Rockapps\RkLaravel\Models\Address;

class AddressTransformer extends TransformerAbstract
{
    /**
     * A Fractal transformer.
     *
     * @param Address $address
     * @return array
     */
    public function transform(Address $address)
    {
        return [
            'id' => (int)$address->id,
            'default' => (bool)$address->default,
            'name' => (string)$address->name,
            'street' => (string)$address->street,
            'number' => (string)$address->number,
            'complement' => (string)$address->complement,
            'district' => (string)$address->district,
            'zipcode' => (bool)$address->zipcode,
            'city' => (bool)$address->city,
            'state' => (bool)$address->state,
            'country' => (bool)$address->country,
            'related_type' => (bool)$address->related_type,
            'related_id' => (int)$address->related_id,
            'created_at' => (string)$address->created_at,
            'updated_at' => (string)$address->updated_at,
            'deleted_at' => isset($address->deleted_at) ? (string)$address->deleted_at : null,
        ];
    }
}
