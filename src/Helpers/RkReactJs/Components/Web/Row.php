<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasChildrenComponentsTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentInterface;

class Row extends WebComponentBase implements ComponentInterface
{
    use ComponentHasChildrenComponentsTrait;

    public static function create(array $children, array $props = [], $field = null): self
    {
        return (new self($field))
            ->setChildComponents($children)
            ->setType('row')
            ->setPropsToComponent(['gutter'=>24])
            ->setPropsToComponent($props)
            ->setColsFullWidth();
    }
}
