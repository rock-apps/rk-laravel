<?php

namespace Rockapps\RkLaravel\Api\System;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Helpers\RkReactJs\FormComponent;
use Rockapps\RkLaravel\Helpers\RkReactJs\FormData;
use Rockapps\RkLaravel\Helpers\RkReactJs\WebComponent;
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

            $rule_item = [];
            switch (get_class($component)){
                case WebComponent::class:
                    $rule_item = $component->exportToReact();
                    break;
                case FormComponent::class:
                    $rule_item = $component->exportToReact($formData);
                    break;
            }
            $field = $component->field;

            $result[$field] = $rule_item;
        }


        return $result;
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

        // OS componentes do react retornam intencionalmente como camelCase
        $result = [
            'pageHeader' => $form_data->getPageValues(),
            'form' => $form_data->getFormValues(),
            'components' => $result,
            'tableColumns' => $tableColumns,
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
