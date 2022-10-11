<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components;


use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Filter;

trait ComponentHasFilter
{

    public ?Filter $filter = null;

    public function addFilter(Filter $filter)
    {
        $this->filter = $filter;
        return $this->setKeyValue(self::rkReactJsFilter, $this->filter);
    }

}
