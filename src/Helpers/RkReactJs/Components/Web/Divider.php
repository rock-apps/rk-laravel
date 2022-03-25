<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentBase;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentColsTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentFieldAutoTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentInterface;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentShowHideTrait;
use Rockapps\RkLaravel\Services\FakerService;
use function collect;

class Divider extends WebComponentBase implements ComponentInterface
{
    public function __construct($field = null)
    {
        parent::__construct($field);
        $this->setColsFullWidth();
    }

    public static function create($text = null, $orientation = 'left', $plain = true, $dashed = false, $className = null, $orientationMargin = null, $field = ''): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setType('divider')
            ->setField($field)
            ->setColsFullWidth()
            ->setPropsToComponent([
                'orientation' => $orientation,
                'dashed' => $dashed,
                'plain' => $plain,
                'className' => $className,
                'children' => $text,
                'orientationMargin' => $orientationMargin,
            ])
            ;
    }

}
