<?php

namespace Rockapps\RkLaravel\Api\System;

use Rockapps\RkLaravel\Api\RequestBase;
use Rockapps\RkLaravel\Constants\RkReactRedux;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Input;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Switche;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\PageHeader;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\FormPage;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageBase;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;
use Rockapps\RkLaravel\Models\Permission;
use Rockapps\RkLaravel\Models\Role;

/**
 * @bodyParam name string required
 * @bodyParam description string
 * @bodyParam display_name string
 * @bodyParam system  bool
 */
class RoleSaveRequest extends RequestBase
{
    public function authorize()
    {
        return true;
    }

    public function getPage(): PageInterface
    {
        $id = PageBase::getParams('id');
        $role = Role::find($id);

        return (new FormPage($this->rules()))
            ->setFormCard(false)
            ->setForm('/roles', [], RkReactRedux::ROLE)
            ->setPageHeader(PageHeader::create("Formulário de Papel"))
            ->setFormCard(true)
            ->addComponents([

                Input::createString('name', 'Código'),
                Input::createString('display_name', 'Nome'),
                Input::createString('description', 'Descrição')->setColsFullWidth(),
                Switche::create('system', 'Sistema')->setDisabled(true)->setColsFullWidth(),

                ...Permission::get()->map(function (Permission $permission) use ($role) {
                    return Switche::create('permissions.' . $permission->name, $permission->display_name)
                        ->setInitialValue($role->hasPermission($permission->name))
                        ->setExtra($permission->description)
                        ->setColsFullWidth();
                })
            ]);
    }

    public function rules()
    {
        return [
            'name' => 'required|string',
            'display_name' => 'nullable|string',
            'description' => 'nullable|string',
            'system' => 'nullable|boolean',
        ];
    }
}
