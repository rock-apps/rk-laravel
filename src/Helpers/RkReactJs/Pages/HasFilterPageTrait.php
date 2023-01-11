<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Pages;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentBase;

trait HasFilterPageTrait
{
    /** @var Collection|ComponentBase[] $filter_components */
    public Collection $filter_components;

    public function addFilterComponents(array $components): self
    {
        if (!isset($this->filter_components)) {
            $this->filter_components = collect([]);
        }
        foreach ($components as $component) {
            if ($component) {
                if (is_array($component)) {
                    foreach ($component as $item) {
                        if($item) {
                            $this->addFilterComponent($item);
                        }
                    }
                } else {
                    $this->addFilterComponent($component);
                }
            }
        }
        return $this;
    }

    public function addFilterComponent(?ComponentBase $component): self
    {
        if(!$component) {
            return $this;
        }
        if (!isset($this->filter_components)) {
            $this->filter_components = collect([]);
        }
        $this->filter_components->add($component);
        return $this;
    }
}
