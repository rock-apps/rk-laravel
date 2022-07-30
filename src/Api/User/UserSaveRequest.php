<?php

namespace Rockapps\RkLaravel\Api\User;

use App\Constants\Constants;
use App\HelpersForms\Selects;
use App\Models\GoalResult;
use Rockapps\RkLaravel\Api\RequestBase;
use Rockapps\RkLaravel\Constants\RkReactRedux;
use Rockapps\RkLaravel\Constants\RkReactRoutes;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Date;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\File;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Input;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Select;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Switche;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Divider;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\FormPage;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;
use Rockapps\RkLaravel\Models\User;

/**
 * ###### REPLACE-SAVE-REQUEST-ANOTATION-START ######
 * @bodyParam admin_comments string
 * @bodyParam birth_date date
 * @bodyParam can_pay_with_balance bool
 * @bodyParam can_pay_with_bank bool
 * @bodyParam can_pay_with_boleto bool
 * @bodyParam can_pay_with_cash bool
 * @bodyParam can_pay_with_cc bool
 * @bodyParam can_pay_with_pix bool
 * @bodyParam description string
 * @bodyParam description_internal string
 * @bodyParam document string
 * @bodyParam education string
 * @bodyParam email string
 * @bodyParam gender string
 * @bodyParam handcap string
 * @bodyParam invitation_code string
 * @bodyParam invited_by numeric
 * @bodyParam is_support bool
 * @bodyParam last_access_at date
 * @bodyParam latitude numeric
 * @bodyParam longitude numeric
 * @bodyParam mobile string
 * @bodyParam name string
 * @bodyParam online_status string
 * @bodyParam password string
 * @bodyParam pgm_customer_id string
 * @bodyParam photo string
 * @bodyParam remember_token string
 * @bodyParam reputation numeric
 * @bodyParam show_online_status bool
 * @bodyParam signup_token string
 * @bodyParam suspended bool
 * @bodyParam telephone string
 * @bodyParam two_factor_token string
 * @bodyParam username string
 * @bodyParam verification_token string
 * @bodyParam verified bool
 * @bodyParam virtual_unit_balance numeric
 * @bodyParam medias_upload nullable
 * ###### REPLACE-SAVE-REQUEST-ANOTATION-END ######
 */
class UserSaveRequest extends RequestBase
{
    public function authorize()
    {
        return true;
    }

    public function getPage(): PageInterface
    {
        return (new FormPage($this->rules()))
//            ->setPageHeader(PageHeader::create("Formulário de Resultados Chave"))
//            ->setPageHeader()

            ->setFormCard(false)
            ->setForm("/users", User::factory([], 1, [], false)->toArray(), RkReactRedux::USER)
            ->setOnSubmitRefreshWithKey(RkReactRoutes::USER . '/::')
            ->addComponents([
                Input::createString('name', 'Nome'),
                Date::createDate('birth_date', 'Data de Nascimento')->setCols(8, 8, 8, 8),
                Input::createDocumentCPF('document')->setCols(8, 8, 8, 8),
                Input::createPhone('telephone', 'Telefone')->setCols(6, 6, 6, 6),
                Input::createPhone('mobile', 'Celular')->setCols(6, 6, 6, 6),
                Select::createSelectSimpleArray('gender', User::GENDERS, 'Gênero')->setCols(6, 6, 6, 6),
                Input::createString('email', 'E-mail')->setCols(7, 7, 7, 7),
                File::createFileSingleUrl('photo_upload', 'Foto')->setCols(6, 6, 6, 6),
                Switche::create('suspended', 'Suspenso')->setCols(5, 5, 5, 5),
                Divider::create('Definir Senha'),
                Input::createPassword('password', 'Senha')->setColsMedium(),
                Input::createPassword('password_confirm', 'Confirmação de Senha')->setColsMedium(),
            ]);
    }

    public function rules(): array
    {
        return [
            ###### REPLACE-SAVE-REQUEST-RULES-START ######
            'admin_comments' => 'nullable',
            'birth_date' => 'nullable|date',
            'can_pay_with_balance' => 'nullable|bool',
            'can_pay_with_bank' => 'nullable|bool',
            'can_pay_with_boleto' => 'nullable|bool',
            'can_pay_with_cash' => 'nullable|bool',
            'can_pay_with_cc' => 'nullable|bool',
            'can_pay_with_pix' => 'nullable|bool',
            'description' => 'nullable',
            'description_internal' => 'nullable',
            'document' => 'nullable',
            'education' => 'nullable',
            'email' => 'nullable',
            'gender' => 'nullable',
            'handcap' => 'nullable',
            'invitation_code' => 'nullable',
            'invited_by' => 'nullable|numeric',
            'is_support' => 'nullable|bool',
            'last_access_at' => 'nullable|date',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'mobile' => 'nullable',
            'name' => 'nullable',
            'online_status' => 'nullable',
            'password' => 'nullable',
            'pgm_customer_id' => 'nullable',
            'photo' => 'nullable',
            'remember_token' => 'nullable',
            'reputation' => 'nullable|numeric',
            'show_online_status' => 'nullable|bool',
            'signup_token' => 'nullable',
            'suspended' => 'nullable|bool',
            'telephone' => 'nullable',
            'two_factor_token' => 'nullable',
            'username' => 'nullable',
            'verification_token' => 'nullable',
            'verified' => 'nullable|bool',
            'virtual_unit_balance' => 'nullable|numeric',
            'medias_upload' => 'nullable|array',
            ###### REPLACE-SAVE-REQUEST-RULES-END ######
        ];
    }
}
