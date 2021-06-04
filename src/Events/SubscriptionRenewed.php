<?php

namespace Rockapps\RkLaravel\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Rockapps\RkLaravel\Models\OrderVirtualUnit;
use Rockapps\RkLaravel\Models\Payment;
use Rockapps\RkLaravel\Models\Subscription;
use Rockapps\RkLaravel\Transformers\SubscriptionTransformer;

class SubscriptionRenewed implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * @var Subscription
     */
    private $subscription;

    public function __construct(Subscription $subscription)
    {
        $this->subscription = $subscription;

        /** @var Subscription $subscription_model */
        $subscription_model = config('rk-laravel.subscription.model', Subscription::class);
        $subscription = $subscription_model::findOrFail($subscription->id);
        $subscription->renewed_at = now();
        $subscription->save();

        $order_virtual_class = config('rk-laravel.order_virtual_unit.model', OrderVirtualUnit::class);
        $order_virtual = new $order_virtual_class();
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

        if (method_exists($subscription->subscriber, 'notify')) {
            $subscription->subscriber->notify(new \Rockapps\RkLaravel\Notifications\SubscriptionRenewed($subscription));
        }
        return true;
    }

    public function broadcastWith()
    {
        return $this->subscription->transform(SubscriptionTransformer::class);
    }

    public function broadcastAs()
    {
        return 'SubscriptionRenewed';
    }

    public function broadcastOn()
    {
        return [
            new PrivateChannel('App.Admin'),
            new PrivateChannel('App.Subscription.' . $this->subscription->id)
        ];
    }
}
