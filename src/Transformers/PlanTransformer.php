<?php

namespace Rockapps\RkLaravel\Transformers;

use League\Fractal\TransformerAbstract;
use Rockapps\RkLaravel\Models\Plan;

class PlanTransformer extends TransformerAbstract
{
    /**
     * A Fractal transformer.
     *
     * @param Plan $plan
     * @return array
     */
    public function transform(Plan $plan)
    {
        $return = [
            'id' => (int)$plan->id,
            'active' => (bool)$plan->active,
            'gateway' => (string)$plan->gateway,
            'name' => (string)$plan->name,
            'code' => (string)$plan->code,
            'headline' => (string)$plan->headline,
            'days' => (int)$plan->days,
            'trial_days' => (int)$plan->trial_days,
            'payment_method' => (string)$plan->payment_method,
            'color' => (string)$plan->color,
            'value' => (float)$plan->value,
            'charges' => (int)$plan->charges,
            'installments' => (int)$plan->installments,
            'invoice_reminder' => (int)$plan->invoice_reminder,

            'created_at' => (string)$plan->created_at,
            'updated_at' => (string)$plan->updated_at,
            'deleted_at' => isset($plan->deleted_at) ? (string)$plan->deleted_at : null,
        ];

        return $return;
    }
}
