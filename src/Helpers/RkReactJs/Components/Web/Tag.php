<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasFormatTypeTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasTooltip;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentInterface;

class Tag extends WebComponentBase implements ComponentInterface
{
    use ComponentHasFormatTypeTrait;
    use ComponentHasTooltip;

    const VALUE_STYLE = [];

    /**
     *  Tag::create('statusOption', $result->statusOption->name, 'titulo', [
     *    'color' => $result->statusOption->back_color
     *  ]),
     * TODO Avaliar a necessidade desses campos
     */
    public static function create($field, $value, $title, $props = [], array $value_style = self::VALUE_STYLE): self
    {
        return (new self($field))
            ->setType('tag')
            ->setPropsToComponent(
                array_merge([
                    'title' => $title,
                    'value' => $value,
                    'valueStyle' => $value_style ?: self::VALUE_STYLE,
                ], $props)
            );
    }

    public static function createConfigOption(
        $field,
        $value = [],
        $props = [],
        array $value_style = self::VALUE_STYLE
    ): self {
        return (new self($field))
            ->setType('tag_config_option')
            ->setPropsToComponent(
                array_merge([
                    'prefix' => '',
                    'suffix' => '',
                    'value' => $value,
                    'valueStyle' => $value_style ?: self::VALUE_STYLE,
                ], $props)
            );
    }

}
