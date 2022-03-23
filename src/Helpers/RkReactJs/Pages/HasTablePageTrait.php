<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Pages;

use Rockapps\RkLaravel\Helpers\RkReactJs\TableColumns;

trait HasTablePageTrait
{
    public TableColumns $tableColumns;
    public array $tableProps = [];

    public function addTableColumns(TableColumns $table_columns, array $table_props = []): self
    {
        $this->tableProps = $table_props;
        $this->tableColumns = $table_columns;
        return $this;
    }

}