<?php

namespace Rockapps\RkLaravel\Api\BankTransfer;

use Rockapps\RkLaravel\Api\RequestBase;


/**
 * @bodyParam gateway string required
 * @bodyParam bank_account_id string
 * @bodyParam status string required
 * @bodyParam value float required
 * @bodyParam fee float required
 * @bodyParam transfered_id integer
 * @bodyParam transfered_type string
 *
 */
class BankTransferSaveRequest extends RequestBase
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [

            'gateway' => 'nullable',
            'bank_account_id' => 'nullable',
            'transfered_id' => 'nullable',
            'transfered_type' => 'nullable',
            'status' => 'nullable',
            'value' => 'required|numeric|min:0',
            'payment_id' => 'nullable|numeric|exists:payments',

//            'type' => 'required',
//            'fee' => 'required|numeric|min:0',
        ];
    }
}
