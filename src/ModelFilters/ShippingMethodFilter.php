<?php

namespace Rockapps\RkLaravel\ModelFilters;

use Auth;
use Illuminate\Database\Eloquent\Builder;
use Rockapps\RkLaravel\Models\User;

class ShippingMethodFilter extends BaseModelFilter
{
    public $relations = [];

    public function setup()
    {
        /** @var User $user */
        $user = Auth::getUser();
        if ($user && $user->hasRole('admin')) {
            $this->whitelistMethod('active');
        } else {
            $this->where('active', true);
        }
    }

    public function company($id)
    {
        return $this->where('company_id', $id);
    }

    public function title($value)
    {
        return $this->where(function (Builder $q) use ($value) {
            return $q->where('title', 'LIKE', "%$value%");
        });
    }

    public function active($value)
    {
        return $this->where('active', '=', filter_var($value, FILTER_VALIDATE_BOOLEAN));
    }

    public function carrier($value)
    {
        return $this->where('carrier', '=', $value);
    }
}
