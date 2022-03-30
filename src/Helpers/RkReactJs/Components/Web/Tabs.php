<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasChildrenComponentsTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentInterface;
use Rockapps\RkLaravel\Services\FakerService;

class Tabs extends WebComponentBase implements ComponentInterface
{

    use ComponentHasChildrenComponentsTrait;

    public static function createTabs(array $tabs, array $props = [], $field = ''): self
    {
        return (new self($field))->setType('tabs')
            ->setChildComponents($tabs)
            ->setPropsToComponent($props);
    }

    public static function createTabPane(string $title, string $request, $subtitle = '', $icon = '', $field = ''): self
    {
        return (new self($field))->setType('tabpane')
            ->setPropsToComponent([
                'id' => FakerService::randomString(),
                'title' => $title,
                'subtitle' => $subtitle,
                'icon' => $icon,
                'request' => $request
            ]);
    }

    public static function createTabPaneChildren($children, string $title, $subtitle = '', $icon = '', $field = ''): self
    {
        return (new self($field))->setType('tabpane')
            ->setChildComponents($children)
            ->setPropsToComponent([
                'id' => FakerService::randomString(),
                'title' => $title,
                'subtitle' => $subtitle,
                'icon' => $icon,
            ]);
    }

    public function setFixParams($value): self
    {
        return $this->setKeyValue(self::rkReactJsFixParams, $value);
    }
}
