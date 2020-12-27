<?php

namespace Rockapps\RkLaravel\ModelFilters;

use EloquentFilter\ModelFilter;
use Illuminate\Database\Eloquent\Builder;
use Rockapps\RkLaravel\Constants\Constants;

class ProductFilter extends BaseModelFilter
{
    public $relations = [];

    public function setup()
    {
        $user = \Auth::getUser();

        if (!$user) {
            return $this->active(true)
                ->whereNull('deleted_at');
        }

        if ($user->hasRole(Constants::ROLE_ADMIN)) {
            $this->whitelistMethod('user');
        } else if ($user->hasRole(Constants::ROLE_COMPANY)) {
            $this->where('company_id', $user->company->id);
        } else if ($user->hasRole(Constants::ROLE_CUSTOMER)) {
            $this->active(true);
            $this->whereNull('deleted_at');
        }
//        $this->orderByDesc('created_at')->get();
    }

    public function active($value)
    {
        return $this->where('active', '=', filter_var($value, FILTER_VALIDATE_BOOLEAN));
    }

    public function company($value)
    {
        return $this->where('company_id', $value);
    }

    public function category($value)
    {
        return $this->where('category_id', $value);
    }

    public function name($value)
    {
        return $this->where(function (Builder $q) use ($value) {
            return $q->where('name', 'LIKE', "%$value%")
                ->orWhere('description', 'LIKE', "%$value%");
        });
    }
}
