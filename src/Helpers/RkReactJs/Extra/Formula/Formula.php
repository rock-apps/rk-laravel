<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Extra\Formula;

class Formula
{
    public FormulaOperation $operation;
    public FormulaCondition $condition;

    public static function create(FormulaOperation $operation, FormulaCondition $condition): self
    {
        $f = new self;
        $f->operation = $operation;
        $f->condition = $condition;
        return $f;
    }

    public function export(): array
    {
//        return $this->operation->export();
        return array_merge($this->operation->export(), ['condition' => $this->condition->export()]);
    }
}