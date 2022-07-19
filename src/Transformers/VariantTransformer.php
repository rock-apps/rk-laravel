<?php

namespace Rockapps\RkLaravel\Transformers;

use Rockapps\RkLaravel\Models\Variant;

class VariantTransformer extends TransformerBase
{
    /**
     * A Fractal transformer.
     *
     * @param Variant $variant
     * @return array
     */
    public function transform(Variant $variant): array
    {
        $return = [

            ###### REPLACE-TRANSFORMER-START ######
            'color' => $variant->color,
            'created_at' => (string)$variant->created_at,
            'deleted_at' => (string)$variant->deleted_at,
            'description' => $variant->description,
            'icon' => $variant->icon,
            'icon_family' => $variant->icon_family,
            'id' => $variant->id,
            'image' => $variant->image,
            'name' => $variant->name,
            'sequence' => $variant->sequence,
            'style' => $variant->style,
            'type' => $variant->type,
            'updated_at' => (string)$variant->updated_at,
            'url' => $variant->url,
            'value' => $variant->value,
            'value_cast' => $variant->value_cast,
            'medias' => $this->transformMedias($variant),
            ###### REPLACE-TRANSFORMER-END ######
            'value' => $variant->getCastedValue(),
            'value_cast' => (string)strtoupper($variant->value_cast),
        ];

        return $return;
    }
}

