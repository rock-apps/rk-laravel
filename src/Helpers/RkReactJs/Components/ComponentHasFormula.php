<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components;

trait ComponentHasFormula
{
    public static function buildCondition($field, array $values): array
    {
        return [
            'field' => $field,
            'values' => $values,
        ];
    }

    public function setFormula($formula, array $condition = []): self
    {
        return $this->setKeyValue(self::rkReactJsFormula, array_merge($formula, $condition));
    }

    public function setFormulas(array $formulas): self
    {
        return $this->setKeyValue(self::rkReactJsFormula, $formulas);
    }

    public static function buildFormula(array $formula, $condition): array
    {
        return array_merge($formula, ['condition' => $condition]);
    }

    public static function sumChild_NAO_IMPLEMENTADO($propname_to_sum): array
    {
        return [
            'propToSum' => $propname_to_sum,
            'operator' => 'childsum'
        ];
    }

    public static function sumIf_NAO_IMPLEMENTADO($propname_to_sum, $prop_compare, array $values): array
    {
        return [
            'propToSum' => $propname_to_sum,
            'operator' => 'sumif',
            'propToCompare' => $prop_compare,
            'values' => $values
        ];
    }

    public static function sum(array $values): array
    {
        return [
            'values' => $values,
            'operator' => '+',
        ];
    }


    public static function minus(array $values): array
    {
        return [
            'values' => $values,
            'operator' => '-',
        ];
    }

    public static function multiply(array $values): array
    {
        return [
            'values' => $values,
            'operator' => '*',
        ];
    }

    public static function divide(array $values): array
    {
        return [
            'values' => $values,
            'operator' => '/',
        ];
    }
}
