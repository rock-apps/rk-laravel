<?php

namespace Rockapps\RkLaravel\Transformers;

use Rockapps\RkLaravel\Models\ObjectOption;

class ObjectOptionTransformer extends TransformerBase
{
    /**
     * A Fractal transformer.
     *
     * @param ObjectOption $object_option
     * @return array
     */
    public function transform(ObjectOption $object_option): array
    {
        $return = [

            ###### REPLACE-TRANSFORMER-START ######
		'config_option_id' => $object_option->config_option_id,
		'created_at' => (string) $object_option->created_at,
		'id' => $object_option->id,
		'object_id' => $object_option->object_id,
		'object_type' => $object_option->object_type,
		'option_name' => $object_option->option_name,
		'updated_at' => (string) $object_option->updated_at,
		'medias' => $this->transformMedias($object_option),
		###### REPLACE-TRANSFORMER-END ######
		'object_name' => $object_option->object_name,
            'config_option' => $object_option->configOption->transform(),
            'name' => $object_option->configOption->name,
        ];

        return $return;
    }
}

