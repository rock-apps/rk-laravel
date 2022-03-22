<?php

namespace Rockapps\RkLaravel\Api\System;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Helpers\RkReactJs\FormComponent;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\FormData;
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

        if (!method_exists($request_class, 'formData')) {
            throw new ResourceException('Método formData não implementado');
        }

        /** @var FormData $form_data */
        $form_data = $request_class->formData();

        // OS componentes do react retornam intencionalmente como camelCase
        $result = $form_data->exportToReact();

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

}
