<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Exceptions\ResourceException;

trait ComponentHasStyleCondition
{
    private static array $CONDITION_TYPES = ['number', 'date', 'string'];
    private static array $CONDITION_OPERATORS = [
        '>',
        '>=',
        '=',
        '!=',
        '<',
        '<=',
        'exist',
        'missing',
        'in',
        'out',
        'contain',
        'notcontain',
        'between',
        'notbetween',
    ];
    private static array $CONDITION_ALLOWED_OPERATORS = [
        'date' => [
            '>',
            '>=',
            '=',
            '!=',
            '<',
            '<=',
            'exist',
            'missing',
            'in',
            'out',
            'contain',
            'notcontain',
            'between',
            'notbetween'
        ],
        'number' => ['>', '>=', '=', '!=', '<', '<=', 'exist', 'missing', 'in', 'out', 'between', 'notbetween'],
        'string' => ['=', '!=', 'exist', 'missing', 'in', 'out', 'contain', 'notcontain'],
    ];
    public ?Collection $styleConditions;

    public function addStyleCondition(
        $field,
        $operator,
        $type,
        $value = null,
        array $style = [],
        array $extra = []
    ): self {
        if (!in_array($operator, self::$CONDITION_OPERATORS, true)) {
            throw new ResourceException('Operador inválido. Permitido: ' . implode(',', self::$CONDITION_OPERATORS));
        }
        if (!in_array($type, self::$CONDITION_TYPES, true)) {
            throw new ResourceException('Tipo inválido. Permitido: ' . implode(',', self::$CONDITION_TYPES));
        }
        if (!isset($value) && in_array(
                $operator,
                ['>', '>=', '==', '===', '!=', '!==', '<', '<=', 'in', 'out', 'contain', 'notcontain']
            )) {
            throw new ResourceException('É necessário enviar o valor comparativo para esse tipo de operador');
        }
        if (!is_array($value) && in_array($operator, ['in', 'out', 'between', 'notbetween'])) {
            throw new ResourceException(
                'É necessário enviar o valor comparativo como array para esse tipo de operador'
            );
        }
        if (!in_array($operator, self::$CONDITION_ALLOWED_OPERATORS[$type], true)) {
            throw new ResourceException("Não é permitido utilizar o operador $operator para o tipo $type");
        }
        if (isset($value) && in_array($operator, ['exist', 'missing'])) {
            throw new ResourceException('Os operadores exist e missing não permitem envio de valor comparativo');
        }

        if (!isset($this->styleConditions)) {
            $this->styleConditions = collect([]);
        }
        $this->styleConditions->add(
            array_merge([
                'field' => $field,
                'operator' => $operator,
                'type' => $type,
                'value' => $value,
                'element' => 'component',
                'style' => $style,
            ], $extra)
        );

        $this->setKeyValue(self::styleConditions, $this->styleConditions->toArray());

        return $this;
    }


}
