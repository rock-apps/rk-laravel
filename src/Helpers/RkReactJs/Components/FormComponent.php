<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\FormData;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;

class FormComponent extends ComponentBase implements ComponentInterface
{
    use ComponentColsTrait;
    use ComponentShowHideTrait;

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
    const allowClear = 'allowClear';
    const cols = 'cols';
    const childComponents = 'childComponents';
    const decimals = 'decimals';
    const disabled = 'disabled';
    const extra = 'extra';
    const formType = 'formType';
    const labels = 'labels';
    const options = 'options';
    const order = 'order';
    const placeholder = 'placeholder';
    const prefix = 'prefix';
    const propsToInput = 'propsToInput';
    const propsToFormItem = 'propsToFormItem';
    const required = 'required';
    const style = 'style';
    const rkReactJsConfigOptionType = 'rkReactJsConfigOptionType';
    const rkReactJsFixParams = 'rkReactJsFixParams';
    const rkReactJsInitialValue = 'rkReactJsInitialValue';
    const rkReactJsSelectCustomName = 'rkReactJsSelectCustomName';
    const rkReactJsUrl = 'rkReactJsUrl';
    const rkReactJsHidden = 'rkReactJsHidden';
    const rkReactJsConfigOptions = 'rkReactJsConfigOptions';
    const rows = 'rows';
    const showCount = 'showCount';
    const suffix = 'suffix';
    const tooltip = 'tooltip';

