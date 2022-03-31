<?php

namespace Rockapps\RkLaravel\Transformers;

use Rockapps\RkLaravel\Models\Order;


class OrderSingleTransformer extends TransformerBase
{
    /**
     * A Fractal transformer.
     *
     * @param Order $transaction
     * @return array
     */
    public function transform(Order $transaction)
    {
        $return = [
            'id' => (int)$transaction->id,
            'status' => (string)$transaction->status,
        ];

        return $return;
    }
}
