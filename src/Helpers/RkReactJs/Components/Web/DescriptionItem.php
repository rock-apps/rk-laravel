<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasFormatTypeTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentInterface;

class DescriptionItem extends WebComponentBase implements ComponentInterface
{
    use ComponentHasFormatTypeTrait;

    public static function create($field = '', $contentStyle = [], $labelStyle = [], $span = 1): self
    {
        return (new self($field))
            ->setType('description_item')
            ->setPropsToComponent([
                'contentStyle' => $contentStyle,
                'labelStyle' => $labelStyle,
                'span' => $span,
            ]);
    }

}
