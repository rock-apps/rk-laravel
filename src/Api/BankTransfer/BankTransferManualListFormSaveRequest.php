<?php

namespace Rockapps\RkLaravel\Api\BankTransfer;

use Rockapps\RkLaravel\Api\RequestBase;
use Rockapps\RkLaravel\Constants\RkReactRedux;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Input;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Number;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Select;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Table;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\ListFormPage;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;
use Rockapps\RkLaravel\HelpersForms\Selects;
use Rockapps\RkLaravel\Models\BankTransfer;

class BankTransferManualListFormSaveRequest extends RequestBase
{
    public function getPage(): PageInterface
    {
        return (new ListFormPage($this->rules()))
            ->setForm('/bank-transfers', BankTransfer::factory([], 1, [], false)->toArray(), RkReactRedux::BANK_TRANSFER)
            ->setMorph([
                ['field' => 'transfered_type', 'value' => '_class'],
                ['field' => 'transfered_id', 'value' => 'id'],
                ['field' => 'transfered_type', 'value' => '_class'],
                ['field' => 'transfered', 'value' => 'id'],
            ])
            ->addTable((new Table([]))
//            ->addColumnLink('Nome', 'name', RkReactRoutes::PRODUCT, 'id')
                ->addColumnTag('Status', 'status_option')
                ->addColumnString('Tipo', 'type')
                ->addColumnString('Comentários', 'comments_operator')
                ->addColumnDate('Solicitado', 'created_at', 'DD/MM/YY HH:mm')
                ->addColumnDate('Última Atualização', 'updated_at', 'DD/MM/YY HH:mm')

                ->addActionButtons(1, 1))
            ->addComponents([
                Selects::bankTransferStatus(),
                Selects::bankTransferTypes(),
                Input::createString('comments_operator', 'Comentários Operador'),
                Number::createCurrency('value', 'Valor'),
            ]);
    }

}
