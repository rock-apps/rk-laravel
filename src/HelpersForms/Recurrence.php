<?php

namespace Rockapps\RkLaravel\HelpersForms;


use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Date;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Input;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Alert;

class Recurrence
{
    public static function FIELDS(): array
    {
        return [
            Input::createString('recurrence.recurrence_parent_id')->setHidden(true),

            Alert::create('Atenção','Não é possível criar recorrência para um elemento oriundo de outra recorrência.')
                ->setColsFullWidth()
                ->setShowIf('recurrence.recurrence_parent_id')
            ,

            Selects::recurrenceFrequence()
                ->setHideIf('recurrence.recurrence_parent_id', []),
            Selects::recurrenceByDay()
                ->setHideIf('recurrence.recurrence_parent_id', []),
            Selects::recurrenceByMonthDay()
                ->setHideIf('recurrence.recurrence_parent_id', []),
            Selects::recurrenceByMonth()
                ->setHideIf('recurrence.recurrence_parent_id', []),
            Selects::recurrenceLimitMode()
                ->setHideIf('recurrence.recurrence_parent_id', []),
            Input::createNumber('recurrence.count', 0, 'Repetições')
                ->setTooltip('Definir a quantidade de repetições')
                ->setShowIf('recurrence.limit_mode', ['Quantidade'])
                ->setHideIf('recurrence.recurrence_parent_id', []),
            Date::createDate('recurrence.until', 'Repertir Até')
                ->setTooltip('Data limite das repetições')
                ->setShowIf('recurrence.limit_mode', ['Até uma Data'])
                ->setHideIf('recurrence.recurrence_parent_id', []),
        ];
    }

}
