<?php

namespace Rockapps\RkLaravel\Api\ConfigOption;

use Rockapps\RkLaravel\Api\RequestBase;

/**
 * @bodyParam name string
 * @bodyParam description string
 * @bodyParam object_type string
 * @bodyParam key string
 * @bodyParam company string
 * @bodyParam user string
 * @bodyParam parent string
 */
class ConfigOptionIndexRequest extends RequestBase
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'nullable|string',
            'description' => 'nullable|string',
            'object_type' => 'nullable|string',
            'key' => 'nullable|string',
            'company' => 'nullable|string',
            'user' => 'nullable|string',
            'parent' => 'nullable|string',
        ];
    }
}
