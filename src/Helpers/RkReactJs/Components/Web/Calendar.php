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

class Calendar extends WebComponentBase implements ComponentInterface
{
    public static function create(array $props = [],$field = '',$url = '/calendars'): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))
            ->setType('calendar')
            ->setPropsToComponent($props)
            ->setKeyValue(self::rkReactJsUrl, $url)
            ->setColsFullWidth()
            ;

    }

}
