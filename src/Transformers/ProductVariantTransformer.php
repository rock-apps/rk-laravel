<?php

namespace Rockapps\RkLaravel\Transformers;

use Rockapps\RkLaravel\Models\ProductVariant;

class ProductVariantTransformer extends TransformerBase
{
    /**
     * A Fractal transformer.
     *
     * @param ProductVariant $product_variant
     * @return array
     */
    public function transform(ProductVariant $product_variant): array
    {
        $return = [

            ###### REPLACE-TRANSFORMER-START ######
		'created_at' => (string) $product_variant->created_at,
		'deleted_at' => (string) $product_variant->deleted_at,
		'id' => $product_variant->id,
		'product_id' => $product_variant->product_id,
		'updated_at' => (string) $product_variant->updated_at,
		'variant_id' => $product_variant->variant_id,
		'medias' => $this->transformMedias($product_variant),
		###### REPLACE-TRANSFORMER-END ######
        ];

        return $return;
    }
}

