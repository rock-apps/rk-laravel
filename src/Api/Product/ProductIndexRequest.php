<?php

namespace Rockapps\RkLaravel\Api\Product;

use Rockapps\RkLaravel\Api\RequestBase;
use Rockapps\RkLaravel\Constants\RkReactRoutes;
use Rockapps\RkLaravel\Helpers\RkReactJs\FormData;
use Rockapps\RkLaravel\Helpers\RkReactJs\TableColumns;

/**
 * @queryParam is_active integer
 * @queryParam apple bool
 * @queryParam google bool
 */
class ProductIndexRequest extends RequestBase
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'is_active' => 'nullable|bool',
            'apple' => 'nullable|bool',
            'google' => 'nullable|bool',
        ];
    }

    public function getPage() :PageInterface
    {
        return (new FormData($this->rules()))
            ->addInputString('id')
            ->setCols('id', 24, 24, 6, 4)
            ->setLabel('id', 'Código')
            ->addInputString('name')
            ->setCols('name', 24, 24, 6, 5)
            ->setLabel('name', 'Nome')
            ->toArray();
    }

    public function tableColumns()
    {
        return (new TableColumns())
            ->addColumnLink('Nome', 'name', RkReactRoutes::PRODUCT, 'id')
            ->addColumnNumber('Valor', 'unit_value', '2', 'R$ ')
            ->addColumnBool('Ativo', 'active')
            ->addColumnDate('Última Atualização', 'updated_at', 'DD/MM/YY HH:mm')
            ->toArray();
    }
}
