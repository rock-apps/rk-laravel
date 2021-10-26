<?php

namespace App\Api\CampaignElement;
<?php

namespace App\Api\CampaignElement;

use Rockapps\RkLaravel\Api\RequestBase;

/**
 * @bodyParam name string required
 */
class CampaignElementSaveRequest extends RequestBase
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required|string',
        ];
    }
}

