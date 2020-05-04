<?php

namespace Rockapps\RkLaravel\Api\Plan;

use Rockapps\RkLaravel\Api\RequestBase;
use Rockapps\RkLaravel\Models\Plan;

/**
 * @bodyParam value required numeric,
 * @bodyParam name required
 * @bodyParam gateway required string,
 * @bodyParam days required numeric,
 * @bodyParam trial_days required numeric,
 * @bodyParam payment_method nullable string,
 * @bodyParam color nullable string,
 * @bodyParam charges nullable numeric,
 * @bodyParam installments required numeric,
 * @bodyParam active required boolean,
 * @bodyParam invoice_reminder required numeric,
 * @bodyParam comments_operator nullable string,
 */
class PlanSaveRequest extends RequestBase
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return Plan::getRulesRequest();
    }
}
