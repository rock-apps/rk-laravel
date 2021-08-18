<?php

namespace Rockapps\RkLaravel\Api\PaymentMethod;

use Rockapps\RkLaravel\Api\RequestBase;

/**
 * @bodyParam gateway required
 * @bodyParam method required
 * @bodyParam gateway_key nullable
 * @bodyParam gateway_secret nullable
 * @bodyParam gateway_sandbox required bool
 * @bodyParam bank_account_id nullable
 * @bodyParam active required bool
 * @bodyParam image nullable
 * @bodyParam title required
 * @bodyParam description nullable
 * @bodyParam company_id nullable
 */
class PaymentMethodSaveRequest extends RequestBase
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'gateway' => 'required',
            'method' => 'required',
            'gateway_key' => 'nullable',
            'gateway_secret' => 'nullable',
            'gateway_sandbox' => 'nullable|bool',
            'bank_account_id' => 'nullable|exists:bank_accounts,id',
            'active' => 'required|bool',
            'image' => 'nullable',
            'title' => 'required',
            'description' => 'nullable',
            'company_id' => 'nullable',
        ];
    }
}
