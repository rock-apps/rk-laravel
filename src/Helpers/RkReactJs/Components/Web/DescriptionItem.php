<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasFormatTypeTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentInterface;

class DescriptionItem extends WebComponentBase
{
    use ComponentHasFormatTypeTrait;

    public static function create($field = '', $label = '', $content = '', $span = null, $contentStyle = [], $labelStyle = []): self
    {
        return (new self($field))
            ->setType('description_item')
            ->setPropsToComponent([
                'label'=>$label,
                'content'=>$content,
                'contentStyle' => $contentStyle,
                'labelStyle' => $labelStyle,
                'span' => $span,
            ]);
    }

}
