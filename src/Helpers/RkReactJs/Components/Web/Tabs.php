<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentBase;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentColsTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentFieldAutoTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentInterface;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentShowHideTrait;
use Rockapps\RkLaravel\Services\FakerService;
use function collect;

class Tabs extends WebComponentBase implements ComponentInterface
{

    public static function createTabs(array $tabs, array $props = []): self
    {
        return (new self())->setType('tabs')
            ->setPropsToComponent(array_merge($props, ['tabs' => $tabs]));
    }

    public static function createTabPane(string $title, string $request, $subtitle = '', $icon = ''): self
    {
        return (new self())->setType('tabpane')
            ->setPropsToComponent([
                'id' => FakerService::randomString(),
                'title' => $title,
                'subtitle' => $subtitle,
                'icon' => $icon,
                'request' => $request
            ]);
    }

}
