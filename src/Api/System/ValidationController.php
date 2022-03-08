<?php

namespace Rockapps\RkLaravel\Api\System;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\Exceptions\ResourceException;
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
        $form_data = [];
        if (method_exists($model, 'formData')) {
            $form_data = $model->formData();
        }
        $result = $this->adjustValidationToReact($model->getRules(), $model->attributesToArray(), $form_data);

        return $this->showData(collect($result), 200);

    }

    private function adjustValidationToReact(array $rules_input = [], array $initial_values = [], array $form_data = [])
    {
        $result = [];
        $form_data = collect($form_data);

        foreach ($rules_input as $field => $rules) {

            $rule_item = [
                'rk_react_js' => [
                    'field' => $field,
                    'type' => $form_data->get('formType')->get($field, 'string'),
                ],
                'col' => $form_data->get('cols')->get($field, [
                    'xs' => 24, 'sm' => 24, 'md' => 12, 'lg' => 8, 'order' => $form_data->get('prefix')->get($field)
                ]),
                'input' => [
                    'prefix' => $form_data->get('prefix')->get($field),
                    'suffix' => $form_data->get('suffix')->get($field),
                    'disabled' => $form_data->get('disabled')->get($field),
                    'allowClear' => $form_data->get('allowClear')->get($field),
                    'showCount' => $form_data->get('showCount')->get($field),
                    'placeholder' => $form_data->get('placeholder')->get($field),
                    'options' => $form_data->get('options')->get($field),
                ],
                'formItem' => [
                    'required' => $this->checkRequired($rules),
                    'tooltip' => $form_data->get('tooltip')->get($field),
                    'label' => $form_data->get('labels')->get($field, $field),
                    'extra' => $form_data->get('extra')->get($field), // Texto muted
                    'rules' => []
                ],
                'form' => [
                    'requiredMark' => false
                ],
            ];


            if (is_array($rules)) {
                foreach ($rules as $item) {
                    $rule_item = $this->buildRuleItem($item, $rule_item);
                }
            } else {
                foreach (explode('|', $rules) as $item) {
                    $rule_item = $this->buildRuleItem($item, $rule_item);
                }
            }

            $result[$field] = $rule_item;
        }

        foreach ($initial_values as $field => $initial_value) {
            $result[$field]['formItem']['initialValue'] = $initial_value;
        }

        return $result;
    }

    private function checkRequired($rules)
    {
        if (is_array($rules)) {
            return in_array('required', $rules);
        }

        return Str::contains($rules, 'required');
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

            case 'string':
                $rule_item['formItem']['rules'][] = ['type' => 'string', 'message' => 'Valor inválido.'];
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
        $form_data = [];
        if (method_exists($request_class, 'formData')) {
            $form_data = $request_class->formData();
        }

        $result = $this->adjustValidationToReact($request_class->rules(), [], $form_data);

        return $this->showData(collect($result), 200);

    }

}
