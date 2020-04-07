<?php

namespace App\Api\V1\Requests\Parameter;

use App\Api\V1\Requests\RequestBase;
use App\Models\Parameter;

/**
 * @bodyParam name string
 * @bodyParam description string
 * @bodyParam code string required
 * @bodyParam disposable bool
 * @bodyParam active bool
 * @bodyParam expire_at date
 * @bodyParam discount_percentage float
 * @bodyParam discount_value float
 *
 */
class ParameterSaveRequest extends RequestBase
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
        return Parameter::getRulesRequest();
    }
}
