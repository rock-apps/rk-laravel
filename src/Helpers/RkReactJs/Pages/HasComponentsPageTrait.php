<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Pages;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentBase;

trait HasComponentsPageTrait
{
    /** @var Collection|ComponentBase[] $components */
    public Collection $components;

    public function addComponents(array $components): self
    {
        if (!isset($this->components)) {
            $this->components = collect([]);
        }
        foreach ($components as $component) {
            if ($component) {
                if (is_array($component)) {
                    foreach ($component as $item) {
                        if($item) {
                            $this->addComponent($item);
                        }
                    }
                } else {
                    $this->addComponent($component);
                }
            }
        }
        return $this;
    }

    public function addComponent(?ComponentBase $component): self
    {
        if(!$component) {
            return $this;
        }
        if (!isset($this->components)) {
            $this->components = collect([]);
        }
        $this->components->add($component);
        return $this;
    }
}
