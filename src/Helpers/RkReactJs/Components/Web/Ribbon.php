<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasChildrenComponentsTrait;

class Ribbon extends WebComponentBase
{
    use ComponentHasChildrenComponentsTrait;


    public static function create(array $children, $prop_title, $prop_color = ''): self
    {
        return (new self($prop_title))
            ->setChildComponents($children)
            ->setType('ribbon')
            ->setPropsToComponent(['field_color' => $prop_color]);
    }

}
