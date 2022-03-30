<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentBase;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentColsTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentFieldAutoTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasChildrenComponentsTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentInterface;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentShowHideTrait;
use Rockapps\RkLaravel\Services\FakerService;
use function collect;

class Row extends WebComponentBase implements ComponentInterface
{
    use ComponentHasChildrenComponentsTrait;

    public static function create(array $children, array $props = [], $field = null): self
    {
        return (new self($field))
            ->setChildComponents($children)
            ->setType('row')
            ->setPropsToComponent($props);
    }
}
