<?php

namespace Rockapps\RkLaravel\Api\Product;

use Rockapps\RkLaravel\Api\RequestBase;

/**
 *
 * @bodyParam medias_upload file optional Imagens do produto
 * @bodyParam products array required Array de produtos.
 * @bodyParam products.product.name string required Nome do produto.
 * @bodyParam products.product.description string required Descrição do produto.
 * @bodyParam products.product.variants array required Array com ID's das variantes que deseja adicionar ao produto);
 */
class ProductChildrenSaveRequest extends RequestBase
{
    public function rules():array
    {
        return [
            'products' => 'required|array',
        ];
    }
}
