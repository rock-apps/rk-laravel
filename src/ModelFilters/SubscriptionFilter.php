<?php

namespace Rockapps\RkLaravel\ModelFilters;

use EloquentFilter\ModelFilter;

class SubscriptionFilter extends ModelFilter
{
    /**
     * Related Models that have ModelFilters as well as the method on the ModelFilter
     * As [relationMethod => [input_key1, input_key2]].
     *
     * @var array
     */
    public $relations = [];

    public function isActive($value)
    {
        return $this->scopes(['isActive']);
    }
    public function status($value)
    {
        return $this->whereIn('status', explode(',', $value));
    }
    public function gateway($value)
    {
        return $this->whereIn('gateway', explode(',', $value));
    }
    public function paymentMethod($value)
    {
        return $this->whereIn('payment_method', explode(',', $value));
    }
    public function mode($value)
    {
        return $this->whereIn('mode', explode(',', $value));
    }

    public function currentPeriodStart($value)
    {
        return $this->whereDate('current_period_start', '>=', $value);
    }

    public function currentPeriodEnd($value)
    {
        return $this->whereDate('current_period_end', '<=', $value);
    }

    public function subscriber($value)
    {
        return $this->where('subscriber_id', $value);
    }

    public function subscriberType($value)
    {
        return $this->where('subscriber_type', $value);
    }

    public function plan($value)
    {
        return $this->where('plan_id', $value);
    }

}
