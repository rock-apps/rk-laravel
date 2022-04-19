<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Pages;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentBase;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Modal;

trait HasModalsPageTrait
{
    /** @var Collection|ComponentBase[] $modals */
    public Collection $modals;

    public function addModal(Modal $modal)
    {
        if (!isset($this->modals)) $this->modals = collect([]);
        $this->modals->add($modal);
        return $this;
    }

    public function addModals(array $modals)
    {
        if (!isset($this->modals)) $this->modals = collect([]);
        foreach ($modals as $modal) {
            $this->addModal($modal);
        }
        return $this;
    }
}
