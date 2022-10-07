<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Menu;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Services\FakerService;
use Rockapps\RkLaravel\Traits\WhenTrait;

class MenuLink implements MenuElement
{
    use WhenTrait;

    public string $id;
    public Routes $route;
    public string $label;
    public string $icon = '';

    public function __construct(Routes $route, string $label, string $icon = '', string $id = '')
    {
        $this->id = $id ?: FakerService::randomString();
        $this->route = $route;
        $this->label = $label;
        $this->icon = $icon;
    }

    public static function create(Routes $route, string $label, string $icon = '', string $id = ''): self
    {
        return new self($route, $label, $icon,  $id);
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'path' => $this->route->path,
            'label' => $this->label,
            'icon' => $this->icon,
        ];
    }

}
