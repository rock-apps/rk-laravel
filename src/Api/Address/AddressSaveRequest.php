<?php

namespace Rockapps\RkLaravel\Api\Address;

use Rockapps\RkLaravel\Api\RequestBase;
use Rockapps\RkLaravel\Constants\RkReactRedux;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Input;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Select;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Table;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\ListFormPage;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;
use Rockapps\RkLaravel\Models\Address;


/**
 * @bodyParam name string
 * @bodyParam street string required
 * @bodyParam number string required
 * @bodyParam complement string
 * @bodyParam district string required
 * @bodyParam zipcode string required
 * @bodyParam city string required
 * @bodyParam state string required
 * @bodyParam country string required
 * @bodyParam lat string
 * @bodyParam lng string
 * @bodyParam default bool
 * @bodyParam related_id bool Somente admins podem definir
 * @bodyParam related_type bool Somente admins podem definir
 *
 */
class AddressSaveRequest extends RequestBase
{
    public function rules():array
    {
        return [
            'name' => 'sometimes',
            'street' => 'required',
            'number' => 'required',
            'complement' => 'sometimes',
            'district' => 'required',
            'zipcode' => 'required',
            'city' => 'required',
            'state' => 'required',
            'country' => 'required',
            'default' => 'nullable|bool',
            'lat' => 'sometimes',
            'lng' => 'sometimes',
            'related_id' => 'sometimes',
            'related_type' => 'sometimes',
        ];
    }

    public function getPage(): PageInterface
    {
        return (new ListFormPage($this->rules()))
            ->setForm('/addresses', Address::factory([], 1, [], false)->toArray(), RkReactRedux::ADDRESS)
            ->setMorph([
                ['field' => 'relate_type', 'value' => '_class'],
                ['field' => 'relate_id', 'value' => 'id'],
                ['field' => 'related_type', 'value' => '_class'],
                ['field' => 'related_id', 'value' => 'id'],
            ])
            ->addTable((new Table([]))
//            ->addColumnLink('Nome', 'name', RkReactRoutes::PRODUCT, 'id')
                ->addColumnString('Rua', 'street')
                ->addColumnString('Número', 'number')
                ->addColumnString('Complemento', 'complement')
                ->addColumnString('Bairro', 'district')
                ->addColumnString('Estado', 'state')
                ->addColumnDate('Última Atualização', 'updated_at', 'DD/MM/YY HH:mm')
                ->addActionButtons(1, 1))
            ->addComponents([
                Input::createString('name', 'Nome'),
                Input::createZipCode('zipcode'),
                Input::createString('street', 'Rua'),
                Input::createString('number', 'Número'),
                Input::createString('complement', 'Complemento'),
                Input::createString('district', 'Bairro'),
                Input::createString('city', 'Cidade'),
                Select::createSelectStateBR('state', 'Estado'),
                Select::createSelectCountries('country', 'País')->setInitialValue('Brasil')
            ]);
    }

}
