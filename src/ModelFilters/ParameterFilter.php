<?php

namespace Rockapps\RkLaravel\ModelFilters;

use EloquentFilter\ModelFilter;

class ParameterFilter extends ModelFilter
{
    public function name($value)
    {
        return $this->where('key', 'LIKE', "%$value%")
            ->orWhere('description', 'LIKE', "%$value%");
    }

}
