<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Pages;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Table;

trait HasTablePageTrait
{
    public Table $table;

    public function addTable(Table $table): self
    {
        $this->table = $table;
        return $this;
    }

}
