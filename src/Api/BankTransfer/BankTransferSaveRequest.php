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
            'gateway' => 'required',
            'bank_account_id' => 'nullable',
            'transfered_id' => 'required',
            'transfered_type' => 'required',
//            'type' => 'required',
            'status' => 'required',
//            'fee' => 'required|numeric|min:0',
            'value' => 'required|numeric|min:0',
            'payment_id' => 'nullable|numeric|exists:payments',
        ];
    }
}
