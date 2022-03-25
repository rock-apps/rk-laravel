<?php

namespace Rockapps\RkLaravel\Api\System;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Helpers\Convertions;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageBase;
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

        if (!method_exists($request_class, 'getPage')) {
            throw new ResourceException('Método formData não implementado');
        }

        /** @var PageBase $form_data */
        $form_data = $request_class->getPage();

        $result = Convertions::filterNotNull($form_data->exportToReact());

        return $this->showData(collect($result), 200);

    }


}
