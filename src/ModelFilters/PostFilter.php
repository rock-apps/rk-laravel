<?php

namespace Rockapps\RkLaravel\ModelFilters;

use EloquentFilter\ModelFilter;
use Rockapps\RkLaravel\Models\Plan;
use Rockapps\RkLaravel\Models\User;

class PostFilter extends ModelFilter
{
    public $relations = [];

    public function setup()
    {

    }

    public function status($value)
    {
        return $this->where('status',$value);
    }

    public function type($value)
    {
        return $this->where('type',$value);
    }

}
