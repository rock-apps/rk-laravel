<?php

namespace Rockapps\RkLaravel\Api\User;

use Rockapps\RkLaravel\Api\RequestBase;
use Rockapps\RkLaravel\Constants\Icons;
use Rockapps\RkLaravel\Constants\RkReactRedux;
use Rockapps\RkLaravel\Constants\RkReactRoutes;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Input;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Number;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Button;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\PageHeader;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\IndexPage;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;

/**
 * ###### REPLACE-INDEX-REQUEST-ANOTATION-START ######
 * @queryParam admin_comments string
 * @queryParam birth_date date
 * @queryParam can_pay_with_balance bool
 * @queryParam can_pay_with_bank bool
 * @queryParam can_pay_with_boleto bool
 * @queryParam can_pay_with_cash bool
 * @queryParam can_pay_with_cc bool
 * @queryParam can_pay_with_pix bool
 * @queryParam description string
 * @queryParam description_internal string
 * @queryParam document string
 * @queryParam education string
 * @queryParam email string
 * @queryParam gender string
 * @queryParam handcap string
 * @queryParam id numeric
 * @queryParam invitation_code string
 * @queryParam invited_by numeric
 * @queryParam is_support bool
 * @queryParam last_access_at date
 * @queryParam latitude numeric
 * @queryParam longitude numeric
 * @queryParam mobile string
 * @queryParam name string
 * @queryParam online_status string
 * @queryParam password string
 * @queryParam pgm_customer_id string
 * @queryParam photo string
 * @queryParam remember_token string
 * @queryParam reputation numeric
 * @queryParam show_online_status bool
 * @queryParam signup_token string
 * @queryParam suspended bool
 * @queryParam telephone string
 * @queryParam two_factor_token string
 * @queryParam username string
 * @queryParam verification_token string
 * @queryParam verified bool
 * @queryParam virtual_unit_balance numeric
 * ###### REPLACE-INDEX-REQUEST-ANOTATION-END ######
 */
class UserIndexRequest extends RequestBase
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'roles' => 'sometimes',
            'email' => 'sometimes',
            'document' => 'sometimes',
            'telephone' => 'sometimes',
            'name' => 'sometimes',
        ];
    }

    public function getPage(): PageInterface
    {
        return (new IndexPage($this->rules()))
            ->setPageHeader(
                PageHeader::create("Lista de Usuários", '', [], [
                    Button::createButtonLink("Novo Usuráio", RkReactRoutes::USER . "/store", "primary", Icons::POST)
                ])
            )
            ->setFormCard(true)
            ->setForm('/users', [], RkReactRedux::USER)
            ->addComponents([
                Number::createInputId('id'),
                Input::createString('name', 'Nome'),
                Input::createString('email', 'Email'),
                Input::createString('document', 'Docmento'),
            ])
            ->addTable(
                (new \Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Table())
//                ->addColumnString('Subtítulo', 'heading')
                    ->addColumnLink('Cód.', 'id', RkReactRoutes::USER, 'id')
                    ->addColumnLink('Nome', 'name', RkReactRoutes::USER, 'id')
                    ->addColumnString('Email', 'email', 150)
                    ->addColumnDocument('Documento', 'document', 150)
                    ->addColumnDate('Data Cadastro', 'created_at', 'DD/MM/YY HH:mm', 150)
            );
    }
}
