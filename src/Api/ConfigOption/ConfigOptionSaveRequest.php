<?php

namespace Rockapps\RkLaravel\Api\ConfigOption;

use Rockapps\RkLaravel\Constants\RkReactRedux;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageBase;
use Rockapps\RkLaravel\Models\ConfigOption;
use Rockapps\RkLaravel\Api\RequestBase;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Input;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Switche;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Table;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\ListFormPage;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;

/**
 * @bodyParam key nullable|string|max:100
 * @bodyParam type nullable|string|max:190
 * @bodyParam name nullable|string|max:190
 * @bodyParam short_name nullable|string|max:190
 * @bodyParam description nullable
 * @bodyParam object_type nullable
 * @bodyParam active boolean|nullable
 * @bodyParam color nullable
 * @bodyParam back_color nullable
 * @bodyParam icon nullable
 * @bodyParam icon_family nullable
 * @bodyParam sequence nullable|numeric
 * @bodyParam parent_id nullable|numeric
 * @bodyParam image_id nullable|numeric
 * @bodyParam company_id nullable|numeric
 * @bodyParam tenant_id nullable|numeric
 * @bodyParam user_id nullable|numeric
 */
class ConfigOptionSaveRequest extends RequestBase
{
    public function authorize()
    {
        return true;
    }

    public function getPage(): PageInterface
    {
        return (new ListFormPage($this->rules()))
            ->setForm('/config-options', ConfigOption::factory([], 1, [], false)->toArray(), RkReactRedux::CONFIG_OPTIONS)
//            ->setMorph([
//                ['field' => 'relate_type', 'value' => '_class'],
//                ['field' => 'relate_id', 'value' => 'id'],
//            ])
            ->setFixParams([
                'type' => PageBase::getParams('type')
            ])
            ->addTable((new Table([]))
//            ->addColumnLink('Nome', 'name', RkReactRoutes::PRODUCT, 'id')
//                ->addColumnString('key', 'key')
//                ->addColumnString('type', 'type')
                ->addColumnString('Nome', 'name')
//                ->addColumnString('short_name', 'short_name')
                ->addColumnString('Descrição', 'description')
//                ->addColumnString('object_type', 'object_type')
                ->addColumnBool('Ativo', 'active')
//                ->addColumnString('system', 'system')
//                ->addColumnString('readonly', 'readonly')
//                ->addColumnString('color', 'color')
//                ->addColumnString('back_color', 'back_color')
//                ->addColumnString('icon', 'icon')
//                ->addColumnString('icon_family', 'icon_family')
//                ->addColumnString('sequence', 'sequence')
                ->addColumnDate('Última Atualização', 'updated_at', 'DD/MM/YY HH:mm')
                ->addActionButtons(1,1)
            )
            ->addComponents([
//                Input::createString('key', 'key'),
//                Input::createString('type', 'type'),
                Input::createString('name', 'Nome'),
//                Input::createString('short_name', 'short_name'),
                Input::createString('description', 'Descrição'),
//                Input::createString('object_type', 'object_type'),
//                Input::createString('system', 'system'),
//                Input::createString('readonly', 'readonly'),
                Input::createColorPicker('color', 'Cor'),
                Input::createColorPicker('back_color', 'Cor de Fundo'),
                Input::createString('icon', 'Ícone'),
                Switche::create('active', 'Ativo'),
//                Input::createString('icon_family', 'icon_family'),
//                Input::createString('sequence', 'sequence'),
            ]);
    }

    public function rules()
    {
        return [
            'key' => 'nullable',
            'type' => 'nullable',
            'name' => 'nullable',
            'short_name' => 'nullable',
            'description' => 'nullable',
            'object_type' => 'nullable',
            'active' => 'nullable',
            'color' => 'nullable',
            'back_color' => 'nullable',
            'icon' => 'nullable',
            'icon_family' => 'nullable',
            'sequence' => 'nullable',
            'parent_id' => 'nullable',
            'image_id' => 'nullable',
            'company_id' => 'nullable',
            'tenant_id' => 'nullable',
            'user_id' => 'nullable',
        ];
    }
}

