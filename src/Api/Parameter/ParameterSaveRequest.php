<?php

namespace Rockapps\RkLaravel\Api\Parameter;

use Rockapps\RkLaravel\Api\RequestBase;
use Rockapps\RkLaravel\Constants\RkReactRedux;
use Rockapps\RkLaravel\Constants\RkReactRoutes;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Input;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Number;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Select;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\PageHeader;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\FormPage;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;
use Rockapps\RkLaravel\Models\Parameter;

/**
 * @bodyParam name string
 */
class ParameterSaveRequest extends RequestBase
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return Parameter::getRulesRequest();
    }

    public function getPage(): PageInterface
    {
        return (new FormPage($this->rules()))
            ->setPageHeader(PageHeader::create('Formulário de Parâmetro'))
            ->setFormCard(true)
            ->setForm('/parameters', Parameter::factory([], 1, [], false)->toArray(), RkReactRedux::PARAMETER)
            ->setOnSubmitGoTo(RkReactRoutes::PARAMETER)
            ->addComponents([
                Input::createString('key', 'Chave')->setDisabled(true),
                Input::createString('name', 'Nome')->setDisabled(true),
                Input::createString('group', 'Grupo'),
                Select::createSelectSimpleArray('type', Parameter::TYPES, 'Tipo'),
                Input::createString('value', 'Valor')->setShowIf('type',[Parameter::TYPE_STRING]),
                Number::createNumber('value_float', 6, 'Valor Float')->setShowIf('type',[Parameter::TYPE_FLOAT]),
                Select::createSelectBool('value_bool', 'Valor Bool')->setShowIf('type',[Parameter::TYPE_BOOL]),
                Number::createNumber('value_int', 0, 'Valor Inteiro')->setShowIf('type',[Parameter::TYPE_INT]),
                Number::createCurrency('value_currency', 'Valor Moeda')->setShowIf('type',[Parameter::TYPE_CURRENCY]),
                Input::createTextArea('description', 3,6,'Descrição')->setColsFullWidth(),
            ]);
    }
}
