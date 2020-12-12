<?php

namespace Rockapps\RkLaravel\ModelFilters;


use EloquentFilter\ModelFilter;
use Rockapps\RkLaravel\Exceptions\RequestValidationException;

class BaseModelFilter extends ModelFilter
{
    public function customSort($custom_sort)
    {
        $explode = explode(',', $custom_sort);

        $field = $explode[0];
        $direction = $explode[1];

        if (!$field) {
            return $this;
        }

        if (!in_array($direction, ['asc', 'desc'])) {
            throw new RequestValidationException('Sentido da ordenação inválido. Utilize asc ou desc.');
        }

        if (\Schema::hasColumn($this->getModel()->getTable(), $field)) {
            return $this->orderBy($field, $direction);
        }
        return $this;

    }
}
