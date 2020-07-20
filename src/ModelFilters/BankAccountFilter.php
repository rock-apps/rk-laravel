<?php

namespace Rockapps\RkLaravel\ModelFilters;

use EloquentFilter\ModelFilter;
use Rockapps\RkLaravel\Models\User;

class BankAccountFilter extends ModelFilter
{
    /**
     * Related Models that have ModelFilters as well as the method on the ModelFilter
     * As [relationMethod => [input_key1, input_key2]].
     *
     * @var array
     */
    public $relations = [];

    public $blacklist = ['owner'];

    public function setup()
    {
        /** @var User $user */
        $user = \Auth::getUser();

        if (!$user) {
            $this->where('owner_type',  config('rk-laravel.user.model',User::class));
            $this->where('owner_id', 0);
        }

        if ($user->hasRole('admin')) {
            $this->whitelistMethod('owner');
            $this->withTrashed();
        } else {
            $this->where('owner_type',  config('rk-laravel.user.model',User::class));
            $this->where('owner_id', $user->id);
        }
    }

    public function owner($owner_id)
    {
        return $this->where('owner_id', $owner_id);
    }

    public function owner_type($owner_type)
    {
        return $this->where('owner_type', $owner_type);
    }

}
