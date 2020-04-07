<?php

namespace App\Api\V1\Requests;

use App\Api\V1\Requests\RequestBase;
use App\Models\CreditCard;

/**
 * @bodyParam holder_name string required Name of card holder
 * @bodyParam expiration_date string required Expiration date. 0822 = 08/2022
 * @bodyParam number string required CreditCard Number
 * @bodyParam cvv string required CVV
 * @bodyParam default boole optional Set creditcard as default
 * @bodyParam customer_id int optional Customer ID. If user is admin, the field can be set. Otherwise, is automatically filled.
 *
 */
class CreditCardSaveRequest extends RequestBase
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

            'holder_name' => 'required',
            'expiration_date' => 'required',
            'number' => 'required',
            'cvv' => 'required',
            'user_id' => 'sometimes',
        ];
    }
}
