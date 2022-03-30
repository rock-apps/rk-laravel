<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentInterface;

class DescriptionItem extends WebComponentBase implements ComponentInterface
{
    public static function create($field = '', $props = [], $format_type = 'string'): self
    {
        return (new self($field))
            ->setType('descriptions_item')
            ->setPropsToComponent($props)
            ->setKeyValue(self::rkReactJsFormatType, $format_type)
            ;
    }

}
