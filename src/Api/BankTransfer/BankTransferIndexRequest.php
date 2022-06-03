<?php

namespace Rockapps\RkLaravel\Api\BankTransfer;

use Rockapps\RkLaravel\Constants\Icons;
use Rockapps\RkLaravel\Constants\RkReactRedux;
use Rockapps\RkLaravel\Constants\RkReactRoutes;
use Rockapps\RkLaravel\Api\RequestBase;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Number;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Button;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\PageHeader;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Table;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\IndexPage;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;
use Rockapps\RkLaravel\HelpersForms\Selects;

/**
 * @queryParam owner_id string Owner ID
 * @queryParam owner_type string Owner Type
 */
class BankTransferIndexRequest extends RequestBase
{

    public function rules():array
    {
        return [
            'gateway' => 'nullable',
            'bank_account_id' => 'nullable',
            'transfered_id' => 'nullable',
            'transfered_type' => 'nullable',
            'type' => 'nullable',
            'status' => 'nullable',
//            'fee' => 'required|numeric|min:0',
//            'value' => 'required|numeric|min:0',
            'payment_id' => 'nullable',
        ];
    }


    public function getPage(): PageInterface
    {
        return (new IndexPage($this->rules()))
            ->setPageHeader(PageHeader::create("Lista de Transferências Bancárias","",[],[
//                Button::createButtonLink("Nova Transferência Pedido", RkReactRoutes::BANK_TRANSFER . "/store", "primary", Icons::BANK_TRANSFER)
            ]))
            ->setFormCard(true)
            ->setForm("/bank-transfers",[],RkReactRedux::BANK_TRANSFER)
            ->addComponents([
                Number::createInputId("id"),
//                Selects::usersBroders('broder_id'),
//                Selects::usersCustomers('customer_id'),
                Selects::users( "transfered_id", "Destinatário")->setColsSmall(),
            ])->addTable((new Table())
                ->addColumnLink("Cód.", "id", RkReactRoutes::BANK_TRANSFER, "id")
//                ->addColumnLink("Cliente", "customer.name", RkReactRoutes::CUSTOMER, "customer_id")
//                ->addColumnLink("Broder", "broder.name", RkReactRoutes::BRODER, "broder_id")
                ->addColumnNumber("Valor", "value")
//                ->addColumnString("Status", "status")
                ->addColumnTag("Status", "status_option")
                ->addColumnString("Comentários", "comments_operator")
                ->addColumnDate("Data Solicitada", "created_at", "DD/MM/YY HH:mm")
                ->addColumnDate("Última Atualização", "updated_at", "DD/MM/YY HH:mm")
            );
    }
}
