<?php

namespace Rockapps\RkLaravel\Api;

use Dingo\Api\Exception\ValidationHttpException;
use Dingo\Api\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Support\Facades\Request;
use Illuminate\Validation\ValidationException;
use Rockapps\RkLaravel\Exceptions\ResourceException;

class RequestBase extends FormRequest
{
    /**
     * Handle a failed validation attempt.
     *
     * @param Validator $validator
     * @return void
     * @throws ValidationException
     */
    protected function failedValidation(Validator $validator)
    {
        if ($this->container['request'] instanceof Request) {
            throw new ValidationHttpException($validator->errors());
        }
        throw new ResourceException('Dados Inválidos', $validator->errors());
    }
}
