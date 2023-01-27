<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasFormatTypeTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasTooltip;

class Typography extends WebComponentBase
{
    use ComponentHasFormatTypeTrait;
    use ComponentHasTooltip;

    public static function createText($content, $field = null, array $props = []): self
    {
        return (new self($field))->setType('typography_text')
            ->setPropsToComponent(
                array_merge($props, [
                    'content' => $content,
                ])
            )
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
            ]);
    }

    public static function createTitle($content, $level = 2, $field = null): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setType('typography_title')
            ->setColsFullWidth()
            ->setPropsToComponent([
                'content' => $content,
                'level' => $level,
            ]);
    }

    public function setTypeProp($type): self
    {
        return $this->setPropsToComponent([
            'type' => $type
        ]);
    }

}
