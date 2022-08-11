<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Pages;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentBase;

trait HasComponentsPageTrait
{
    /** @var Collection|ComponentBase[] $components */
    public Collection $components;

    public function addComponent(ComponentBase $component)
    {
        if (!isset($this->components)) $this->components = collect([]);
        $this->components->add($component);
        return $this;
    }

    public function addComponents(array $components)
    {
        if (!isset($this->components)) $this->components = collect([]);
        foreach ($components as $component) {
            if ($component) {
                $this->addComponent($component);
            }
        }
        return $this;
    }
}
