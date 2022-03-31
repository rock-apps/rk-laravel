<?php

namespace Rockapps\RkLaravel\Transformers;


use Rockapps\RkLaravel\Interfaces\PurchaseableInterface;

class PurchaseableTransformer extends TransformerBase
{
    public function transform(PurchaseableInterface $purchaseable)
    {
        return [
            'id' => (int)$purchaseable->id,
        ];
    }
}
