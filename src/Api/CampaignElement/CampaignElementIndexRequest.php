<?php

namespace App\Api\CampaignElement;

use Rockapps\RkLaravel\Api\RequestBase;

/**
 * @bodyParam name string required
 */
class CampaignElementIndexRequest extends RequestBase
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'nullable|string',
        ];
    }
}
