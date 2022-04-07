<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentBase;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasChildrenComponentsTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentInterface;

class PageHeader extends WebComponentBase implements ComponentInterface
{
    use ComponentHasChildrenComponentsTrait;

    const STYLE = ['borderBottom' => '1px solid #cccccc', 'padding' => '0 24px', 'margin' => '0 12px'];

    public static function create($title = '', $subtitle = '', array $props = [], array $extra = [], array $children = [], $style = self::STYLE, $field = null): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))
            ->setChildComponents($children)
            ->setType('page_header')
            ->setPropsToComponent(array_merge(
                [
                    'onBack' => true
                ],
                $props,
                [
                    'title' => $title,
                    'subTitle' => $subtitle,
                    'extra' => collect($extra, [])->map(function (ComponentBase $c) {
                        return $c->exportToReact();
                    }),
                    'style' => $style
                ]))
            ->setColsFullWidth();
    }

//    public function setPageHeaderHide($value = true)
//    {
//        if ($value) $this->pageHeaderStyle = ['display' => 'none'];
//        return $this;
//    }

}
