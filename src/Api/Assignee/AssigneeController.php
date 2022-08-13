<?php

namespace Rockapps\RkLaravel\Api\Assignee;

use DB;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\Models\Assignee;

/**
 * @group Assignee
 *
 * Assignee API Requests
 */
class AssigneeController extends ControllerBase
{
    /**
     * Get All Assignee
     *
     * @param AssigneeIndexRequest $request
     * @return JsonResponse
     * @throws ValidationException
     * @transformerCollection \Rockapps\RkLaravel\Transformers\AssigneeTransformer
     */
    public function index(AssigneeIndexRequest $request): JsonResponse
    {
        $assignees = Assignee::filter($request->all())->get();
        return $this->showAll($assignees);
    }

    /**
     * Create new Assignee
     *
     * Create a new Assignee description
     *
     * @param AssigneeSaveRequest $request
     * @return JsonResponse
     * @throws Exception
     * @transformer \Rockapps\RkLaravel\Transformers\AssigneeTransformer
     */
    public function store(AssigneeSaveRequest $request): JsonResponse
    {
        DB::beginTransaction();

        $assignee = new Assignee($request->except('medias_upload'));
        $assignee->save();
        $this->addMedias($assignee, $request->get('medias_upload'));
        DB::commit();

        return $this->showOne($assignee, 201);
    }

    /**
     * Get specific Assignee
     *
     * @transformer \Rockapps\RkLaravel\Transformers\AssigneeTransformer
     * @queryParam Assignee required The id of the Assignee.
     * @param int $id
     * @return JsonResponse
     */
    public function show($id): JsonResponse
    {
        /** @var Assignee $assignee */
        $assignee = Assignee::filter()->findOrFail($id);
        return $this->showOne($assignee);
    }

    /**
     * Update Assignee
     *
     * @transformer \Rockapps\RkLaravel\Transformers\AssigneeTransformer
     * @queryParam Assignee required The id of the Assignee.
     * @param AssigneeSaveRequest $request
     * @param int $id
     * @return JsonResponse
     * @throws Exception
     */
    public function update(AssigneeSaveRequest $request, $id): JsonResponse
    {
        DB::beginTransaction();
        /** @var Assignee $assignee */
        $assignee = Assignee::filter()->findOrFail($id);
        $assignee->fill($request->except('medias_upload'));
        $assignee->save();
        $this->addMedias($assignee, $request->get('medias_upload'));
        DB::commit();

        return $this->showOne($assignee);
    }

    /**
     * Delete Assignee
     *
     * @param int $id
     * @queryParam Assignee required The id of the Assignee.
     * @return JsonResponse
     * @urlParam Assignee required Assignee ID
     * @throws Exception
     */
    public function destroy($id): JsonResponse
    {
        /** @varAssignee$assignee */
        $assignee = Assignee::filter()->findOrFail($id);
        $assignee->delete();

        return $this->successDelete();
    }

}
