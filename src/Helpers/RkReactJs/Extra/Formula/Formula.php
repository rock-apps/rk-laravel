<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Extra\Formula;

use Rockapps\RkLaravel\Traits\WhenTrait;

class Formula
{
    use WhenTrait;

    public FormulaOperation $operation;
    public ?FormulaCondition $condition;

    public static function create(FormulaOperation $operation, FormulaCondition $condition = null): self
    {
        $f = new self;
        $f->operation = $operation;
        $f->condition = $condition;
        return $f;
    }

    public function export(): array
    {
        $export = $this->operation->export();

        if ($this->condition) {
            $export = array_merge($export, ['condition' => $this->condition->export()]);
        }

        return $export;
    }
}
