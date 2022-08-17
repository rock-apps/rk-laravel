<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasChildrenComponentsTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentInterface;

class Filter extends WebComponentBase implements ComponentInterface
{
    use ComponentHasChildrenComponentsTrait;

    public static function create(array $children, array $props = [], $field = null): self
    {
        return (new self($field))
            ->setChildComponents($children)
            ->setType('filter')
            ->setPropsToButton([
                'type' => 'primary',
//                'shape' => "circle",
                'icon' => 'search',
//                'size' => "large",
                'label' => 'Filtrar',
                'style' => ['marginTop' => '32px']
            ])
            ->setPropsToComponent($props);
    }

    public function setPropsToButton($array): self
    {
        return $this->setPropsToComponent(['button' => $array]);
    }

}
