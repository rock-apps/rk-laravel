<?php

namespace Rockapps\RkLaravel\Api\System;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Helpers\RkReactJs\FormData;
use Rockapps\RkLaravel\Models\ModelBase;

/**
 * @resource Validation
 * @group Validation
 *
 * Validation API Requests
 */
class ValidationController extends ControllerBase
{
    /**
     * Get Model Validation Rules
     *
     * @param ValidationRulesModelRequest $request
     * @return JsonResponse
     * @authenticated
     */
    public function modelRules(ValidationRulesModelRequest $request)
    {
        /** @var ModelBase $model */
        $class = $request->get('model');

        if (!class_exists($class)) {
            throw new ResourceException('Modelo não encontrado.');
        }

        $model = new $class();

        $result = [];
        if (method_exists($model, 'formData')) {
            $result = $this->adjustValidationToReact($model->formData());
        }

        return $this->showData(collect($result), 200);
    }

    private function adjustValidationToReact(FormData $formData)
    {
        $result = [];

        foreach ($formData->components as $component) {

            $field = $component->field;
            $props = $component->props;
            $rule_item = [
                'rk_react_js' => [
                    'field' => $field,
                    'type' => $props->get('formType'),
                    'url' => $props->get('rkReactJsUrl'),
                    'fixParams' => $props->get('rkReactJsFixParams'),
                    'customName' => $props->get('rkReactJsSelectCustomName'),
                    'initialValue' => $props->get('rkReactJsInitialValue'),
                    'configOptionType' => $props->get('rkReactJsConfigOptionType'),
                ],
                'col' => $props->get('cols'),
                'input' => [
                    'prefix' => $props->get('prefix'),
                    'suffix' => $props->get('suffix'),
                    'disabled' => $props->get('disabled'),
                    'allowClear' => $props->get('allowClear'),
                    'showCount' => $props->get('showCount'),
                    'placeholder' => $props->get('placeholder'),
                    'options' => $props->get('options'),
                    'precision' => $props->get('decimals'),
                    'rows' => $props->get('rows'),
                ],
                'formItem' => [
                    'required' => $props->get('required'),
                    'tooltip' => $props->get('tooltip'),
                    'label' => $props->get('labels'),
                    'extra' => $props->get('extra'), // Texto muted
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

            $result[$field] = $rule_item;
        }


        return $result;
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

    /**
     * Get Request Validation Rules
     *
     * @param ValidationRulesRequestRequest $request
     * @return JsonResponse
     * @authenticated
     */
    public function requestRules(ValidationRulesRequestRequest $request)
    {
        $class = $request->get('request');

        if (!class_exists($class)) {
            throw new ResourceException('Requisição não encontrada.');
        }

        /** @var ValidationRulesRequestRequest $request_class */
        $request_class = new $class();

        $rules = $request_class->rules();

        /** @var FormData $form_data */
        $form_data = null;

        if (method_exists($request_class, 'formData')) {
            /** @var FormData $form_data */
            $form_data = $request_class->formData();
            $rules = $form_data->getRulesValues();
        }

        $tableColumns = [];
        if (method_exists($request_class, 'tableColumns')) {
            $tableColumns = $request_class->tableColumns()->toArray();
        }

        $result = $this->adjustValidationToReact($form_data);

        $result = [
            'page' => $form_data->getPageValues(),
            'form' => $form_data->getFormValues(),
            'filters' => $result, // TODO Trocar para 'inputs'
            'table_columns' => $tableColumns,
        ];

        $result = $this->filterNotNull($result);

        return $this->showData(collect($result), 200);

    }

    public function filterNotNull($array)
    {
        $array = array_map(function ($item) {
            return is_array($item) ? $this->filterNotNull($item) : $item;
        }, $array);
        return array_filter($array, function ($item) {
            return $item !== "" && $item !== null && (!is_array($item) || count($item) > 0);
        });
    }

    private function checkRequired($rules)
    {
        if (is_array($rules)) {
            return in_array('required', $rules);
        }

        return Str::contains($rules, 'required');
    }

}
