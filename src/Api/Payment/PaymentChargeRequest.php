<?php

namespace App\Api\V1\Requests;

/**
 *
 * @bodyParam address string required Cardholder address
 * @bodyParam address_number string required Cardholder address number
 * @bodyParam address_complement string sometimes Cardholder address complement
 * @bodyParam address_district string required Cardholder district
 * @bodyParam address_city string required Cardholder city
 * @bodyParam address_state string required Cardholder State
 * @bodyParam address_zipcode string required Cardholder zipcode
 *
 * @bodyParam name string required Cardholder name / Razão social
 * @bodyParam document string required Cardholder CPF / CNPJ
 * @bodyParam email string required Cardholder e-mail
 * @bodyParam telephone string required Cardholder number
 * @bodyParam birth_date string required Cardholder birthday
 * @bodyParam credit_card_local_id string required Credit card device local id
 * @bodyParam credit_card_brand string required Credit card brand
 * @bodyParam credit_card_last_digits string required Credit card last digits
 *
 */
class PaymentChargeRequest extends RequestBase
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
     *
     */
    public function rules()
    {
        return [
            'address' => 'required|string',
            'address_number' => 'required|string',
            'address_complement' => 'sometimes|string',
            'address_district' => 'required|string',
            'address_city' => 'required|string',
            'address_state' => 'required|string',
            'address_zipcode' => 'required|string',
            'name' => 'required|string',
            'document' => 'required|string',
            'email' => 'required|string',
            'telephone' => 'required|string',
            'birth_date' => 'required|string',
            'credit_card__id' => 'required|string',
            'credit_card_brand' => 'required|string',
            'credit_card_last_digits' => 'required|string',
        ];
    }
}
