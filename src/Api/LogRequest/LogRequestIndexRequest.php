<?php

namespace Rockapps\RkLaravel\Api\LogRequest;

use Rockapps\RkLaravel\Api\RequestBase;

/**
 * @queyrParam user
 * @queyrParam level
 * @queyrParam port
 * @queyrParam url
 * @queyrParam method
 * @queyrParam querystring
 * @queyrParam body
 * @queyrParam response_code
 * @queyrParam response_body
 * @queyrParam extra
 */
class LogRequestIndexRequest extends RequestBase
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'user' => 'sometimes',
            'level' => 'sometimes',
            'port' => 'sometimes',
            'url' => 'sometimes',
            'method' => 'sometimes',
            'querystring' => 'sometimes',
            'body' => 'sometimes',
            'response_code' => 'sometimes',
            'response_body' => 'sometimes',
            'extra' => 'sometimes',
        ];
    }
}
