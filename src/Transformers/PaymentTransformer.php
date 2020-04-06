<?php

namespace App\Transformers;

use App\Models\Payment;
use Auth;
use Illuminate\Notifications\DatabaseNotification;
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
            'payable_id' => (int)$payment->payable_id,
            'relatable_id' => (int)$payment->payable_id,
            'gateway' => (string)$payment->gateway,
            'value' => (float)$payment->value,
            'paid_at' => (string)$payment->paid_at,
            'created_at' => (string)$payment->created_at,
            'updated_at' => (string)$payment->updated_at,
            'deleted_at' => isset($payment->deleted_at) ? (string)$payment->deleted_at : null,
        ];

        $user = Auth::getUser();

        if (!$user || $user->hasRole('admin')) {
            $return['gateway_token'] = (string)$payment->gateway_token;
            $return['payment_token'] = (string)$payment->payment_token;
            $return['extra_info'] = $payment->extra_info;
            $return['payable'] = $payment->payable ? $payment->payable->transform(UserSingleTransformer::class) : null;
            $return['relateable'] = $payment->relateable ? $payment->relateable->transform(OrderTransformer::class) : null;
            $return['notifications'] = [];
//
//            foreach ($payment->notifications as $notification) {
//                /** @var DatabaseNotification $notification */
//                $data = $notification->data;
//                $data['type'] = $notification->type;
//                $data['id'] = $notification->id;
//                $array = [
//                    'id' => (string)$notification->id,
//                    'type' => (string)$notification->type,
//                    'data' => $data,
//                    'created_at' => (string)$notification->created_at,
//                ];
//                $return['notifications'][] = $array;
//            }
        }

        return $return;
    }
}
