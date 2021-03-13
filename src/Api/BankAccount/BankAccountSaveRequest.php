<?php

namespace Rockapps\RkLaravel\Api\BankAccount;

use Illuminate\Validation\Rule;
use Rockapps\RkLaravel\Api\RequestBase;
use Rockapps\RkLaravel\Models\BankAccount;


/**
 * @bodyParam bank_code string required Código bancário ex 341
 * @bodyParam agencia string required Número da agência
 * @bodyParam agencia_dv string Dígito verificador da agência
 * @bodyParam conta string required Número da conta
 * @bodyParam conta_dv string Dígito verificador da conta
 * @bodyParam document_number integer required Número do documento CPF ou CNPJ
 * @bodyParam legal_name string required Nome da Pessoa Fìsica ou razão social do PJ
 * @bodyParam type string required Tipo de Conta
 * @bodyParam pix_key string Código PIX
 * @bodyParam owner_id integer
 * @bodyParam owner_type string
 *
 */
class BankAccountSaveRequest extends RequestBase
{
    public function authorize()
    {
        return true;
    }

    public function messages()
    {
        return [
            'type.required' => 'O campo Tipo de Conta é obrigatório.',
        ];
    }

    public function rules()
    {
        return [
            'bank_code' => 'nullable', //req
            'agencia' => 'nullable', //req
            'agencia_dv' => 'nullable',
            'conta' => 'nullable', //req
            'conta_dv' => 'nullable',
            'document_number' => 'nullable', //req
            'legal_name' => 'nullable|string|max:30', //req

            'pix_key' => 'nullable',
            'type' => ['required', Rule::in(BankAccount::TYPES)],
            'owner_type' => 'nullable',
            'owner_id' => 'nullable',
        ];
    }
}
