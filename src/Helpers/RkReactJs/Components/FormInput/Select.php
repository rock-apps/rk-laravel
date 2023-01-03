<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput;

use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasChildrenComponentsTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasFixParams;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasModals;

use function config;

class Select extends FormInputBase
{
    use InputPlaceholderTrait;
    use InputAllowClearTrait;
    use InputSetMorphTrait;
    use ComponentHasFixParams;
    use ComponentHasChildrenComponentsTrait;
    use ComponentHasModals;

    public static function buildOption($id, $name, $disabled = false, $className = null): array
    {
        return ['id' => $id, 'name' => $name, 'disabled' => $disabled, 'className' => $className];
    }

    public static function createSelectBool($field, $label = null): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setType('select_bool')
            ->setLabel($label);
    }

    public static function createSelectStateBR($field, $label = null): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))::createSelect($field, [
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

    public static function createSelect($field, $options, $label = null): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))
            ->setOptions($options)
            ->setType('select')
            ->setLabel($label);
    }

    public function setOptions(iterable $options): self
    {
        foreach ($options as $option) {
            if (!isset($option['id'])) {
                throw new ResourceException('Opções inválidas. A opção precisa ter uma propriedade id.');
            }
            if (!isset($option['name'])) {
                throw new ResourceException('Opções inválidas. A opção precisa ter uma propriedade name.');
            }
        }

        return $this->setKeyValue(self::options, $options);
    }

    public static function createSelectCountries($field, $label = null): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))::createSelectSimpleArray($field, [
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

    public static function createSelectSimpleArray($field, $options, $label = null): self
    {
        $optionsAux = [];
        $optionsAux = $options;
//        foreach (array_filter($options) as $o) {
//            $optionsAux[] = $o;
//        }
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))
            ->setOptions(
                collect($optionsAux)->map(function ($value) {
                    return ['id' => $value, 'name' => $value];
                })
            )
            ->setType('select')
            ->setLabel($label);
    }

    public static function createSelectBankNumber($field, $label = null): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))::createSelect(
            $field,
            collect(config('rk-laravel.bank_transfer.bank_list'))->map(function ($value) {
                return ['id' => $value['value'], 'name' => $value['label']];
            }),
            'select'
        )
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
    public static function createSelectAction($field, $url, $custom_name_render, $fix_params, $label = null): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setKeyValue(self::rkReactJsUrl, $url)
            ->setKeyValue(self::rkReactJsSelectCustomName, $custom_name_render)
            ->setKeyValue(self::rkReactJsFixParams, $fix_params)
            ->setType('select_action')
            ->setLabel($label);
    }

    public static function createSelectActionMultiple($field, $url, $custom_name, $fix_params, $label = null): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setKeyValue(self::rkReactJsUrl, $url)
            ->setKeyValue(self::rkReactJsSelectCustomName, $custom_name)
            ->setKeyValue(self::rkReactJsFixParams, $fix_params)
            ->setType('select_action_multiple')
            ->setLabel($label);
    }

    public function setSelectCustomName($value): self
    {
        return $this->setKeyValue(self::rkReactJsSelectCustomName, $value);
    }

    /**
     * Permite que uma propriedade ao selecionar uma opção, seja utilizado um campo diferente de id
     *
     * Selects::productsFromSupplier('product_id', $p->supplier)->setFieldObject('productObj')
     *
     * Dessa forma pode obter o dado no front
     * Typography::createText('productObj.unit_value')
     *
     * @param $fieldName
     * @return Select
     */
    public function setFieldToSelect($fieldName = 'id'): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return $this->setPropsToFormItem(self::rkReactFieldToSelect, $fieldName);
    }

    public function setMultiple(): self
    {
        return $this->setMode('multiple');
    }

    /** @noinspection PhpIncompatibleReturnTypeInspection */
    public function setMode($mode): self
    {
        return $this->setPropsToInput('mode', $mode);
    }
}
