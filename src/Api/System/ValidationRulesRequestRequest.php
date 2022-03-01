<?php

namespace Rockapps\RkLaravel\Api\System;

use Rockapps\RkLaravel\Api\RequestBase;

/**
 * @bodyParam request string required
 */
class ValidationRulesRequestRequest extends RequestBase
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'request' => 'required',
        ];
    }
}
