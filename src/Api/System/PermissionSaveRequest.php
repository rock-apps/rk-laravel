<?php

namespace Rockapps\RkLaravel\Api\System;

use Rockapps\RkLaravel\Constants\RkReactRedux;
use Rockapps\RkLaravel\Api\RequestBase;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Input;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Select;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Switche;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\PageHeader;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Table;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\FormPage;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\ListFormPage;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;
use Rockapps\RkLaravel\Models\Address;
use Rockapps\RkLaravel\Models\Permission;

/**
 * @bodyParam name string required
 * @bodyParam description string
 * @bodyParam display_name string
 * @bodyParam system  bool
 */
class PermissionSaveRequest extends RequestBase
{
    public function authorize()
    {
        return true;
    }

    public function getPage(): PageInterface
    {
        return (new FormPage($this->rules()))
            ->setFormCard(false)
            ->setForm('/permissions', [], RkReactRedux::PERMISSION)
            ->setFormCard(true)
            ->setPageHeader(PageHeader::create("Formulário de Permissão"))
            ->addComponents([

                Input::createString('name','Código'),// => 'required|string',
                Input::createString('display_name','Nome'),// => 'nullable|string',
                Input::createString('description','Descrição')->setColsFullWidth(),// => 'nullable|string',
                Switche::create('system','Sistema')->setDisabled(true),// => 'nullable|boolean',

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
