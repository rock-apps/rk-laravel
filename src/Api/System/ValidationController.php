<?php

namespace Rockapps\RkLaravel\Api\System;

use Illuminate\Http\JsonResponse;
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
        $data = collect([
            'rules' => $model->getRules(),
            'messages' => $model->getValidationMessages(),
        ]);

        return $this->showData($data, 200);


    }

}
