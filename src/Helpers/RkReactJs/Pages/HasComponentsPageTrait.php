<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Pages;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentBase;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormComponent;

trait HasComponentsPageTrait
{
    /** @var Collection|FormComponent[] $components */
    public Collection $components;

    public function addComponent(ComponentBase $component)
    {
        if (!isset($this->components)) $this->components = collect([]);
        $this->components->add($component);
        return $this;
    }
}