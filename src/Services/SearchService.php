<?php

namespace Rockapps\RkLaravel\Services;

use Dingo\Api\Http\Request;

class SearchService
{
    public static function run(Request $request)
    {
        return [];
//        return [
//            'users' => User::filter(['name' => $term])->orWhere('id', $term)->get()->map(function(User $user){
//                return $user->transform(UserSingleTransformer::class);
//            }),
//            'products' => \Rockapps\RkLaravel\Models\Product::filter(['name' => $term])->orWhere('id', $term)->get()->map(function(\Rockapps\RkLaravel\Models\Product $product){
//                return $product->transform(\Rockapps\RkLaravel\Transformers\ProductTransformer::class);
//            }),
//        ]

    }
}
