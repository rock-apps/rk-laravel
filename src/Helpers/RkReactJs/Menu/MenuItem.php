<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Menu;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Services\FakerService;
use Rockapps\RkLaravel\Traits\WhenTrait;

class MenuItem implements MenuElement
{
    use WhenTrait;

    public string $id;
    public string $path;
    public string $label;
    public string $icon = '';
    public string $group_id = '';
    public Collection $subitems;

    public function __construct(string $path, string $label, string $icon = '', array $subitems = [], string $id = '')
    {
        $this->id = $id ?: FakerService::randomString();
        $this->path = $path;
        $this->label = $label;
        $this->icon = $icon;
        $this->subitems = collect();
        foreach ($subitems as $subitem) {
            $this->subitems->add($subitem);
        }
    }

    public static function create(string $path, string $label, string $icon, array $subitems,  string $id = ''): self
    {
        return new self($path, $label, $icon, $subitems, $id);
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'path' => $this->path,
            'label' => $this->label,
            'icon' => $this->icon,
            'subitems' => $this->subitems->map(function (MenuLink $item) {
                return $item->toArray();
            }),
        ];
    }

}
