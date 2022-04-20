<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentBase;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentColsTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentFieldAutoTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasFormatTypeTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentInterface;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentShowHideTrait;
use Rockapps\RkLaravel\Services\FakerService;
use function collect;

class Typography extends WebComponentBase implements ComponentInterface
{
    use ComponentHasFormatTypeTrait;

    public static function createText($content, $field = null,array $props = []): self
    {
        return (new self($field))->setType('typography_text')
            ->setPropsToComponent(array_merge($props,[
                'content' => $content,
            ]))
            ->setKeyValue(self::cols, [])
            ->setKeyValue('order', 1);
    }

    public static function createParagraph($content, $field = null): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setType('typography_paragraph')
            ->setColsFullWidth()
            ->setPropsToComponent([
                'content' => $content,
            ])
            ;
    }

    public static function createTitle($content, $level = 2, $field = null): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setType('typography_title')
            ->setColsFullWidth()
            ->setPropsToComponent([
                'content' => $content,
                'level' => $level,
            ])
            ;
    }

}
