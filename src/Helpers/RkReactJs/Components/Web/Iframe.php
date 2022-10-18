<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasTooltip;

class Iframe extends WebComponentBase
{

    public static function create($field): self
    {
        return (new self($field))
            ->setType('iframe')
            ->setColsFullWidth();
    }

}
