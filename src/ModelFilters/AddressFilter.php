<?php

namespace Rockapps\RkLaravel\ModelFilters;

use EloquentFilter\ModelFilter;
use Rockapps\RkLaravel\Models\User;

class AddressFilter extends ModelFilter
{
    public $relations = [];

    /**
     * O método não é RELATED pois já era um método existente no ModelFilter
     */
    public $blacklist = ['relate'];

    public function setup()
    {
        /** @var User $user */
        $user = \Auth::getUser();

        if (!$user) {
            $this->where('owner_type', config('rk-laravel.user.model',User::class));
            $this->where('owner_id', 0);
        }

        if ($user->hasRole('admin')) {
            $this->whitelistMethod('relate');
            $this->withTrashed();
        } else {
            $this->where('related_type',  config('rk-laravel.user.model',User::class));
            $this->where('related_id', $user->id);
        }
    }

    public function relate($relate_id)
    {
        return $this->where('related_id', $relate_id);
    }

    public function relate_type($relate_type)
    {
        return $this->where('related_type', $relate_type);
    }

}
