<?php

namespace Rockapps\RkLaravel\ModelFilters;

use EloquentFilter\ModelFilter;
use Illuminate\Database\Eloquent\Builder;

class BannerFilter extends ModelFilter
{
    public $relations = [];

    public function setup()
    {
    }

    public function id($value)
    {
        return $this->where('id', $value);
    }

    public function object($relate_id)
    {
        return $this->where('object_id', $relate_id);
    }

    public function objectType($relate_type)
    {
        return $this->where('object_type', $relate_type);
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

    public function position($value)
    {
        return $this->where('position', '=', $value);
    }
}
