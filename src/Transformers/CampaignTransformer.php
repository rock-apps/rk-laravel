<?php

namespace Rockapps\RkLaravel\Transformers;

use Rockapps\RkLaravel\Models\Campaign;
use Rockapps\RkLaravel\Transformers\TransformerBase;

class CampaignTransformer extends TransformerBase
{
    /**
     * A Fractal transformer.
     *
     * @param Campaign $campaign
     * @return array
     */
    public function transform(Campaign $campaign)
    {
        $return = [
            'id' => (int)$campaign->id,
            'prop' => (string)$campaign->prop,
            'prop' => (float)$campaign->prop,
            'prop' => (boolean)$campaign->prop,
            'created_at' => (string)$campaign->created_at,
            'updated_at' => (string)$campaign->created_at,
        ];

        return $return;
    }
}

