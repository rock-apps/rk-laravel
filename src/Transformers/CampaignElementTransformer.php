<?php

namespace Rockapps\RkLaravel\Transformers;

use Rockapps\RkLaravel\Models\CampaignElement;
use Rockapps\RkLaravel\Transformers\TransformerBase;

class CampaignElementTransformer extends TransformerBase
{
    /**
     * A Fractal transformer.
     *
     * @param CampaignElement $campaign_element
     * @return array
     */
    public function transform(CampaignElement $campaign_element)
    {
        $return = [
            'id' => (int)$campaign_element->id,
            'prop' => (string)$campaign_element->prop,
            'prop' => (float)$campaign_element->prop,
            'prop' => (boolean)$campaign_element->prop,
            'created_at' => (string)$campaign_element->created_at,
            'updated_at' => (string)$campaign_element->created_at,
        ];

        return $return;
    }
}

