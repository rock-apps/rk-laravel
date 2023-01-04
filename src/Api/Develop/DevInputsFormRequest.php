<?php

namespace Rockapps\RkLaravel\Api\Develop;


use Rockapps\RkLaravel\Api\ConfigOption\ConfigOptionSaveRequest;
use Rockapps\RkLaravel\Api\RequestBase;
use Rockapps\RkLaravel\Constants\Constants;
use Rockapps\RkLaravel\Constants\Icons;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Checkbox;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Date;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Html;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Input;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Number;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Radio;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Select;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Switche;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\TreeSelect;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Button;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Divider;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Modal;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Typography;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\FormPage;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;


class DevInputsFormRequest extends RequestBase
{
    public function getPage(): PageInterface
    {
        $a[] = TreeSelect::buildOption('a', 'Título A', [
            TreeSelect::buildOption('a1', 'Título A.1', [
                TreeSelect::buildOption('a11', 'Título A.1.1'),
                TreeSelect::buildOption('a12', 'Título A.1.2',[],true),
                TreeSelect::buildOption('a13', 'Título A.1.3'),
            ]),
            TreeSelect::buildOption('a2', 'Título A.2', [
                TreeSelect::buildOption('a21', 'Título A.2.1'),
                TreeSelect::buildOption('a22', 'Título A.2.2'),
            ]),
        ]);
        $a[] = TreeSelect::buildOption('b', 'Título B', [
            TreeSelect::buildOption('b1', 'Título B.1', [
                TreeSelect::buildOption('b11', 'Título B.1.1'),
                TreeSelect::buildOption('b12', 'Título B.1.2'),
                TreeSelect::buildOption('b13', 'Título B.1.3'),
            ]),
            TreeSelect::buildOption('b2', 'Título B.2', [
                TreeSelect::buildOption('b21', 'Título B.2.1',[],true),
                TreeSelect::buildOption('b22', 'Título B.2.2'),
            ]),
        ]);
        return (new FormPage($this->rules()))
            ->setForm('/', [], 'dev')
            ->addComponent(TreeSelect::create('tree_select', 'Tree Select', $a))
            ->addComponent(Input::createGoogleAddressAutoComplete('goole_address', 'Google Address Autocomplete'))
            ->addComponent(Divider::create('Grid / Colunas'))
            ->addComponent(Divider::create('Grid / Colunas'))
            ->addComponent(Input::createString('id0', 'setColsTiny')->setDisabled(true)->setColsTiny())
            ->addComponent(Input::createString('id1', 'setColsExtraSmall')->setDisabled(true)->setColsExtraSmall())
            ->addComponent(Input::createString('id2', 'setColsSmall')->setDisabled(true)->setColsSmall())
            ->addComponent(Input::createString('id3', 'setColsMediumSmall')->setDisabled(true)->setColsMediumSmall())
            ->addComponent(Input::createString('id4', 'setColsMedium')->setDisabled(true)->setColsMedium())
            ->addComponent(Input::createString('id5', 'setColsMediumLarge')->setDisabled(true)->setColsMediumLarge())
            ->addComponent(Input::createString('id6', 'setColsLarge')->setDisabled(true)->setColsLarge())
            ->addComponent(Input::createString('id7', 'setColsFullWidth')->setDisabled(true))
            ->addComponent(Divider::create('Customização'))
            ->addComponent(
                Input::createString('string1')->setPrefix('Prefixo')->setSuffix('Sufixo')->setAllowClear(
                    true
                )->setShowCount(true)->setTooltip('Texto Tooltip')->setPlaceholder('placeholder do nome')->setExtra(
                    'Conteúdo extra'
                )
            )
            ->addComponent(Input::createTextArea('textarea')->setShowCount(true)->setExtra('Conteúdo extra'))
            ->addComponent(Divider::create('Documentos'))
            ->addComponent(Input::createDocument('document'))
            ->addComponent(Input::createDocumentCPF('cpf'))
            ->addComponent(Input::createDocumentCNPJ('cnpj'))
            ->addComponent(Divider::create('Numéricos'))
            ->addComponent(Number::createNumber('integer', 0, 'Inteiro'))
            ->addComponent(Number::createNumber('float', 3, 'Float'))
            ->addComponent(Number::createCurrency('currency', 'Moeda'))
//          ->$this->addComponent(FormComponent::createddInputPerc('percent',1, 'Percentual'))
            ->addComponent(Divider::create('Selects'))

            ->addComponent(
                Select::createSelectAction('co_id', '/config-options', 'name', [], 'Selec Com Modal e Customização')
                    ->setChildComponents([
                        Button::createButtonLink('Link', '/dashboard')
                            ->customize('Dashboard', 'link', Icons::USER)
                            ->setColsMedium(),
                        Button::createButtonOpenModal('modal_create_calendar_event', 'Modal')
                            ->customize('Modal Request', 'link', Icons::USER)
                            ->setColsMedium(),
                        Button::createButtonOpenModal('modal_basico', 'Modal')
                            ->customize('Modal Básico', 'link', Icons::USER)
                            ->setColsMedium(),
                    ])->addModals([
                        Modal::createRequest(ConfigOptionSaveRequest::class, [
                            'title' => 'Nova Opção',
                            'footer'=>false,
                        ], 'modal_create_calendar_event'),
                        Modal::create([
                            Typography::createText('Modal simples')
                        ],[],'modal_basico')
                    ])->setColsFullWidth())
            ->addComponent(Select::createSelectBool('select_bool', 'Select Bool'))
            ->addComponent(
                Select::createSelectAction(
                    'select_action',
                    '/products',
                    '_custom_name',
                    ['roles' => Constants::ROLE_ADMIN],
                    'Select Action'
                )
            )
            ->addComponent(
                Select::createSelectActionMultiple(
                    'select_action_multiple',
                    '/products',
                    '_custom_name',
                    ['roles' => Constants::ROLE_ADMIN],
                    'Select Action Multiple'
                )
            )
            ->addComponent(
                Select::createSelect(
                    'select',
                    collect(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'])->map(function ($value) {
                        return Select::buildOption(
                            $value,
                            'Tipo ' . $value,
                            (bool)rand(0, 1),
                            (bool)rand(0, 1) ?? 'ant-tag'
                        );
                    }),
                    'Select'
                )
            )
            ->addComponent(Select::createSelectSimpleArray('select_simple_array', ['T', 'K'], 'Select Simple Array'))
            ->addComponent(
                Radio::createRadio(
                    'radio',
                    collect(['Tipo1', 'Tipo2'])->map(function ($value) {
                        return Radio::buildOption($value, $value);
                    })->toArray(),
                    'Radio'
                )
            )
            ->addComponent(Divider::create('Datas'))
            ->addComponent(Date::createDate('date', 'Date '))
            ->addComponent(Date::createDateRange('date_range', 'Date Range'))
            ->addComponent(Date::createDateTime('datetime', 'Date Time'))
            ->addComponent(Date::createDateTimeRange('datetime_range', 'Date Time Range'))
            ->addComponent(Divider::create('Pessoais'))
            ->addComponent(Input::createPassword('password1')->setLabel('password1', 'Password'))
            ->addComponent(Input::createPhone('telephone', 'Telefone'))
            ->addComponent(Input::createZipCode('zipcode'))
            ->addComponent(Divider::create('Outros'))
            ->addComponent(
                Checkbox::create('checkbox1', 'Conteúdo', 'Label')->setLabel('Checkbox')->setInitialValue(true)
            )
            ->addComponent(Switche::create('switch', 'Switch'))
            ->addComponent(Html::create('html', 'HTML'));
    }

    public function rules(): array
    {
        return [
            'div_grid' => 'nullable',
            'id0' => 'nullable',
            'id1' => 'nullable',
            'id2' => 'nullable',
            'id3' => 'nullable',
            'id4' => 'nullable',
            'id5' => 'nullable',
            'id6' => 'nullable',
            'id7' => 'nullable',

            'div_customize' => 'nullable',
            'string1' => 'nullable|max:50',
            'textarea' => 'nullable|max:500',

            'div_docs' => 'nullable',
            'cpf' => 'nullable',
            'cnpj' => 'nullable',
            'document' => 'nullable',

            'div_numbers' => 'nullable',
            'integer' => 'nullable',
            'float' => 'nullable',
            'currency' => 'nullable',
            'percent' => 'nullable',

            'div_selects' => 'nullable',
            'select_bool' => 'nullable',
            'select_action' => 'nullable',
            'select_action_multiple' => 'nullable',
            'select' => 'nullable',
            'select_simple_array' => 'nullable',
            'radio' => 'nullable',

            'div_date' => 'nullable',
            'date' => 'nullable',

            'div_personal' => 'nullable',
            'password1' => 'nullable',
            'telephone' => 'nullable',
            'zipcode' => 'nullable',

            'div_others' => 'nullable',
            'checkbox1' => 'nullable',
            'switch' => 'nullable',
            'html' => 'nullable',
        ];
    }

}
