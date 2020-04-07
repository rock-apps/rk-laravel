<?php

namespace App\Api\V1\Requests;

/**
 *
 * @queryParam payable string Payable ID
 */
class CreditCardIndexRequest extends RequestBase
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
            'payable_id' => 'sometimes',
        ];
    }
}
