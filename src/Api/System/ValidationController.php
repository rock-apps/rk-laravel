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

//        $model->getAttributes();
        $result = $this->adjustValidationToReact($model->getRules(),$model->attributesToArray());

        return $this->showData(collect($result), 200);

    }

    /**
     * Get Request Validation Rules
     *
     * @param ValidationRulesRequestRequest $request
     * @return JsonResponse
     * @authenticated
     */
    public function modelRequest(ValidationRulesRequestRequest $request)
    {
        $class = $request->get('request');

        if (!class_exists($class)) {
            throw new ResourceException('Requisição não encontrada.');
        }

        /** @var ValidationRulesRequestRequest $model */
        $model = new $class();

        $result = $this->adjustValidationToReact($model->rules());

        return $this->showData(collect($result), 200);

    }

    private function adjustValidationToReact(array $rules_input = [],array $initial_values = [])
    {
        $result=[];

        foreach ($rules_input as $field => $rules) {

            $rule_item = [
                'input' => [
                    'prefix' => null,
                    'suffix' => null,
                    'disabled' => null,
                    'allowClear' => null,
                    'showCount' => null,
                ],
                'formItem' => [
                    'required' => Str::contains($rules, 'required'),
                    'tooltip' => null,
                    'label' => null,
                    'extra' => null, // Texto muted
                    'rules' => [

                    ]
                ],
                'form' => [
                    'requiredMark' => true
                ],
            ];

            foreach (explode('|', $rules) as $item) {

                $message = null;
                switch ($item) {


                    case Str::contains($item, 'min:'):
                        $value = explode(':', $item)[1];
                        $rule_item['formItem']['rules'][] = ['min' => $value, 'message' => "Valor mínimo: $value"];
                        break;

                    case Str::contains($item, 'in:'):

                        $values = explode(':', $item)[1];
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
                        $rule_item['formItem']['rules'][] = ['max' => $value, 'message' => "Valor máximo: $value"];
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
            }
            $result[$field] = $rule_item;
        }

        foreach ($initial_values as $field => $initial_value) {
            $result[$field]['formItem']['initialValue'] = $initial_value;
        }

        return $result;
    }

}
