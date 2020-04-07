<?php

namespace App\Api\V1\Requests;



/**
 * @bodyParam bank_code string required Código bancário ex 341
 * @bodyParam agencia string required Número da agência
 * @bodyParam agencia_dv string required Dígito verificador da agência
 * @bodyParam conta string required Número da conta
 * @bodyParam conta_dv string required Dígito verificador da conta
 * @bodyParam document_number integer required Número do documento CPF ou CNPJ
 * @bodyParam legal_name string required Nome da Pessoa Fìsica ou razão social do PJ
 */
class UserBankAccountSaveRequest extends RequestBase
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
            'bank_code' => 'required',
            'agencia' => 'required',
            'agencia_dv' => 'nullable',
            'conta' => 'required',
            'conta_dv' => 'nullable',
            'document_number' => 'required',
            'legal_name' => 'required|string',
            'type' => 'nullable'
        ];
    }
}
