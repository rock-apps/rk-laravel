<?php

namespace Rockapps\RkLaravel\ModelFilters;

use EloquentFilter\ModelFilter;
use Rockapps\RkLaravel\Models\Plan;
use Rockapps\RkLaravel\Models\User;

class PlanFilter extends ModelFilter
{
    /**
     * Related Models that have ModelFilters as well as the method on the ModelFilter
     * As [relationMethod => [input_key1, input_key2]].
     *
     * @var array
     */
    public $relations = [];

    protected $blacklist = ['isActive'];

    public function setup()
    {
        /** @var User $user */
        $user = \Auth::getUser();
        if ($user->hasRole('admin')) {
            $this->withTrashed();
            $this->whitelistMethod('isActive');
        }else{
            $this->where('active', true);
            $this->where('gateway',Plan::GATEWAY_PAGARME);
        }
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
