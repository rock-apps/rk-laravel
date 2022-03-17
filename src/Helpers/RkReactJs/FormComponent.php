<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Exceptions\ResourceException;

class FormComponent
{
    const KEYS = [
        self::rkReactJsInitialValue,
        self::rkReactJsUrl,
        self::rkReactJsSelectCustomName,
        self::rkReactJsFixParams,
        self::labels,
        self::cols,
        self::prefix,
        self::formType,
        self::options,
        self::suffix,
        self::order,
        self::disabled,
        self::allowClear,
        self::showCount,
        self::tooltip,
        self::placeholder,
        self::decimals,
        self::extra,
        self::propsToFormItem,
        self::propsToInput,
    ];
    const rkReactJsUrl = 'rkReactJsUrl';
    const rkReactJsSelectCustomName = 'rkReactJsSelectCustomName';
    const rkReactJsFixParams = 'rkReactJsFixParams';
    const rkReactJsInitialValue = 'rkReactJsInitialValue';
    const rkReactJsConfigOptionType = 'rkReactJsConfigOptionType';
    const labels = 'labels';
    const cols = 'cols';
    const prefix = 'prefix';
    const formType = 'formType';
    const propsToInput = 'propsToInput';
    const propsToFormItem = 'propsToFormItem';
    const options = 'options';
    const suffix = 'suffix';
    const order = 'order';
    const disabled = 'disabled';
    const allowClear = 'allowClear';
    const showCount = 'showCount';
    const tooltip = 'tooltip';
    const placeholder = 'placeholder';
    const extra = 'extra';
    const decimals = 'decimals';

    const FORM_TYPES = [
        'cpf',
        'cnpj',
        'checkbox',
        'document',
        'divider',
        'number',
        'perc',
        'currency',
        'date',
        'datetime',
        'date_range',
        'datetime_range',
        'file',
        'file_config_option',
        'password',
        'html',
        'phone',
        'radio',
        'select',
        'select_action',
        'select_bool',
        'select_action_multiple',
        'string',
        'switch',
        'textarea',
        'zipcode',
    ];

    public Collection $props;
    public string $field;

    public function __construct($field)
    {
        $this->field = $field;
        $this->props = collect([]);
        $this->setCols(24, 24, 8, 6, 1);
    }

    public function setCols($xs = 24, $sm = 24, $md = 12, $lg = 8, $order = 1): self
    {
        return $this->setKeyValue(self::cols, ['xs' => $xs, 'sm' => $sm, 'md' => $md, 'lg' => $lg, 'order' => $order]);
    }

    public function setKeyValue($key, $value): self
    {
        $this->props[$key] = $value;
        return $this;
    }

    public static function buildSelectOption($id, $name, $disabled = false, $className = null)
    {
        return ['id' => $id, 'name' => $name, 'disabled' => $disabled, 'className' => $className];
    }

    public static function createInputRadio($field, $options, $label = null): self
    {
        $radio_options = [];
        foreach ($options as $item) {
            $radio_options[] = [
                'value' => $item['id'],
                'label' => $item['name'],
                'disable' => isset($item['disabled']) ?? null,
            ];
        }

        return (new self($field))->setFormType('radio')
            ->setKeyValue(self::options, $radio_options)
            ->setLabel($label);
    }

    public function setLabel($value): self
    {
        return $this->setKeyValue(self::labels, $value);
    }

    public function setFormType($value): self
    {
        if (!in_array($value, self::FORM_TYPES)) {
            throw new ResourceException("Tipo de campo (FormType) inválido: $value");
        }
        return $this->setKeyValue(self::formType, $value);
    }

    public static function createInputTextArea($field, $minRows = 3, $maxRows = 6, $label = null): self
    {
        return (new self($field))->setFormType('textarea')
            ->setPropsToInput('autoSize', ['minRows' => $minRows, 'maxRows' => $maxRows])
            ->setLabel($label);
    }

    public function setPropsToInput($prop, $value): self
    {
        return $this->setKeyValue(self::propsToInput, [$prop => $value]);
    }

    public static function createInputFile($field, $label = null): self
    {
        return (new self($field))->setFormType('file')
            ->setLabel($label);
    }

    public static function createInputFileConfigOption($field, $config_option_type, $label = null): self
    {
        return (new self($field))->setFormType('file_config_option')
            ->setRkReactJsConfigOptionType($config_option_type)
            ->setLabel($label);
    }

