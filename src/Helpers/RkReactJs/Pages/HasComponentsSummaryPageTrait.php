<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Pages;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentBase;

trait HasComponentsSummaryPageTrait
{
    /** @var Collection|ComponentBase[] $componentsSummary */
    public Collection $componentsSummary;

    public function addComponentSummary(ComponentBase $component): self
    {
        if (!isset($this->componentsSummary)) $this->componentsSummary = collect([]);
        $this->componentsSummary->add($component);
        return $this;
    }

    public function addComponentsSummary(array $components): self
    {
        if (!isset($this->componentsSummary)) $this->componentsSummary = collect([]);
        foreach ($components as $component) {
            if ($component) {
                $this->addComponentSummary($component);
            }
        }
        return $this;
    }
}
