<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Extra\Formula;

class FormulaOperation
{
    public string $operator;
    public array $values;

    public static function sum(array $values): self
    {
        $o = new self;
        $o->values = $values;
        $o->operator = '+';
        return $o;
    }

    public static function minus(array $values): self
    {
        $o = new self;
        $o->values = $values;
        $o->operator = '-';
        return $o;
    }

    public static function multiply(array $values): self
    {
        $o = new self;
        $o->values = $values;
        $o->operator = '*';
        return $o;
    }

    public static function divide(array $values): self
    {
        $o = new self;
        $o->values = $values;
        $o->operator = '/';
        return $o;
    }

    public function export(): array
    {
        return [
            'operator' => $this->operator,
            'values' => $this->values,
        ];
    }

}