    public function setRkReactJsConfigOptionType($value): self
    {
        return $this->setKeyValue(self::rkReactJsConfigOptionType, $value);
    }

    public static function createInputString($field, $label = null): self
    {
        return (new self($field))->setFormType('string')
            ->setLabel($label);
    }

    public static function createInputId($field, $label = 'Código', $disabled = false): self
    {
        return (new self($field))->setFormType('string')
            ->setLabel($label)
            ->setColsExtraSmall()
            ->setDisabled($disabled);
    }

    public function setDisabled($value): self
    {
        return $this->setKeyValue(self::disabled, $value);
    }

    public function setColsTiny($order = 1): self
    {
        return $this->setCols(24, 24, 2, 2, $order);
    }

    public static function createInputCheckbox($field, $content, $label = null): self
    {
        return (new self($field))->setFormType('checkbox')
            ->setPropsToInput('children', $content)
            ->setLabel($label);
    }

    public static function createDivider($field, $text = null, $orientation = 'center', $plain = true, $dashed = false, $className = null, $orientationMargin = null): self
    {
        return (new self($field))->setFormType('divider')
            ->setKeyValue(self::propsToInput, [
                'orientation' => $orientation,
                'dashed' => $dashed,
                'plain' => $plain,
                'className' => $className,
                'children' => $text,
                'orientationMargin' => $orientationMargin,
            ])
            ->setColsFullWidth();
    }

    public function setColsFullWidth($order = 1): self
    {
        return $this->setCols(24, 24, 24, 24, $order);
    }

    public static function createInputPassword($field, $label = null): self
    {
        return (new self($field))->setFormType('password')
            ->setLabel($label);
    }

    public static function createInputSwitch($field, $label = null): self
    {
        return (new self($field))->setFormType('switch')
            ->setLabel($label);
    }

    public static function createInputHtml($field, $label = null): self
    {
        return (new self($field))->setFormType('html')
            ->setLabel($label);
    }

    public static function createInputSelectBool($field, $label = null): self
    {
        return (new self($field))->setFormType('select_bool')
            ->setLabel($label);
    }

    public static function createInputDateTime($field, $label = null): self
    {
        return (new self($field))->setFormType('datetime')
            ->setLabel($label);
    }

    public static function createInputDate($field, $label = null): self
    {
        return (new self($field))->setFormType('date')
            ->setLabel($label);
    }

    public static function createInputDateTimeRange($field, $label = null): self
    {
        return (new self($field))->setFormType('datetime_range')
            ->setLabel($label);
    }

    public static function createInputDateRange($field, $label = null): self
    {
        return (new self($field))->setFormType('date_range')
            ->setLabel($label);
    }

    public static function createInputSelectStateBR($field, $label = null): self
    {
        return (new self($field))::createInputSelect($field, [
            ['id' => 'AC', 'name' => 'Acre'],
            ['id' => 'AL', 'name' => 'Alagoas'],
            ['id' => 'AP', 'name' => 'Amapá'],
            ['id' => 'AM', 'name' => 'Amazonas'],
            ['id' => 'BA', 'name' => 'Bahia'],
            ['id' => 'CE', 'name' => 'Ceará'],
            ['id' => 'DF', 'name' => 'Distrito Federal'],
            ['id' => 'ES', 'name' => 'Espírito Santo'],
            ['id' => 'GO', 'name' => 'Goiás'],
            ['id' => 'MA', 'name' => 'Maranhão'],
            ['id' => 'MT', 'name' => 'Mato Grosso'],
            ['id' => 'MS', 'name' => 'Mato Grosso do Sul'],
            ['id' => 'MG', 'name' => 'Minas Gerais'],
            ['id' => 'PA', 'name' => 'Pará'],
            ['id' => 'PB', 'name' => 'Paraíba'],
            ['id' => 'PR', 'name' => 'Paraná'],
            ['id' => 'PE', 'name' => 'Pernambuco'],
            ['id' => 'PI', 'name' => 'Piauí'],
            ['id' => 'RJ', 'name' => 'Rio de Janeiro'],
            ['id' => 'RN', 'name' => 'Rio Grande do Norte'],
            ['id' => 'RS', 'name' => 'Rio Grande do Sul'],
            ['id' => 'RO', 'name' => 'Rondônia'],
            ['id' => 'RR', 'name' => 'Roraima'],
            ['id' => 'SC', 'name' => 'Santa Catarina'],
            ['id' => 'SP', 'name' => 'São Paulo'],
            ['id' => 'SE', 'name' => 'Sergipe'],
            ['id' => 'TO', 'name' => 'Tocantins'],
        ], 'select')
            ->setLabel($label);
    }

