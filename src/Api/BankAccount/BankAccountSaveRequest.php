<?php

namespace Rockapps\RkLaravel\Api\BankAccount;

use Rockapps\RkLaravel\Constants\RkReactRedux;
use Rockapps\RkLaravel\Api\RequestBase;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Input;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Select;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Table;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\ListFormPage;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;
use Rockapps\RkLaravel\Models\BankAccount;


/**
 * @bodyParam bank_code string required Código bancário ex 341
 * @bodyParam agencia string required Número da agência
 * @bodyParam agencia_dv string Dígito verificador da agência
 * @bodyParam conta string required Número da conta
 * @bodyParam conta_dv string Dígito verificador da conta
 * @bodyParam document_number integer required Número do documento CPF ou CNPJ
 * @bodyParam legal_name string required Nome da Pessoa Fìsica ou razão social do PJ
 * @bodyParam type string required Tipo de Conta
 * @bodyParam pix_key string Código PIX
 * @bodyParam owner_id integer
 * @bodyParam owner_type string
 *
 */
class BankAccountSaveRequest extends RequestBase
{
    public function messages():array
    {
        return [
            'type.required' => 'O campo Tipo de Conta é obrigatório.',
        ];
    }

    public function rules():array
    {
        if (in_array($this->get('type'), [
            BankAccount::TYPE_CONTA_CORRENTE,
            BankAccount::TYPE_CONTA_POUPANCA,
            BankAccount::TYPE_CONTA_CORRENTE_CONJUNTA,
            BankAccount::TYPE_CONTA_POUPANCA_CONJUNTA
        ], true)) {
            return [
                'type' => 'required',
                'bank_code' => 'required',
                'agencia' => 'required',
                'conta' => 'required',
                'document_number' => 'required',
                'legal_name' => 'required|string|max:30'
            ];
        }

        if ($this->get('type') === BankAccount::TYPE_PIX) {
            return [
                'type' => 'required',
                'pix_key' => 'required'
            ];
        }

        throw new ResourceException('Tipo de conta inválido' . $this->get('type'));

    }

    public function getPage(): PageInterface
    {
        return (new ListFormPage($this->rules()))
            ->setFormCard(false)
            ->setForm('/bank-accounts', BankAccount::factory([], 1, [], false)->toArray(), RkReactRedux::BANK_ACCOUNT)
            ->addTable((new Table([]))
//            ->addColumnLink('Nome', 'name', RkReactRoutes::PRODUCT, 'id')
                ->addColumnString('Tipo', 'type_name')
                ->addColumnString('Dados', 'complete')
                ->addColumnString('Favorecido', 'legal_name')
                ->addColumnDocument('Documento', 'document_number')
                ->addColumnDate('Última Atualização', 'updated_at', 'DD/MM/YY HH:mm')
                ->addActionButtons(true,false)
            )

            ->setFixParams(['gateway' => BankAccount::GATEWAY_MANUAL])
            ->setMorph([
                ['field' => 'owner_type', 'value' => '_class'],
                ['field' => 'owner_id', 'value' => 'id']
            ])
            ->addComponents([
                Select::createSelect('type', collect(BankAccount::TYPES)->map(function ($v) {
                    return Select::buildOption($v, BankAccount::TYPES_NAME[$v]);
                }), 'Tipo')->setColsMedium(),
                Select::createSelectBankNumber('bank_code', 'Banco')->setColsMedium()->setHideIf('type', [BankAccount::TYPE_PIX]),
                Input::createString('legal_name', 'Favorecido')->setColsMedium()->setHideIf('type', [BankAccount::TYPE_PIX]),
                Input::createDocument('document_number')->setColsMedium()->setHideIf('type', [BankAccount::TYPE_PIX]),
                Input::createString('agencia', 'Agência')->setColsExtraSmall()->setHideIf('type', [BankAccount::TYPE_PIX]),
                Input::createString('agencia_dv', 'Dígito')->setColsExtraSmall()->setHideIf('type', [BankAccount::TYPE_PIX]),
                Input::createString('conta', 'Conta')->setColsExtraSmall()->setHideIf('type', [BankAccount::TYPE_PIX]),
                Input::createString('conta_dv', 'Dígito')->setColsExtraSmall()->setHideIf('type', [BankAccount::TYPE_PIX]),
                Input::createString('pix_key', 'Código PIX')->setColsSmall()->setShowIf('type', [BankAccount::TYPE_PIX]),
            ]);
    }
}
