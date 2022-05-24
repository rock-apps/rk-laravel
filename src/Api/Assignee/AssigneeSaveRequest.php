<?php

namespace Rockapps\RkLaravel\Api\Assignee;

use Rockapps\RkLaravel\Api\RequestBase;
use Rockapps\RkLaravel\Constants\RkReactRedux;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Table;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\ListFormPage;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;
use Rockapps\RkLaravel\Models\Assignee;

/**
 * @bodyParam assignee_type string
 * @bodyParam assignee_id numeric
 * @bodyParam object_type string
 * @bodyParam object_id numeric
 * @bodyParam can_read bool
 * @bodyParam can_write bool
 * @bodyParam medias_upload nullable
 *
 */
class AssigneeSaveRequest extends RequestBase
{

    public function getPage(): PageInterface
    {
        return (new ListFormPage($this->rules()))
//            ->setPageHeader("Formulário de Assignees")
            ->setFormCard(false)
            ->setMorph([
                ['field' => 'object_type', 'value' => '_class'],
                ['field' => 'object_id', 'value' => 'id'],
                ['field' => 'object', 'value' => 'id'],
            ])
            ->setForm("/assignees", Assignee::factory([], 1, [], false)->toArray(), RkReactRedux::ASSIGNEE)
            ->setFixParams([
                'can_read' => true,
                'can_write' => true,
            ])
            ->addTable((new Table([]))
                ->addColumnString('Tipo', 'assignee_type_name')
                ->addColumnString('Atribuído', 'assignee.name')
                ->addActionButtons(1, 0)
//                ->addColumnBool('Pode Ler', 'can_read')
//                ->addColumnBool('Pode Escrever', 'can_write')
            )
            ->addComponents([
//                Selects::assigneeTypes('assignee_type', 'Tipo'),
//                Selects::usersEmployees('assignee_user_id')->setShowIf('assignee_type', [User::class])->setStoreOnField('assignee_id'),
//                Selects::teams('assignee_team_id')->setShowIf('assignee_type', [Team::class])->setStoreOnField('assignee_id'),
//                Switche::create('can_read', 'Pode Ler')->setInitialValue(true)->setColsSmall(),
//                Switche::create('can_write', 'Pode Escrever')->setInitialValue(true)->setColsSmall(),
            ]);
    }

}

