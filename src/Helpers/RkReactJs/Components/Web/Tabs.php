<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasChildrenComponentsTrait;
use Rockapps\RkLaravel\Services\FakerService;

class Tabs extends WebComponentBase
{

    use ComponentHasChildrenComponentsTrait;

    public static function createTabs(array $tabs, array $props = [], $field = ''): self
    {
        return (new self($field))->setType('tabs')
            ->setChildComponents($tabs)
            ->setPropsToComponent($props);
    }

    public static function createTabPane(
        string $title,
        string $request,
        $subtitle = '',
        $icon = '',
        $field = null
    ): self {
        // Como o field é é criado no constructor, a prop id estava indo em branco. Foi necessário instanciar antes.
        if (!$field) {
            $field = FakerService::randomString(10);
        }
        return (new self($field))->setType('tabpane')
            ->setPropsToComponent([
                'id' => $field,
                'title' => $title,
                'subtitle' => $subtitle,
                'icon' => $icon,
                'request' => $request,
                'card' => [
                    'show' => true
                ]
            ]);
    }

    public static function createTabPaneChildren(
        $children,
        string $title,
        $subtitle = '',
        $icon = '',
        $field = ''
    ): self {
        return (new self($field))->setType('tabpane')
            ->setChildComponents($children)
            ->setPropsToComponent([
                'id' => FakerService::randomString(),
                'title' => $title,
                'subtitle' => $subtitle,
                'icon' => $icon,
            ]);
    }

    public function setCard($cardShow = true, string $cardTitle = '', array $props = []): self
    {
        $props['show'] = $cardShow;
        $props['title'] = $cardTitle;
        return $this->setPropsToComponent([
            'card' => $props
        ]);
    }

    public function setFixParams($value): self
    {
        return $this->setKeyValue(self::rkReactJsFixParams, $value);
    }
}
