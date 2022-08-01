<?php

namespace Rockapps\RkLaravel\Api\Rate;

use Rockapps\RkLaravel\Api\RequestBase;

/**
 * @queryParam id required integer,
 * @bodyParam value required integer min:1 max>5,
 * @bodyParam description nullable string,
 */
class RateModelSaveRequest extends RequestBase
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'value' => 'required|int|min:1|max:5',
            'description' => 'nullable|string',
        ];
    }
}
