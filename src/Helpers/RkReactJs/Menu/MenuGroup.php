<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Menu;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Services\FakerService;
use Rockapps\RkLaravel\Traits\WhenTrait;

class MenuGroup implements MenuElement
{
    use WhenTrait;

    public Collection $menuItems;
    public string $id = '';
    public string $title;
    public string $icon = '';

    public function __construct(string $title, string $icon = '', array $items = [], string $id = '')
    {
        $this->id = $id ?: FakerService::randomString();
        $this->title = $title;
        $this->icon = $icon;
        $this->menuItems = collect([]);
        foreach ($items as $element) {
            $this->addMenuItem($element);
        }
    }

    public function addMenuItem(MenuElement $element): self
    {
        $this->menuItems->add($element);
        return $this;
    }

    public static function create(string $title, string $icon = '', array $elements = [], $id = ''): self
    {
        return new self($title, $icon, array_filter($elements), $id);
    }

    public function toArray(): array
    {
        $group = $this;
        return [
            'id' => $this->id,
            'title' => $this->title,
            'icon' => $this->icon,
            'menuItems' => $this->menuItems->map(function ($e)  {
                return $e->toArray();
            }),
        ];
    }
}
