<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Pages;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\TableColumns;

trait HasTablePageTrait
{
    public TableColumns $tableColumns;

    public function addTableColumns(TableColumns $table_columns): self
    {
        $this->tableColumns = $table_columns;
        return $this;
    }

}