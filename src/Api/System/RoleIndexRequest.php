<?php

namespace Rockapps\RkLaravel\Api\System;

use App\Constants\Icons;
use App\Constants\RkReactRedux;
use App\Constants\RkReactRoutes;
use Rockapps\RkLaravel\Api\RequestBase;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Number;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Button;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\PageHeader;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Table;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\IndexPage;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;

/**
 * @queryParam name
 * @queryParam description
 * @queryParam system
 */
class RoleIndexRequest extends RequestBase
{
    public function authorize()
    {
        return true;
    }

    public function getPage(): PageInterface
    {
        return (new IndexPage($this->rules()))
            ->setPageHeader(
                PageHeader::create("Lista de Papéis", "", [], [
                    Button::createButtonLink("Novo Papel", RkReactRoutes::ROLES . "/store", "primary", Icons::ROLE)
                ])
            )
            ->setFormCard(true)
            ->setForm("/roles", [], RkReactRedux::ROLE)
            ->addComponent(Number::createInputId('id'))
            ->addTable(
                (new Table())
                    ->setOnClickLink(RkReactRoutes::ROLES, "id")
                    ->addColumnLink("ID", "id", RkReactRoutes::ROLES, "id")
                    ->addColumnString('Código','name')
                    ->addColumnBool('Sistema','system',false,null,'Não é permitido alterar papéis do sistema')
                    ->addColumnString('Nome Detalhado','display_name')
                    ->addColumnString('Descrição','description')
//            'permissions' => $role->perms->each(function(Permission $permission){
//        return $permission->transform(PermissionTransformer::class);
//    }),
            );
    }

    public function rules()
    {
        return [
            'system' => 'sometimes|bool',
            'name' => 'sometimes|bool',
            'description' => 'sometimes|bool',
        ];
    }
}
