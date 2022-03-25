<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasChildrenComponentsTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentInterface;

class Card extends WebComponentBase implements ComponentInterface
{
    use ComponentHasChildrenComponentsTrait;

    public static function create(array $children, $title = '', array $props = [], $field = null): self
    {
        return (new self($field))
            ->setChildComponents($children)
            ->setType('card')
            ->setPropsToComponent(array_merge($props, ['title' => $title]));
    }

}
