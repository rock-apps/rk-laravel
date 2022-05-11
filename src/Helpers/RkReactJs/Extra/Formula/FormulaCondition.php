<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Extra\Formula;

class FormulaCondition
{
    public string $field;
    public string $method;
    public array $values;

    public static function in($field, array $values): FormulaCondition
    {
        $f = new self;

        $f->field = $field;
        $f->values = $values;
        $f->method = 'in';
        return $f;
    }

    public function export(): array
    {
        return [
            'field' => $this->field,
            'method' => 'in',
            'values' => $this->values,
        ];
    }

}
