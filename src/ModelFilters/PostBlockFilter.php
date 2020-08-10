<?php

namespace Rockapps\RkLaravel\ModelFilters;

use EloquentFilter\ModelFilter;
use Rockapps\RkLaravel\Models\Plan;
use Rockapps\RkLaravel\Models\User;

class PostBlockFilter extends ModelFilter
{
    /**
     * Related Models that have ModelFilters as well as the method on the ModelFilter
     * As [relationMethod => [input_key1, input_key2]].
     *
     * @var array
     */
    public $relations = [];


    public function setup()
    {

    }

    public function isActive($value)
    {
        return $this->where('active', '=', filter_var($value, FILTER_VALIDATE_BOOLEAN));
    }

    public function apple($value)
    {
        return $this->whereNotNull('apple_product_id');
    }

    public function google($value)
    {
        return $this->whereNotNull('google_product_id');
    }

}
