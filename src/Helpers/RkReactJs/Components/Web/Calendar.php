<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentInterface;

class Calendar extends WebComponentBase implements ComponentInterface
{
    public static function create(array $props = [], $field = '', $url = '/calendars'): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))
            ->setType('calendar')
            ->setPropsToComponent($props)
            ->setKeyValue(self::rkReactJsUrl, $url)
            ->setColsFullWidth();

    }

    public static function createWeekly(array $props = [], $field = '', $url = '/calendars'): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))
            ->setType('calendar_week')
            ->setPropsToComponent($props)
            ->setKeyValue(self::rkReactJsUrl, $url)
            ->setColsFullWidth();

    }

}
