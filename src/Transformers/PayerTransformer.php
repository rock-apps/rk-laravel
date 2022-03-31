<?php

namespace Rockapps\RkLaravel\Transformers;


use Rockapps\RkLaravel\Interfaces\PayerInterface;

class PayerTransformer extends TransformerBase
{
    public function transform(PayerInterface $payer)
    {
        return [
            'id' => (int)$payer->id,
        ];
    }
}
