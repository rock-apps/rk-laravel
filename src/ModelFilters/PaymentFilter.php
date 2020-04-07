<?php

namespace Rockapps\RkLaravel\ModelFilters;

use EloquentFilter\ModelFilter;

class PaymentFilter extends ModelFilter
{
    /**
     * Related Models that have ModelFilters as well as the method on the ModelFilter
     * As [relationMethod => [input_key1, input_key2]].
     *
     * @var array
     */
    public $relations = [];

    public function status($value)
    {
        return $this->whereIn('status', explode(',', $value));
    }

    public function startAt($value)
    {
        return $this->whereDate('created_at', '>=', $value);
    }

    public function endAt($value)
    {
        return $this->whereDate('created_at', '<=', $value);
    }

    public function payable($value)
    {
        return $this->where('payable_id', $value);
    }

    public function relateableId($value)
    {
        return $this->where('relateable_id', $value);
    }

}
