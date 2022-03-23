<?php

namespace Rockapps\RkLaravel\Api\Parameter;

use App\Constants\Icons;
use Rockapps\RkLaravel\Api\RequestBase;
use Rockapps\RkLaravel\Constants\RkReactRoutes;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormComponent;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\WebComponent;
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
            ->setPageHeader('Lista de Parâmetros')
            ->setFormCard(true)
            ->setForm('/parameters', [], 'parameters_index')
//            ->addButton(WebComponent::createButton('Novo Parâmetro', RkReactRoutes::PARAMETER . '/store', 'primary', Icons::PARAMETER))
//            ->addComponent(FormComponent::createInputId('id'))
            ->addComponent(FormComponent::createInputString('name', 'Nome'))
//            ->addComponent(FormComponent::createInputSelectBool('active', 'Ativo'))
            ->addTableColumns((new \Rockapps\RkLaravel\Helpers\RkReactJs\Components\TableColumns())
//                ->addColumnLink('Nome', 'name', RkReactRoutes::PARAMETER, 'id')
                ->addColumnString('Cód', 'id')
                ->addColumnString('Tipo', 'type')
                ->addColumnString('Nome', 'name')
                ->addColumnBool('Somente Leitura', 'readonly')
                ->addColumnString('Grupo', 'group')
                ->addColumnString('Valor STR', 'value')
                ->addColumnNumber('Valor FLOAT', 'value_float',4)
                ->addColumnBool('Valor BOOL', 'value_bool')
                ->addColumnCurrency('Valor $$', 'value_currency')
                ->addColumnNumber('Valor INT', 'value_int')
                ->addColumnString('Descrição', 'description')
            );
    }

    public function rules()
    {
        return [
            'name' => 'sometimes',
        ];
    }
}
