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

class Description extends WebComponentBase implements ComponentInterface
{
    use ComponentHasChildrenComponentsTrait;

    public function __construct($field = null)
    {
        parent::__construct($field);
        $this->setColsFullWidth();
    }

    public static function create(array $children, array $props = [], $field = ''): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))
            ->setType('descriptions')
            ->setChildComponents($children)
            ->setColsFullWidth()
            ->setPropsToComponent($props)
            ;
    }

}
