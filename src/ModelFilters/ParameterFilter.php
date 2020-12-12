<?php

namespace Rockapps\RkLaravel\ModelFilters;



class ParameterFilter extends BaseModelFilter
{
    public function name($value)
    {
        return $this->where('key', 'LIKE', "%$value%")
            ->orWhere('description', 'LIKE', "%$value%");
    }

}
