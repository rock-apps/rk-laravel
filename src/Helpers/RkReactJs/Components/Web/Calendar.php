<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentInterface;

class Calendar extends WebComponentBase implements ComponentInterface
{
    public static function create(array $props = [], $field = '', $url = '/calendars'): self
    {
        return (new self($field))
            ->setType('calendar')
            ->setPropsToComponent($props)
            ->setKeyValue(self::rkReactJsUrl, $url)
            ->setColsFullWidth();
    }

    public static function createSimple(array $props = [], $field = '', $url = '/calendar-events'): self
    {
        return (new self($field))
            ->setType('calendar_simple')
            ->setPropsToComponent($props)
            ->setKeyValue(self::rkReactJsUrl, $url)
            ->setColsFullWidth();
    }

}
