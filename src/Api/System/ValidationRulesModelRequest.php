<?php

namespace Rockapps\RkLaravel\Api\System;

use Rockapps\RkLaravel\Api\RequestBase;

/**
 * @bodyParam model string required
 */
class ValidationRulesModelRequest extends RequestBase
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'model' => 'required',
        ];
    }
}