    public static function createInputSelect($field, $options, $label = null): self
    {
        return (new self($field))->setFormType('select')
            ->checkOptions($options)
            ->setOptions($options)
            ->setLabel($label);
    }

    public function setOptions($options): self
    {
        return $this
            ->checkOptions($options)
            ->setKeyValue(self::options, $options);
    }

    private function checkOptions($options): self
    {
//        if (!is_iterable($options) ) throw new ResourceException('Opções inválidas. Precisa ser um array ou collection.');
//        foreach ($options as $option) {
//            if (!isset($options['id']) || !$options['id'])
//                throw new ResourceException('Opções inválidas. A opção precisa ter uma propriedade id.');
//            if (!isset($options['name']) || !$options['name'])
//                throw new ResourceException('Opções inválidas. A opção precisa ter uma propriedade name.');
//        }
        return $this;
    }

    public static function createInputSelectCountries($field, $label = null): self
    {
        return (new self($field))::createInputSelectSimpleArray($field, [
            'Brasil',
            'Afeganistão',
            'África do Sul',
            'Akrotiri',
            'Albânia',
            'Alemanha',
            'Andorra',
            'Angola',
            'Anguila',
            'Antárctida',
            'Antígua e Barbuda',
            'Arábia Saudita',
            'Arctic Ocean',
            'Argélia',
            'Argentina',
            'Arménia',
            'Aruba',
            'Ashmore and Cartier Islands',
            'Atlantic Ocean',
            'Austrália',
            'Áustria',
            'Azerbaijão',
            'Baamas',
            'Bangladeche',
            'Barbados',
            'Barém',
            'Bélgica',
            'Belize',
            'Benim',
            'Bermudas',
            'Bielorrússia',
            'Birmânia',
            'Bolívia',
            'Bósnia e Herzegovina',
            'Botsuana',
            'Brunei',
            'Bulgária',
            'Burquina Faso',
            'Burúndi',
            'Butão',
            'Cabo Verde',
            'Camarões',
            'Camboja',
            'Canadá',
            'Catar',
            'Cazaquistão',
            'Chade',
            'Chile',
            'China',
            'Chipre',
            'Clipperton Island',
            'Colômbia',
            'Comores',
            'Congo-Brazzaville',
            'Congo-Kinshasa',
            'Coral Sea Islands',
            'Coreia do Norte',
            'Coreia do Sul',
            'Costa do Marfim',
            'Costa Rica',
            'Croácia',
            'Cuba',
            'Curacao',
            'Dhekelia',
            'Dinamarca',
            'Domínica',
            'Egipto',
            'Emiratos Árabes Unidos',
            'Equador',
            'Eritreia',
            'Eslováquia',
            'Eslovénia',
            'Espanha',
            'Estados Unidos',
            'Estónia',
            'Etiópia',
            'Faroé',
            'Fiji',
            'Filipinas',
            'Finlândia',
            'França',
            'Gabão',
            'Gâmbia',
            'Gana',
            'Gaza Strip',
            'Geórgia',
            'Geórgia do Sul e Sandwich do Sul',
            'Gibraltar',
            'Granada',
            'Grécia',
            'Gronelândia',
            'Guame',
            'Guatemala',
            'Guernsey',
            'Guiana',
            'Guiné',
            'Guiné Equatorial',
            'Guiné-Bissau',
            'Haiti',
            'Honduras',
            'Hong Kong',
            'Hungria',
            'Iémen',
            'Ilha Bouvet',
            'Ilha do Natal',
            'Ilha Norfolk',
            'Ilhas Caimão',
            'Ilhas Cook',
            'Ilhas dos Cocos',
            'Ilhas Falkland',
            'Ilhas Heard e McDonald',
            'Ilhas Marshall',
            'Ilhas Salomão',
            'Ilhas Turcas e Caicos',
            'Ilhas Virgens Americanas',
            'Ilhas Virgens Britânicas',
            'Índia',
            'Indian Ocean',
            'Indonésia',
            'Irão',
            'Iraque',
            'Irlanda',
            'Islândia',
            'Israel',
            'Itália',
            'Jamaica',
            'Jan Mayen',
            'Japão',
            'Jersey',
            'Jibuti',
            'Jordânia',
            'Kosovo',
            'Kuwait',
            'Laos',
            'Lesoto',
            'Letónia',
            'Líbano',
            'Libéria',
            'Líbia',
            'Listenstaine',
            'Lituânia',
            'Luxemburgo',
            'Macau',
            'Macedónia',
            'Madagáscar',
            'Malásia',
            'Malávi',
            'Maldivas',
            'Mali',
            'Malta',
            'Man, Isle of',
            'Marianas do Norte',
            'Marrocos',
            'Maurícia',
            'Mauritânia',
            'México',
            'Micronésia',
            'Moçambique',
            'Moldávia',
            'Mónaco',
            'Mongólia',
            'Monserrate',
            'Montenegro',
            'Mundo',
            'Namíbia',
            'Nauru',
            'Navassa Island',
            'Nepal',
            'Nicarágua',
            'Níger',
            'Nigéria',
            'Niue',
            'Noruega',
            'Nova Caledónia',
            'Nova Zelândia',
            'Omã',
            'Pacific Ocean',
            'Países Baixos',
            'Palau',
            'Panamá',
            'Papua-Nova Guiné',
            'Paquistão',
            'Paracel Islands',
            'Paraguai',
            'Peru',
            'Pitcairn',
            'Polinésia Francesa',
            'Polónia',
            'Porto Rico',
            'Portugal',
            'Quénia',
            'Quirguizistão',
            'Quiribáti',
            'Reino Unido',
            'República Centro-Africana',
            'República Dominicana',
            'Roménia',
            'Ruanda',
            'Rússia',
            'Salvador',
            'Samoa',
            'Samoa Americana',
            'Santa Helena',
            'Santa Lúcia',
            'São Bartolomeu',
            'São Cristóvão e Neves',
            'São Marinho',
            'São Martinho',
            'São Pedro e Miquelon',
            'São Tomé e Príncipe',
            'São Vicente e Granadinas',
            'Sara Ocidental',
            'Seicheles',
            'Senegal',
            'Serra Leoa',
            'Sérvia',
            'Singapura',
            'Sint Maarten',
            'Síria',
            'Somália',
            'Southern Ocean',
            'Spratly Islands',
            'Sri Lanca',
            'Suazilândia',
            'Sudão',
            'Sudão do Sul',
            'Suécia',
            'Suíça',
            'Suriname',
            'Svalbard e Jan Mayen',
            'Tailândia',
            'Taiwan',
            'Tajiquistão',
            'Tanzânia',
            'Território Britânico do Oceano Índico',
            'Territórios Austrais Franceses',
            'Timor Leste',
            'Togo',
            'Tokelau',
            'Tonga',
            'Trindade e Tobago',
            'Tunísia',
            'Turquemenistão',
            'Turquia',
            'Tuvalu',
            'Ucrânia',
            'Uganda',
            'União Europeia',
            'Uruguai',
            'Usbequistão',
            'Vanuatu',
            'Vaticano',
            'Venezuela',
            'Vietname',
            'Wake Island',
            'Wallis e Futuna',
            'West Bank',
            'Zâmbia',
            'Zimbabué',
        ], 'select')
            ->setLabel($label);
    }

