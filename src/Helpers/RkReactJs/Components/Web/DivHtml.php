<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasFormatTypeTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasTooltip;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentInterface;

class DivHtml extends WebComponentBase
{
    use ComponentHasTooltip;

    public static function create($content, $field = null,array $props = []): self
    {
        return (new self($field))->setType('div_html')
            ->setPropsToComponent(array_merge($props,[
                'content' => $content,
            ]))
            ->setKeyValue(self::cols, [])
            ->setKeyValue('order', 1);
    }


}
