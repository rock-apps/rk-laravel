<?php

namespace App\Transformers;

use League\Fractal\TransformerAbstract;
use Rockapps\RkLaravel\Models\Subscription;
use Rockapps\RkLaravel\Transformers\PlanTransformer;

class SubscriptionTransformer extends TransformerAbstract
{
    /**
     * A Fractal transformer.
     *
     * @param Subscription $subscription
     * @return array
     */
    public function transform(Subscription $subscription)
    {
        $return = [
            'id' => (int)$subscription->id,
            'status' => (string)$subscription->status,
            'gateway' => (string)$subscription->gateway,
            'code' => (string)$subscription->code,
            'headline' => (string)$subscription->headline,
            'payment_method' => (string)$subscription->payment_method,
            'credit_card_id' => $subscription->credit_card_id,

            'plan_id' => $subscription->plan_id,
            'plan' => $subscription->plan->transformer(PlanTransformer::class),
            'subscriber_type' => $subscription->subscriber_type,
            'subscriber_id' => $subscription->subscriber_id,
            'subscribed_at' => $subscription->subscribed_at,
            'expired_at' => $subscription->expired_at,
            'current_period_start' => $subscription->current_period_start,
            'current_period_end' => $subscription->current_period_end,

            'is_active' => (bool)$subscription->isActive(),
            'comments_operator' => (string)$subscription->comments_operator,

            'created_at' => (string)$subscription->created_at,
            'updated_at' => (string)$subscription->updated_at,
            'deleted_at' => isset($subscription->deleted_at) ? (string)$subscription->deleted_at : null,
        ];

        return $return;
    }
}
