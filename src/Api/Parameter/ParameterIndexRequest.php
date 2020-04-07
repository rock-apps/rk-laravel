<?php

namespace App\Api\V1\Requests\Parameter;

use App\Api\V1\Requests\RequestBase;

/**
 *
 * @queryParam roles string Comma separated values with roles (eg: admin,assessor)
 */
class ParameterIndexRequest extends RequestBase
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'keys' => 'sometimes',
        ];
    }
}
