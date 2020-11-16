<?php

namespace Rockapps\RkLaravel\Api\BankAccount;

use Rockapps\RkLaravel\Api\RequestBase;


/**
 * @bodyParam bank_code string required Código bancário ex 341
 * @bodyParam agencia string required Número da agência
 * @bodyParam agencia_dv string Dígito verificador da agência
 * @bodyParam conta string required Número da conta
 * @bodyParam conta_dv string Dígito verificador da conta
 * @bodyParam document_number integer required Número do documento CPF ou CNPJ
 * @bodyParam legal_name string required Nome da Pessoa Fìsica ou razão social do PJ
 * @bodyParam type string required Tipo de Conta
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
            'bank_code' => 'required',
            'agencia' => 'required',
            'agencia_dv' => 'nullable',
            'conta' => 'required',
            'conta_dv' => 'nullable',
            'document_number' => 'required',
            'legal_name' => 'required|string|max:30',
            'type' => 'required|in:conta_corrente,conta_poupanca,conta_corrente_conjunta,conta_poupanca_conjunta',
            'owner_type' => 'nullable',
            'owner_id' => 'nullable',
        ];
    }
}
