<?php

namespace Rockapps\RkLaravel\Api\Payment;

use Rockapps\RkLaravel\Api\RequestBase;
use Rockapps\RkLaravel\Models\Payment;

/**
 * @bodyParam payer_id required numeric
 * @bodyParam payer_type required string
 * @bodyParam purchaseable_id nullable numeric
 * @bodyParam purchaseable_type nullable string
 * @bodyParam value required numeric gt:0
 * @bodyParam gateway required string in:CASHPAGARME_CCPAGARME_BOLETOFATURABANK_TRANSFER
 * @bodyParam comments_operator nullable string
 * @bodyParam credit_card_id nullable numeric
 * @bodyParam address_id nullable numeric
 */
class PaymentSaveRequest extends RequestBase
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return Payment::getRulesRequest();
    }
}
