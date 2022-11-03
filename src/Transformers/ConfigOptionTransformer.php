<?php

namespace Rockapps\RkLaravel\Transformers;

use Rockapps\RkLaravel\Models\ConfigOption;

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
            'active' => $config_option->active,
            'back_color' => $config_option->back_color,
            'color' => $config_option->color,
            'company_id' => $config_option->company_id,
            'created_at' => (string) $config_option->created_at,
            'deleted_at' => (string) $config_option->deleted_at,
            'description' => $config_option->description,
            'icon' => $config_option->icon,
            'icon_family' => $config_option->icon_family,
            'id' => $config_option->id,
            'image' => $config_option->image,
            'meta' => $config_option->meta,
            'name' => $config_option->name,
            'object_type' => $config_option->object_type,
            'parent_id' => $config_option->parent_id,
            'readonly' => $config_option->readonly,
            'sequence' => $config_option->sequence,
            'short_name' => $config_option->short_name,
            'slug' => $config_option->slug,
            'system' => $config_option->system,
            'tenant_id' => $config_option->tenant_id,
            'type' => $config_option->type,
            'updated_at' => (string) $config_option->updated_at,
            'user_id' => $config_option->user_id,
            'medias' => $this->transformMedias($config_option),
            ###### REPLACE-TRANSFORMER-END ######
            '_class' => get_class($config_option),
        ];

        return $return;
    }
}

