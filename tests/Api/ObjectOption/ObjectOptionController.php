<?php

namespace Rockapps\RkLaravel\Tests\Api\ObjectOption;

use Rockapps\RkLaravel\Models\ObjectOption;
use DB;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Rockapps\RkLaravel\Api\ControllerBase;

/**
 * @group ObjectOption
 *
 * ObjectOption API Requests
 */
class ObjectOptionController extends ControllerBase
{
    /**
     * Get All ObjectOption
     *
     * @param ObjectOptionIndexRequest $request
     * @return JsonResponse
     * @throws ValidationException
     * @transformerCollection \App\Transformers\ObjectOptionTransformer
     */
    public function index(ObjectOptionIndexRequest $request): JsonResponse
    {
        $object_options = ObjectOption::filter($request->all())->get();
        return $this->showAll($object_options);
    }

    /**
     * Create new ObjectOption
     *
     * Create a new ObjectOption description
     *
     * @param ObjectOptionSaveRequest $request
     * @return JsonResponse
     * @throws Exception
     * @transformer \App\Transformers\ObjectOptionTransformer
     */
    public function store(ObjectOptionSaveRequest $request): JsonResponse
    {
        DB::beginTransaction();
        $user = \Auth::getUser();

        $object_option = new ObjectOption($request->except('medias_upload'));
        $object_option->save();
        $this->addMedias($object_option, $request->get('medias_upload'));
        DB::commit();

        return $this->showOne($object_option, 201);
    }

    /**
     * Get specific ObjectOption
     *
     * @transformer \App\Transformers\ObjectOptionTransformer
     * @queryParam ObjectOption required The id of the ObjectOption.
     * @param int $id
     * @return JsonResponse
     */
    public function show($id): JsonResponse
    {
        /** @varObjectOption$object_option */
        $object_option = ObjectOption::filter()->findOrFail($id);
        return $this->showOne($object_option, 200);
    }

    /**
     * Update ObjectOption
     *
     * @transformer \App\Transformers\ObjectOptionTransformer
     * @queryParam ObjectOption required The id of the ObjectOption.
     * @param ObjectOptionSaveRequest $request
     * @param int $id
     * @return JsonResponse
     * @throws Exception
     */
    public function update(ObjectOptionSaveRequest $request, $id): JsonResponse
    {
        DB::beginTransaction();
        /** @var ObjectOption $object_option */
        $object_option = ObjectOption::filter()->findOrFail($id);
        $object_option->fill($request->except('medias_upload'));
        $object_option->save();
        $this->addMedias($object_option, $request->get('medias_upload'));
        DB::commit();

        return $this->showOne($object_option, 200);
    }

    /**
     * Delete ObjectOption
     *
     * @param int $id
     * @queryParam ObjectOption required The id of the ObjectOption.
     * @return JsonResponse
     * @urlParam ObjectOption required ObjectOption ID
     * @throws Exception
     */
    public function destroy($id): JsonResponse
    {
        /** @varObjectOption$object_option */
        $object_option = ObjectOption::filter()->findOrFail($id);
        $object_option->delete();

        return $this->successDelete();
    }

}
