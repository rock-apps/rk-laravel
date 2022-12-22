<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Menu;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Traits\WhenTrait;

class Menu
{
    use WhenTrait;

    public Collection $groups;
    public Collection $menuItems;
    public Collection $routes;
    public Collection $items;
    public Collection $quickAccess;
    public Collection $profile;

    public function __construct()
    {
        $this->routes = collect([]);
        $this->groups = collect([]);
        $this->menuItems = collect([]);
        $this->items = collect([]);
        $this->quickAccess = collect([]);
        $this->profile = collect([]);
    }

    public function addRoutes(Routes $route): Menu
    {
        $this->routes->add($route);
        return $this;
    }

    public function addElements(array $elements = []): self
    {
        foreach ($elements as $element) {
            $this->items->add($element);
        }
        return $this;
    }

    public function addElement(MenuElement $element): self
    {
        $this->items->add($element);
        return $this;
    }

    public function addProfiles(array $profiles = []): self
    {
        foreach ($profiles as $profile) {
            $this->profile->add($profile);
        }
        return $this;
    }

    public function addProfile(MenuElement $profile): self
    {
        $this->profile->add($profile);
        return $this;
    }

    public function addElementQuickAccess(MenuElement $element): self
    {
        $this->quickAccess->add($element);
        return $this;
    }

    public function addElementsQuickAccess(array $elements = []): self
    {
        foreach ($elements as $element) {
            $this->quickAccess->add($element);
        }
        return $this;
    }

    public function toArray(): array
    {
        foreach ($this->items as $item) {
            switch (get_class($item)) {
                case MenuLink::class:
                    $this->routes->add($item->route);
                    break;

                case MenuItem::class:
                    foreach ($item->subitems as $subitem) {
                        $this->routes->add($subitem->route);
                    }
                    break;

                case MenuGroup::class:

                    /** @var MenuGroup $group */
                    foreach ($item->menuItems as $menuItem) {
                        switch (get_class($menuItem)) {
                            case MenuLink::class:
                                $this->routes->add($menuItem->route);
                                break;

                            case MenuItem::class:
                                foreach ($menuItem->subitems as $subitem) {
                                    $this->routes->add($subitem->route);
                                }
                                break;
                        }
                    }

                    break;
            }
        }
        return [
            'routes' => $this->routes->map(function (Routes $r) {
                return $r->toArray();
            }),
            'items' => $this->items->map(function (MenuElement $element) {
                return $element->toArray();
            }),
            'quickAccess' => $this->quickAccess->map(function (MenuElement $element) {
                return $element->toArray();
            }),
            'profile' => $this->profile->map(function (MenuElement $element) {
                return $element->toArray();
            }),
        ];
    }

}