    const FORM_TYPES = [
        'cpf',
        'cnpj',
        'checkbox',
        'document',
        'divider',
        'dynamic',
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
    public string $type;

    public function __construct($field)
    {
        $this->field = $field;
        $this->props = collect([]);
        $this->setCols(24, 24, 8, 6, 1);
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

    public function setKeyValue($key, $value): self
    {
        $this->props[$key] = $value;
        return $this;
    }

    public function setFormType($value): self
    {
        if (!in_array($value, self::FORM_TYPES)) {
            throw new ResourceException("Tipo de campo (FormType) inválido: $value");
        }
        $this->type = $value;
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

    public static function createInputFileConfigOption($field, $label = null, array $collections = []): self
    {
        return (new self($field))->setFormType('file_config_option')
            ->setKeyValue(self::rkReactJsConfigOptions, $collections)
            ->setLabel($label);
    }

    public static function createInputString($field, $label = null): self
    {
        return (new self($field))->setFormType('string')
            ->setLabel($label);
    }

    public static function createDynamicComponent($field, array $components = [], array $props = []): self
    {
        return (new self($field))->setFormType('dynamic')
            ->setKeyValue(self::childComponents, collect($components));
    }

    public static function createInputId($field, $label = 'Código', $disabled = false): self
    {
        return (new self($field))->setFormType('string')
            ->setLabel($label)
            ->setColsTiny()
            ->setDisabled($disabled);
    }

    public function setDisabled($value): self
    {
        return $this->setKeyValue(self::disabled, $value);
    }

    public static function createInputCheckbox($field, $content, $label = null): self
    {
        return (new self($field))->setFormType('checkbox')
            ->setPropsToInput('children', $content)
            ->setLabel($label);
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

    public static function createInputHtml($field, $label = null, $modules = []): self
    {
//        if (!$formats) $formats = [
//            'inline' => [
//                ['font']
//            ]
//        ];
        if (!$modules) $modules = [
            'toolbar' => [
                [['size' => ['small', false, 'large', 'huge']]],
//                [['font'=>['Arial', 'Courier', 'Garamond', 'Tahoma', 'Times New Roman', 'Verdana']]],
//                [['font']],
//                ['color'],
//                [['background']],
//                [['align']],
//                ['align'],
                ['bold', 'italic', 'underline', 'strike'],        // toggled buttons
                ['link', 'image'],
                ['blockquote', 'code-block'],
//                ['header'=> 1 , 'header'=> 2 ],               // custom button values
                [['list' => ['ordered', 'bullet']]],
                [['script' => ['sub', 'super']]],      // superscript/subscript
                [['indent' => ['-1', '+1']]],          // outdent/indent
//                ['direction' => 'rtl'],                         // text direction
//                ['size' => ['small', false, 'large', 'huge']],  // custom dropdown
//                ['header' => [1, 2, 3, 4, 5, 6, false]],
//                ['color' => [], 'background' => []],          // dropdown with defaults from theme
//                ['font' => []],
//                ['align' => []],
                ['clean']
            ]
        ];

        return (new self($field))->setFormType('html')
            ->setLabel($label)
            ->setPropsToInput('modules', $modules)//            ->setPropsToInput('formats', $formats)
            ;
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

    public static function createInputSelectBankNumber($field, $label = null): self
    {
        return (new self($field))::createInputSelect($field, collect(\config('rk-laravel.bank_transfer.bank_list'))->map(function ($value) {
            return ['id' => $value['value'], 'name' => $value['label']];
        }), 'select')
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
            ->setKeyValue(self::prefix, '')
            ->setKeyValue(self::suffix, '')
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

    public function setConfigOptionType($value): self
    {
        return $this->setKeyValue(self::rkReactJsConfigOptionType, $value);
    }

    public function setPropsToComponent(array $value = []): self
    {
        $value = array_merge($this->props->get(self::propsToComponent, []), $value);
        return $this->setKeyValue(self::propsToComponent, $value);
    }

    public function setFixParams($value): self
    {
        return $this->setKeyValue(self::rkReactJsFixParams, $value);
    }

    public function setUrl($value): self
    {
        return $this->setKeyValue(self::rkReactJsUrl, $value);
    }

    public function setInitialValue($value): self
    {
        return $this->setKeyValue(self::rkReactJsInitialValue, $value);
    }

    public function setSelectCustomName($value): self
    {
        return $this->setKeyValue(self::rkReactJsSelectCustomName, $value);
    }

    public function setHidden(bool $value): self
    {
        return $this->setKeyValue(self::rkReactJsHidden, $value);
    }

    public function setPropsToFormItem($prop, $value): self
    {
        return $this->setKeyValue(self::propsToFormItem, [$prop => $value]);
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

    public function setRequired(bool $value = true): self
    {
        return $this->setKeyValue(self::required, $value);
    }

    public function exportToReact(PageInterface $formData): array
    {
        $field = $this->field;
        $props = $this->props;
        $rule_item = [
            'rk_react_js' => [
                'field' => $this->field,
                'type' => $props->get(self::formType),
                'url' => $props->get(self::rkReactJsUrl),
                'fixParams' => $props->get(self::rkReactJsFixParams),
                'customName' => $props->get(self::rkReactJsSelectCustomName),
                'initialValue' => $props->get(self::rkReactJsInitialValue),
                'configOptionType' => $props->get(self::rkReactJsConfigOptionType),
                'configOptions' => $props->get(self::rkReactJsConfigOptions),
                'showIf' => $props->get(self::rkReactJsShowIf),
                'hiddenIf' => $props->get(self::rkReactJsHideIf),
                'hidden' => $props->get(self::rkReactJsHidden),
            ],
            'props' => $this->props->get(self::propsToComponent),
            'col' => $props->get(self::cols),
            'childComponents' => $props->get(self::childComponents, collect([]))->map(function (ComponentInterface $c) use ($formData) {
                return $c->exportToReact($formData);
            }),
            'input' => [
                'prefix' => $props->get(self::prefix),
                'suffix' => $props->get(self::suffix),
                'disabled' => $props->get(self::disabled),
                'allowClear' => $props->get(self::allowClear),
                'showCount' => $props->get(self::showCount),
                'placeholder' => $props->get(self::placeholder),
                'options' => $props->get(self::options),
                'precision' => $props->get(self::decimals),
                'rows' => $props->get(self::rows),
            ],
            'formItem' => [
                'required' => $props->get(self::required),
                'tooltip' => $props->get(self::tooltip),
                'label' => $props->get(self::labels),
                'extra' => $props->get(self::extra), // Texto muted
                'rules' => []
            ],
            'form' => [
                'requiredMark' => false
            ],
        ];

        $rule_item['input'] = array_merge($rule_item['input'], $props->get('propsToInput', []));

        $rule_item['formItem'] = array_merge($rule_item['formItem'], $props->get('propsToFormItem', []));

        foreach ($formData->getRulesFieldValue($field) as $item) {
            $rule_item = $this->buildRuleItem($item, $rule_item);
        }

        return $rule_item;
    }

    private function buildRuleItem($item, $rule_item)
    {
        $message = null;

        switch ($item) {

            case Str::contains($item, 'min:'):
                $value = explode(':', $item)[1];
                $rule_item['formItem']['rules'][] = [
                    'required' => 'min',
                    'length' => $value,
//                    'type'=>'', // string,number,array -> como obter?
                    'message' => "Valor mínimo: $value"
                ];
                break;

            case (is_a($item, \Illuminate\Validation\Rules\In::class)):
            case Str::contains($item, 'in:'):
                $values = str_replace("\"", '', explode(':', $item)[1]);
                $rule_item['formItem']['rules'][] = [
                    'type' => 'enum',
                    'enum' => explode(',', $values),
                    'message' => "Opção inválida."];
                break;

            case 'required':
                $rule_item['formItem']['rules'][] = ['required' => true, 'message' => 'Campo obrigatório.'];
                break;

            case 'numeric':
                $rule_item['formItem']['rules'][] = ['type' => 'number', 'message' => 'Valor inválido.'];
                break;

            case 'email':
                $rule_item['formItem']['rules'][] = ['type' => 'email', 'message' => 'E-mail inválido.'];
                break;

            case 'date':
                $rule_item['formItem']['rules'][] = ['type' => 'date', 'message' => 'Data inválida.'];
                break;

            case Str::contains($item, 'max:'):
                $value = explode(':', $item)[1];
                $rule_item['formItem']['rules'][] = [
                    'max' => 'min',
                    'length' => $value,
//                    'type'=>'', // string,number,array -> como obter?
                    'message' => "Valor máximo: $value"
                ];
                $rule_item['input']['maxLength'] = (int)$value;
                break;

            case 'cnpj':
                $rule_item['formItem']['rules'][] = ['len' => 14, 'message' => "CNPJ inválido"];
                $rule_item['input']['maxLength'] = 14;
                break;
            case 'cpf':
                $rule_item['formItem']['rules'][] = ['len' => 11, 'message' => "CPF inválido"];
                $rule_item['input']['maxLength'] = 11;
                break;
            case 'cpf_cnpj':
                $rule_item['formItem']['rules'][] = ['min' => 11, 'message' => "CPF/CNPJ inválido"];
                $rule_item['formItem']['rules'][] = ['max' => 14, 'message' => "CPF/CNPJ inválido"];
                break;

            case 'string':
//                $rule_item['formItem']['rules'][] = ['type' => 'string', 'message' => 'Valor inválido.'];
//                break;
            case 'nullable':
            case Str::contains($item, 'exists'):
//                        $exists = explode(':', $item);
//                        $table = explode(',', $exists[1])[0];
//                        $message = "Tabela $table";
//                        break;
            default:
                break;

        }
        if ($message) $rule_item['messages'] = $message;
        return $rule_item;
    }

}
