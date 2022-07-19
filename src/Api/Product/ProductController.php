<?php

namespace Rockapps\RkLaravel\Api\Product;


use DB;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;
use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\Models\Product;
use Rockapps\RkLaravel\Transformers\ProductTransformer;
use Spatie\MediaLibrary\Exceptions\FileCannotBeAdded;
use Spatie\MediaLibrary\Exceptions\FileCannotBeAdded\DiskDoesNotExist;
use Spatie\MediaLibrary\Exceptions\FileCannotBeAdded\FileDoesNotExist;
use Spatie\MediaLibrary\Exceptions\FileCannotBeAdded\FileIsTooBig;
use Spatie\MediaLibrary\Exceptions\FileCannotBeAdded\InvalidBase64Data;

/**
 * @group Product
 *
 */
class ProductController extends ControllerBase
{
    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return JsonResponse
     * @throws ValidationException
     */
    public function index(Request $request): JsonResponse
    {
        $class = config('rk-laravel.product.model', Product::class);
        $products = $class::filter($request->all())->get();

        return $this->showAll($products, 200, config('rk-laravel.product.transformer', ProductTransformer::class));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param ProductSaveRequest $request
     * @return JsonResponse|Response
     * @throws FileCannotBeAdded
     * @throws DiskDoesNotExist
     * @throws FileDoesNotExist
     * @throws FileIsTooBig
     * @throws InvalidBase64Data
     */
    public function store(ProductSaveRequest $request)
    {
        DB::beginTransaction();

        /** @var Product $product */
        $class = config('rk-laravel.product.model', Product::class);
        $product = new $class();
        $product->fill($request->except(['medias_upload', 'image_upload', 'variants']));
        $product->save();
        $this->syncVariants($product->variants(), $request->get('variants'), $class);
        $this->addMedias($product, $request->get('medias_upload'));
        if ($request->has('image_upload')) {
            $product->image = $this->addMedia($product, $request->get('image_upload'));
        }
        $product->save();

        $product->syncCategories($request->get('categories'));

        DB::commit();
        return $this->showOne($product, 201, config('rk-laravel.product.transformer', ProductTransformer::class));
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return JsonResponse|Response
     */
    public function show($id)
    {
        /** @var Product $product */
        $class = config('rk-laravel.product.model', Product::class);
        $product = $class::filter()->findOrFail($id);
        return $this->showOne($product, 200, config('rk-laravel.product.transformer', ProductTransformer::class));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param int $id
     * @return JsonResponse|Response
     * @throws FileCannotBeAdded
     * @throws DiskDoesNotExist
     * @throws FileDoesNotExist
     * @throws FileIsTooBig
     * @throws InvalidBase64Data
     */
    public function update(Request $request, $id)
    {
        DB::beginTransaction();
        /** @var Product $product */
        $class = config('rk-laravel.product.model', Product::class);
        $product = $class::filter()->findOrFail($id);

        $product->fill($request->except(['medias_upload', 'image_upload', 'variants']));

        if ($request->has('image_upload')) {
            $product->image = $this->addMedia($product, $request->get('image_upload'));
        }
        $product->save();

        $this->addMedias($product, $request->get('medias_upload'));

        if ($request->has('variants')) {
            $this->syncVariants($product->variants(), $request->get('variants'), $class);
        }
        if ($request->has('categories')) {
            $product->syncCategories($request->get('categories'));
        }

        DB::commit();
        return $this->showOne($product, 200, config('rk-laravel.product.transformer', ProductTransformer::class));
    }

    /**
     * Store a new children for the product
     *
     * @param ProductChildrenSaveRequest $request
     * @param int $id
     * @return JsonResponse
     *
     * @throws FileCannotBeAdded
     * @throws DiskDoesNotExist
     * @throws FileDoesNotExist
     * @throws FileIsTooBig
     * @throws InvalidBase64Data
     * @throws Exception
     * @queryParam Product required The id of the Product [Produto deve ser um produto PAI].
     */
    public function saveChildren(ProductChildrenSaveRequest $request, $id): JsonResponse
    {
        $product = Product::filter()->whereNull('parent_id')->findOrFail($id);

        \DB::beginTransaction();
        $product->attachChildrenProduct($request->get('products'));
        $product->refresh();
        if ($request->get('medias_upload')) {
            $this->addMedias($product, $request->get('medias_upload'));
        }
        \DB::commit();

        return $this->showOne($product, 201);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return JsonResponse|Response
     * @throws Exception
     */
    public function destroy($id)
    {
        $class = config('rk-laravel.product.model', Product::class);
        $product = $class::filter()->findOrFail($id);
        $product->active = false;
        $product->save();
        $product->delete();

        return $this->successDelete();
    }
}
