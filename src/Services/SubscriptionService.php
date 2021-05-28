<?php

namespace Rockapps\RkLaravel\Services;

use Rockapps\RkLaravel\Models\OrderVirtualUnit;
use Rockapps\RkLaravel\Models\Payment;
use Rockapps\RkLaravel\Models\Subscription;

class SubscriptionService
{
    public static function onRenew(Subscription $subscription)
    {
        /** @var Subscription $subscription_model */
        $subscription_model = config('rk-laravel.subscription.model', Subscription::class);
        $subscription = $subscription_model::findOrFail($subscription->id);
        $subscription->renewed_at = now();
        $subscription->save();

        $order_virtual = new OrderVirtualUnit();
        $order_virtual->payment_gateway = $subscription->convertGateway();
        $order_virtual->mode = OrderVirtualUnit::MODE_SUBSCRIPTION_RENEW;
        $order_virtual->subscription_id = $subscription->id;
        $order_virtual->product_id = $subscription->product_id;
        $order_virtual->company_id = 0;
        $order_virtual->user_id = $subscription->subscriber_id;
        $order_virtual->quantity = 1;
        $order_virtual->status = OrderVirtualUnit::STATUS_CONFIRMED_PURCHASE;
        $order_virtual->virtual_units = $subscription->product->virtual_units_release;
        $order_virtual->total_value = $subscription->plan->value;
        $order_virtual->save();

        $payment = new Payment();
        $payment->gateway = $order_virtual->payment_gateway;// => 'required|string',
//        $payment->comments_operator = 0;// => 'nullable|string',
        $payment->credit_card_id = $subscription->credit_card_id;// => 'nullable|numeric',
        $payment->address_id = $subscription->address_id;// => 'nullable|numeric',
//        $payment->iap_receipt_id = 0;// => 'nullable|string',
//        $payment->apple_transaction_id = 0;// => 'nullable|string',
//        $payment->google_order_id = 0;// => 'nullable|string',
        $payment->product_id = $order_virtual->product_id;// => 'nullable|numeric|exists:products,id',
        $payment->purchaseable_type = get_class($order_virtual);
        $payment->purchaseable_id = $order_virtual->id;
        $payment->status = Payment::STATUS_PAID;
        $payment->value = $order_virtual->total_value;
        $payment->payer_type = get_class($order_virtual->user);
        $payment->payer_id = $order_virtual->user_id;
        $payment->save();
        return true;
    }

    public static function onEnded(Subscription $subscription)
    {
        /** @var Subscription $subscription_model */
        $subscription_model = config('rk-laravel.subscription.model', Subscription::class);
        $subscription = $subscription_model::findOrFail($subscription->id);

        return true;
    }
}
