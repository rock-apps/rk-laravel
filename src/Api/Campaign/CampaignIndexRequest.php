<?php

namespace Rockapps\RkLaravel\Api\Campaign;

use Rockapps\RkLaravel\Api\RequestBase;

/**
 * @bodyParam company numeric
 */
class CampaignIndexRequest extends RequestBase
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'company' => 'nullable|numeric',
        ];
    }
}
