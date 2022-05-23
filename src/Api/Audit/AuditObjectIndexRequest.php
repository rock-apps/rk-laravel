<?php

namespace Rockapps\RkLaravel\Api\Audit;

use Rockapps\RkLaravel\Constants\RkReactRedux;
use Rockapps\RkLaravel\Api\RequestBase;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Number;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Table;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\IndexPage;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;

/**
 * @queryParam id numeric
 * @queryParam user_type string
 * @queryParam user_id numeric
 * @queryParam event string
 * @queryParam auditable_type string
 * @queryParam auditable_id numeric
 * @queryParam old_values string
 * @queryParam new_values string
 * @queryParam url string
 * @queryParam ip_address string
 * @queryParam user_agent string
 * @queryParam tags string
 *
 */
class AuditObjectIndexRequest extends RequestBase
{
    public function authorize(): bool
    {
        return true;
    }

    public function getPage(): PageInterface
    {
        return (new IndexPage($this->rules()))
//            ->setPageHeader(PageHeader::create("Lista de Trilhas de Auditoria"))
            ->setFormCard(false)
            ->setForm("/audits", [], RkReactRedux::AUDIT)
//            ->addButton(Button::createButtonLink("Novo Audits", RkReactRoutes::AUDIT . "/store", "primary", Icons::AUDIT))
            ->setMorph([
                ['field' => 'auditable_type', 'value' => '_class'],
                ['field' => 'auditable_id', 'value' => 'id'],
                ['field' => 'auditable', 'value' => 'id'],
            ])
            ->addComponents([
                Number::createInputId("id"),
            ])->addTable((new Table())
                ->addColumnNumber('id', 'id', 0)
//                ->addColumnString( 'user_type','user_type')
                ->addColumnString( 'Usuário','user.name')
                ->addColumnString( 'Evento','event')
                ->addColumnString( 'Tipo de Objeto','auditable_type')
                ->addColumnString( 'Cód. Objeto', 'auditable_id')
                ->addColumnHtml( 'Valores Antigos','old_values_html')
                ->addColumnHtml( 'Valores Atuais','new_values_html')
//                ->addColumnString( 'Url','url')
//                ->addColumnString( 'IP','ip_address')
//                ->addColumnString('user_agent', 'user_agent')
//                ->addColumnString('tags', 'tags')
                ->addColumnDate("Atualização", "updated_at", "DD/MM/YY HH:mm")
            );
    }

    public function rules(): array
    {
        return [
            'user_type' => 'nullable|string',
            'user_id' => 'nullable|numeric',
            'event' => 'nullable|string',
            'auditable_type' => 'nullable|string',
            'auditable_id' => 'nullable|numeric',
            'old_values' => 'nullable|string',
            'new_values' => 'nullable|string',
            'url' => 'nullable|string',
            'ip_address' => 'nullable|string',
            'user_agent' => 'nullable|string',
            'tags' => 'nullable|string',
            'medias_upload' => 'nullable|array',
        ];
    }
}
