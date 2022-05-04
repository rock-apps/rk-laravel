<?php

namespace Rockapps\RkLaravel\Transformers;

use Rockapps\RkLaravel\Models\ConfigOption;
use Rockapps\RkLaravel\Transformers\TransformerBase;

class ConfigOptionTransformer extends TransformerBase
{
    /**
     * A Fractal transformer.
     *
     * @param ConfigOption $config_option
     * @return array
     */
    public function transform(ConfigOption $config_option)
    {
        $return = [

            ###### REPLACE-TRANSFORMER-START ######
		'id' => $config_option->id,
		'slug' => $config_option->slug,
		'type' => $config_option->type,
		'name' => $config_option->name,
		'short_name' => $config_option->short_name,
		'object_type' => $config_option->object_type,
		'description' => $config_option->description,
		'active' => $config_option->active,
		'system' => $config_option->system,
		'readonly' => $config_option->readonly,
		'color' => $config_option->color,
		'back_color' => $config_option->back_color,
		'icon' => $config_option->icon,
		'icon_family' => $config_option->icon_family,
		'parent_id' => $config_option->parent_id,
		'image' => $config_option->image,
		'sequence' => $config_option->sequence,
		'meta' => $config_option->meta,
		'company_id' => $config_option->company_id,
		'tenant_id' => $config_option->tenant_id,
		'user_id' => $config_option->user_id,
		'deleted_at' => (string) $config_option->deleted_at,
		'created_at' => (string) $config_option->created_at,
		'updated_at' => (string) $config_option->updated_at,
		'medias' => $this->transformMedias($config_option),
		###### REPLACE-TRANSFORMER-END ######
        ];

        return $return;
    }
}

