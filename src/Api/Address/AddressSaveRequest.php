<?php

namespace Rockapps\RkLaravel\Api\Address;

use Rockapps\RkLaravel\Api\RequestBase;


/**
 * @bodyParam holder_name string required Name of card holder
 * @bodyParam expiration_date string required Expiration date. 0822 = 08/2022
 * @bodyParam number string required Address Number
 * @bodyParam cvv string required CVV
 * @bodyParam user_id int optional User ID. If user is admin, the field can be set. Otherwise, is automatically filled.
 * @bodyParam default bool optional
 *
 */
class AddressSaveRequest extends RequestBase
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
            'name' => 'sometimes',
            'street' => 'required',
            'number' => 'required',
            'complement' => 'sometimes',
            'district' => 'required',
            'zipcode' => 'required',
            'city' => 'required',
            'state' => 'required',
            'country' => 'required',
            'default' => 'nullable|bool',
            'related_id' => 'sometimes',
            'related_type' => 'sometimes',
        ];
    }
}
