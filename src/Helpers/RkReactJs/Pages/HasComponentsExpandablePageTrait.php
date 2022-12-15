<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Pages;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentBase;

trait HasComponentsExpandablePageTrait
{
    /** @var Collection|ComponentBase[] $componentsExpandable */
    public Collection $componentsExpandable;

    public function addComponentExpandable(ComponentBase $component): self
    {
        if (!isset($this->componentsExpandable)) $this->componentsExpandable = collect([]);
        $this->componentsExpandable->add($component);
        return $this;
    }

    public function addComponentsExpandable(array $components): self
    {
        if (!isset($this->componentsExpandable)) $this->componentsExpandable = collect([]);
        foreach ($components as $component) {
            if ($component) {
                $this->addComponentExpandable($component);
            }
        }
        return $this;
    }
}
