<?php

namespace Rockapps\RkLaravel\Transformers;

use Rockapps\RkLaravel\Models\Product;
use Rockapps\RkLaravel\Models\Category;
use Rockapps\RkLaravel\Transformers\CategoryTransformer;
use Rockapps\RkLaravel\Transformers\TransformerBase;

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
            'id' => (int)$product->id,
            'name' => (string)($product->name ? $product->name : $product->category->name),
            'comments' => (string)$product->comments,
            'active' => (bool)$product->active,
            'unit_value' => (float)$product->unit_value,
            'company_id' => (integer)$product->company_id,
            'categories' => $product->categories->map(function (Category $cat) {
                return $cat->transform(CategoryTransformer::class);
            }),
            'medias' => $this->transformMedias($product),
            'created_at' => (string)$product->created_at,
            'updated_at' => (string)$product->updated_at,
            'deleted_at' => isset($product->deleted_at) ? (string)$product->deleted_at : null,
        ];
    }
}
