<?php

namespace Rockapps\RkLaravel\Api\Parameter;

use Rockapps\RkLaravel\Api\RequestBase;
use Rockapps\RkLaravel\Constants\RkReactRedux;
use Rockapps\RkLaravel\Constants\RkReactRoutes;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Input;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Number;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Button;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\PageHeader;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\IndexPage;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;

/**
 *
 * @queryParam name string Description or key
 */
class ParameterIndexRequest extends RequestBase
{
    public function authorize()
    {
        return true;
    }

    public function getPage(): PageInterface
    {
        return (new IndexPage($this->rules()))
            ->setPageHeader(PageHeader::create('Lista de Parâmetros','',[],[
                Button::createButtonLink("Editar Lista", RkReactRoutes::PARAMETER . "/0", "primary")
            ]))
            ->setFormCard(true)
            ->setForm('/parameters', [], RkReactRedux::PARAMETER)
            ->addComponents([
                Number::createInputId('id'),
                Input::createString('name', 'Nome'),
            ])
            ->addTable((new \Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Table())
                ->addColumnLink('Cód.', 'id', RkReactRoutes::PARAMETER, 'id')
                ->addColumnString('Nome', 'name')
                ->addColumnBool('Leitura', 'readonly')
                ->addColumnString('Key', 'key')
                ->addColumnString('Grupo', 'group')
                ->addColumnString('Tipo', 'type')
                ->addColumnString('Descrição', 'description')
                ->addColumnString('Valor', 'value')
                ->addColumnNumber('V. Float', 'value_float',6)
                ->addColumnBool('V. Bool', 'value_bool')
                ->addColumnNumber('V. Int', 'value_int',0)
                ->addColumnCurrency('V. Currency', 'value_currency')
            );
    }

    public function rules()
    {
        return [
            'name' => 'sometimes',
        ];
    }
}
