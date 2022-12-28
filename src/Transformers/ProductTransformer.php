<?php

namespace Rockapps\RkLaravel\Transformers;

use Rockapps\RkLaravel\Models\Category;
use Rockapps\RkLaravel\Models\Product;
use Rockapps\RkLaravel\Models\Variant;

class ProductTransformer extends TransformerBase
{
    /**
     * A Fractal transformer.
     *
     * @param Product $product
     * @return array
     */
    public function transform(Product $product)
    {
        return [
            ###### REPLACE-TRANSFORMER-START ######
		'active' => $product->active,
		'active_android' => $product->active_android,
		'active_ios' => $product->active_ios,
		'apple_product_id' => $product->apple_product_id,
		'balance' => $product->balance,
		'barcode' => $product->barcode,
		'company_id' => $product->company_id,
		'created_at' => (string) $product->created_at,
		'deleted_at' => (string) $product->deleted_at,
		'description' => $product->description,
		'dimension_depth' => $product->dimension_depth,
		'dimension_height' => $product->dimension_height,
		'dimension_width' => $product->dimension_width,
		'google_product_id' => $product->google_product_id,
		'id' => $product->id,
		'image' => $product->image,
		'instance' => $product->instance,
		'main_product_id' => $product->main_product_id,
		'name' => $product->name,
		'parent_id' => $product->parent_id,
		'sku' => $product->sku,
		'type' => $product->type,
		'unit_value' => $product->unit_value,
		'updated_at' => (string) $product->updated_at,
		'variation_property' => $product->variation_property,
		'variation_value' => $product->variation_value,
		'virtual_units_release' => $product->virtual_units_release,
		'weight' => $product->weight,
		'medias' => $this->transformMedias($product),
		###### REPLACE-TRANSFORMER-END ######
            'name' => (string)($product->name ?: $product->category->name),
            'categories' => $product->categories->map(function (Category $cat) {
                return $cat->transform(CategoryTransformer::class);
            }),
            'variants' => $product->variants->map(function (Variant $v) {
                return $v->transform(VariantSingleTransformer::class);
            }),
            'type_name' => Product::TYPE_NAME[$product->type] ?? $product->type,
        ];
    }
}
