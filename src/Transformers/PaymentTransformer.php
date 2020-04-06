<?php

namespace Rockapps\RkLaravel\Transformers;

use Rockapps\RkLaravel\Models\Payment;
use Auth;
use League\Fractal\TransformerAbstract;

class PaymentTransformer extends TransformerAbstract
{
    /**
     * A Fractal transformer.
     *
     * @param Payment $payment
     * @return array
     */
    public function transform(Payment $payment)
    {
        $return = [
            'id' => (int)$payment->id,
            'status' => (string)$payment->status,
            'credit_card_id' => (string)$payment->credit_card_id,
            'created_mode' => (string)$payment->created_mode,
            'payer_id' => (int)$payment->payer_id,
            'purchaseable_id' => (int)$payment->payer_id,
            'gateway' => (string)$payment->gateway,
            'value' => (float)$payment->value,
            'paid_at' => (string)$payment->paid_at,
            'created_at' => (string)$payment->created_at,
            'updated_at' => (string)$payment->updated_at,
            'deleted_at' => isset($payment->deleted_at) ? (string)$payment->deleted_at : null,
        ];

        return $return;
    }
}
