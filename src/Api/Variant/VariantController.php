<?php

namespace Rockapps\RkLaravel\Api\Variant;

use Auth;
use DB;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\Models\Variant;

/**
 * @group Variant
 *
 * Variant API Requests
 */
class VariantController extends ControllerBase
{
    /**
     * Get All Variant
     *
     * @param VariantIndexRequest $request
     * @return JsonResponse
     * @throws ValidationException
     * @transformerCollection \Rockapps\RkLaravel\Transformers\VariantTransformer
     */
    public function index(VariantIndexRequest $request): JsonResponse
    {
        $variants = Variant::filter($request->all())->get();
        return $this->showAll($variants);
    }

    /**
     * Create new Variant
     *
     * Create a new Variant description
     *
     * @param VariantSaveRequest $request
     * @return JsonResponse
     * @throws Exception
     * @transformer \Rockapps\RkLaravel\Transformers\VariantTransformer
     */
    public function store(VariantSaveRequest $request): JsonResponse
    {
        DB::beginTransaction();
        $user = Auth::getUser();

        $variant = new Variant($request->except('medias_upload'));
        $variant->save();
        $this->addMedias($variant, $request->get('medias_upload'));
        if ($request->has('image_upload')) {
            $variant->image = $this->addMedia($variant, $request->get('image_upload'));
            $variant->save();
        }
        DB::commit();

        return $this->showOne($variant, 201);
    }

    /**
     * Get specific Variant
     *
     * @transformer \Rockapps\RkLaravel\Transformers\VariantTransformer
     * @queryParam Variant required The id of the Variant.
     * @param int $id
     * @return JsonResponse
     */
    public function show($id): JsonResponse
    {
        /** @varVariant$variant */
        $variant = Variant::filter()->findOrFail($id);
        return $this->showOne($variant, 200);
    }

    /**
     * Update Variant
     *
     * @transformer \Rockapps\RkLaravel\Transformers\VariantTransformer
     * @queryParam Variant required The id of the Variant.
     * @param VariantSaveRequest $request
     * @param int $id
     * @return JsonResponse
     * @throws Exception
     */
    public function update(VariantSaveRequest $request, $id): JsonResponse
    {
        DB::beginTransaction();
        /** @var Variant $variant */
        $variant = Variant::filter()->findOrFail($id);
        $variant->fill($request->except('medias_upload'));
        $variant->save();
        $this->addMedias($variant, $request->get('medias_upload'));
        if ($request->has('image_upload')) {
            $variant->image = $this->addMedia($variant, $request->get('image_upload'));
            $variant->save();
        }
        DB::commit();

        return $this->showOne($variant, 200);
    }

    /**
     * Delete Variant
     *
     * @param int $id
     * @queryParam Variant required The id of the Variant.
     * @return JsonResponse
     * @urlParam Variant required Variant ID
     * @throws Exception
     */
    public function destroy($id): JsonResponse
    {
        /** @varVariant$variant */
        $variant = Variant::filter()->findOrFail($id);
        $variant->delete();

        return $this->successDelete();
    }

}
