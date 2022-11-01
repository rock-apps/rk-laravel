<?php

namespace Rockapps\RkLaravel\Api\Assignee;

use Rockapps\RkLaravel\Api\RequestBase;
use Rockapps\RkLaravel\Constants\RkReactRedux;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Number;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\PageHeader;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Table;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\IndexPage;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;
use Rockapps\RkLaravel\HelpersForms\Selects;

/**
 * @queryParam id numeric
 * @queryParam assignee_type string
 * @queryParam assignee_id numeric
 * @queryParam object_type string
 * @queryParam object_id numeric
 * @queryParam can_read bool
 * @queryParam can_write bool
 */
class AssigneeIndexRequest extends RequestBase
{
    public function authorize()
    {
        return true;
    }

    public function getPage(): PageInterface
    {
        return (new IndexPage($this->rules()))
            ->setPageHeader(
                PageHeader::create("Lista de Atribuições", '', [], [
//                Button::createButtonLink("Novo Assignees", RkReactRoutes::ASSIGNEE . "/store", "primary", Icons::ASSIGNEE)
                ])
            )
            ->setFormCard(true)
            ->setForm("/assignees", [], RkReactRedux::ASSIGNEE)
            ->addComponents([
                Number::createInputId("id"),
                Selects::objects('object_type', 'Tipo de Objeto'),
                Number::createInputId("object_id", 'Código do Objeto'),
            ])->addTable(
                (new Table())
                    ->addColumnNumber('id', 'id', 0)
                    ->addColumnString('Tipo Atribuído', 'assignee_type')
                    ->addColumnNumber('Cód. Atribuido', 'assignee_id', 0)
                    ->addColumnString('Tipo de Objeto', 'object_type')
                    ->addColumnNumber('Cód. do Objeto', 'object_id', 0)
//                ->addColumnBool('can_read', 'Leitura')
//                ->addColumnBool('can_write', 'Escrita')
            );
    }

    public function rules()
    {
        return [
            'assignee_type' => 'nullable|string',
            'assignee_id' => 'nullable|numeric',
            'object_type' => 'nullable|string',
            'object_id' => 'nullable|numeric',
//            'can_read' => 'nullable|bool', Desativei pois estava com erro
//            'can_write' => 'nullable|bool',
            'medias_upload' => 'nullable|array',
        ];
    }
}
