<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentBase;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasChildrenComponentsTrait;

class Card extends WebComponentBase
{
    use ComponentHasChildrenComponentsTrait;

    public static function create(array $children, $title = '', array $props = [], $field = null): self
    {
        return (new self($field))
            ->setChildComponents($children)
            ->setType('card')
            ->setPropsToComponent(array_merge($props, ['title' => $title]));
    }

    public function setExtraComponents(array $components = [])
    {
        return $this->setPropsToComponent([
            'extra' => collect($components)->map(function (ComponentBase $c) {
                return $c->exportToReact();
            })
        ]);
    }
}
