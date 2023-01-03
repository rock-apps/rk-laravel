<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Modal;

trait ComponentHasModals
{
    /** @var Collection|ComponentBase[] $modals */
    public Collection $modals;

    public function addModal(Modal $modal):self
    {
        if (!isset($this->modals)) $this->modals = collect([]);
        $this->modals->add($modal);
        return $this;
    }

    public function addModals(array $modals):self
    {
        if (!isset($this->modals)) $this->modals = collect([]);
        foreach ($modals as $modal) {
            $this->addModal($modal);
        }
        return $this;
    }
}
