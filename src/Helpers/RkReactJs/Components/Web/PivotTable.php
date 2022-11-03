<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web;

class PivotTable extends WebComponentBase
{
    public static function create($field): self
    {
        return (new self($field))->setType('pivot_table');
    }

}
