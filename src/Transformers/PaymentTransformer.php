<?php

namespace Rockapps\RkLaravel\Transformers;

use League\Fractal\TransformerAbstract;
use Rockapps\RkLaravel\Models\Payment;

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
            'pgm_transaction_id' => (string)$payment->pgm_transaction_id,
            'payer_id' => (int)$payment->payer_id,
            'payer_type' => (string)$payment->payer_type,
            'purchaseable_id' => (int)$payment->purchaseable_id,
            'purchaseable_type' => (string)$payment->purchaseable_type,
            'gateway' => (string)$payment->gateway,
            'value' => (float)$payment->value,
            'payer' => null,
            'paid_at' => (string)$payment->paid_at,
            'created_at' => (string)$payment->created_at,
            'updated_at' => (string)$payment->updated_at,
            'deleted_at' => isset($payment->deleted_at) ? (string)$payment->deleted_at : null,
        ];

        if($payment->payer) {
            $return['payer'] = [
                'name' => $payment->payer->name,
                'id' => $payment->payer->id,
            ];
        }

        return $return;
    }
}
