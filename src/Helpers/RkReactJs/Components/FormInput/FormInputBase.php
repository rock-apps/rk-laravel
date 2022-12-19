<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentBase;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentColsTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentDisableTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentInterface;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentShowHideTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;

use function collect;

class FormInputBase extends ComponentBase implements ComponentInterface
{
    use ComponentColsTrait;
    use ComponentShowHideTrait;
    use ComponentDisableTrait;

    const TYPES = [
        'cpf',
        'cnpj',
        'checkbox',
        'color_picker',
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
        'google_address_autocomplete',
        'password',
        'password',
        'kanban',
        'html',
        'phone',
        'readonly',
        'radio',
        'select',
        'select_action',
        'select_bool',
        'select_action_multiple',
        'string',
        'switch',
        'status_wizard',
        'textarea',
        'tree_select',
        'zipcode',
    ];

    public Collection $props;
    public string $field;
    public string $type;

    public function __construct($field)
    {
        $this->field = $field;
        $this->props = collect([]);
        $this->setColsSmall();
    }

    public function setLabel($value): self
    {
        return $this->setKeyValue(self::labels, $value);
    }

    public function setPropsToInput($prop, $value): self
    {
        $value = array_merge($this->props->get(self::propsToInput, []), [$prop =>$value]);
        return $this->setKeyValue(self::propsToInput, $value);
    }

    public function setDisabled($value): self
    {
        return $this->setKeyValue(self::disabled, $value);
    }

    public function setInitialValue($value): self
    {
        return $this->setKeyValue(self::rkReactJsInitialValue, $value);
    }

    public function setHidden(bool $value): self
    {
        return $this->setKeyValue(self::rkReactJsHidden, $value);
    }

    public function setPropsToFormItem($prop, $value): self
    {
        return $this->setKeyValue(self::propsToFormItem, [$prop => $value]);
    }

    public function setTooltip($value): self
    {
        return $this->setKeyValue(self::tooltip, $value);
    }

    public function setExtra($value): self
    {
        return $this->setKeyValue(self::extra, $value);
    }

    public function setStoreOnField($field): self
    {
        return $this->setKeyValue(self::rkStoreOnField, $field);
    }

    public function setRequired(bool $value = true): self
    {
        return $this->setKeyValue(self::required, $value);
    }

    public function exportToReact(PageInterface $formData = null): array
    {
        if (!$this->field) {
            $class = get_class($this);
            throw new ResourceException("É necessário preencher o campo field ($class)");
        }

        $export = parent::exportToReact($formData);

        if (method_exists($formData, 'getRulesFieldValue')) {

            foreach ($formData->getRulesFieldValue($this->field) as $item) {
                $export = $this->buildRuleItem($item, $export);
            }
        }

        return $export;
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