    public static function createInputSelectSimpleArray($field, $options, $label = null): self
    {
        return (new self($field))->setFormType('select')
            ->setOptions(collect($options)->map(function ($value) {
                return ['id' => $value, 'name' => $value];
            }))
            ->setLabel($label);
    }

    public static function createInputZipCode($field, $label = 'CEP'): self
    {
        return (new self($field))->setFormType('zipcode')
            ->setLabel($label);
    }

    public static function createInputDocument($field, $label = 'Documento (CPF/CNPJ)'): self
    {
        return (new self($field))->setFormType('document')
            ->setLabel($label);
    }

    public static function createInputDocumentCPF($field, $label = 'CPF'): self
    {
        return (new self($field))->setFormType('cpf')
            ->setLabel($label);
    }

    public static function createInputDocumentCNPJ($field, $label = 'CNPJ'): self
    {
        return (new self($field))->setFormType('cnpj')
            ->setLabel($label);
    }

    public static function createInputPhone($field, $label = null): self
    {
        return (new self($field))->setFormType('phone')
            ->setLabel($label);
    }

    public static function createInputNumber($field, $decimals = 2, $label = null): self
    {
        return (new self($field))->setFormType('number')
            ->setKeyValue(self::prefix, ' ')
            ->setKeyValue(self::suffix, ' ')
            ->setKeyValue(self::decimals, $decimals)
            ->setLabel($label);
    }

