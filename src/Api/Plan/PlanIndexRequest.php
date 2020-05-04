<?php

namespace Rockapps\RkLaravel\Api\Plan;

use Rockapps\RkLaravel\Api\RequestBase;

/**
 * @queryParam is_active integer
 */
class PlanIndexRequest extends RequestBase
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'is_active' => 'sometimes|bool',
        ];
    }
}