    public static function createInputCurrency($field, $decimals = 2, $prefix = 'R$ ', $label = null): self
    {
        return (new self($field))->setFormType('currency')
            ->setKeyValue(self::prefix, $prefix)
            ->setKeyValue(self::suffix, ' ')
            ->setKeyValue(self::decimals, $decimals)
            ->setLabel($label);
    }

    /**
     * @param $field
     * @param $url
     * @param string $custom_name_render É a propriedade que será exibida no render. Se não passar, o front utilizará 'name'
     * @param $fix_params
     * @param $label
     * @return $this
     */
    public static function createInputSelectAction($field, $url, $custom_name_render, $fix_params, $label = null): self
    {
        return (new self($field))->setKeyValue(self::rkReactJsUrl, $url)
            ->setKeyValue(self::rkReactJsSelectCustomName, $custom_name_render)
            ->setKeyValue(self::rkReactJsFixParams, $fix_params)
            ->setFormType('select_action')
            ->setLabel($label);
    }

    public static function createInputSelectActionMultiple($field, $url, $custom_name, $fix_params, $label = null): self
    {
        return (new self($field))->setKeyValue(self::rkReactJsUrl, $url)
            ->setKeyValue(self::rkReactJsSelectCustomName, $custom_name)
            ->setKeyValue(self::rkReactJsFixParams, $fix_params)
            ->setFormType('select_action_multiple')
            ->setLabel($label);
    }

    public function setRkReactJsUrl($value): self
    {
        return $this->setKeyValue(self::rkReactJsUrl, $value);
    }

    public function setRkReactJsInitialValue($value): self
    {
        return $this->setKeyValue(self::rkReactJsInitialValue, $value);
    }

    public function setRkReactJsSelectCustomName($value): self
    {
        return $this->setKeyValue(self::rkReactJsSelectCustomName, $value);
    }

    public function setRkReactJsFixParams($value): self
    {
        return $this->setKeyValue(self::rkReactJsFixParams, $value);
    }

    public function setHidden($value): self
    {
        return $this->setPropsToFormItem('hidden', $value);
    }

    public function setPropsToFormItem($prop, $value): self
    {
        return $this->setKeyValue(self::propsToFormItem, [$prop => $value]);
    }

    public function setColsLarge($order = 1): self
    {
        return $this->setCols(24, 24, 20, 20, $order);
    }

    public function setColsMediumLarge($order = 1): self
    {
        return $this->setCols(24, 24, 16, 16, $order);
    }

    public function setColsMedium($order = 1): self
    {
        return $this->setCols(24, 24, 12, 12, $order);
    }

    public function setColsMediumSmall($order = 1): self
    {
        return $this->setCols(6, 6, 10, 10, $order);
    }

    public function setColsSmall($order = 1): self
    {
        return $this->setCols(24, 24, 6, 6, $order);
    }

    public function setColsExtraSmall($order = 1): self
    {
        return $this->setCols(24, 24, 4, 4, $order);
    }

    public function setPrefix($value): self
    {
        return $this->setKeyValue(self::prefix, $value);
    }

    public function setSuffix(string $value): self
    {
        return $this->setKeyValue(self::suffix, $value);
    }

    public function setOrder($value): self
    {
        return $this->setKeyValue(self::order, $value);
    }

    public function setAllowClear($value): self
    {
        return $this->setKeyValue(self::allowClear, $value);
    }

    public function setShowCount($value): self
    {
        return $this->setKeyValue(self::showCount, $value);
    }

    public function setTooltip($value): self
    {
        return $this->setKeyValue(self::tooltip, $value);
    }

    public function setPlaceholder($value): self
    {
        return $this->setKeyValue(self::placeholder, $value);
    }

    public function setExtra($value): self
    {
        return $this->setKeyValue(self::extra, $value);
    }

    public function setDecimals($value): self
    {
        return $this->setKeyValue(self::decimals, $value);
    }

}
