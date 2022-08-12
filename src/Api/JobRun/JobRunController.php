<?php

namespace Rockapps\RkLaravel\Api\JobRun;

use Exception;
use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\Models\JobRun;
use Rockapps\RkLaravel\Transformers\JobRunTransformer;

/**
 * @resource JobRun
 * @group JobRuns
 *
 * JobRun API Requests
 */
class JobRunController extends ControllerBase
{
    /**
     * Get All JobRuns
     *
     * @transformerCollection \Rockapps\RkLaravel\Transformers\JobRunTransformer
     * @param JobRunIndexRequest $request
     * @return \Illuminate\Http\JsonResponse
     * @authenticated
     */
    public function index(JobRunIndexRequest $request)
    {
        $JobRuns = JobRun::filter($request->all())->get();

        return $this->showAll($JobRuns, 200, JobRunTransformer::class);
    }

    /**
     * Get specific JobRun
     *
     * @authenticated
     * @transformer \Rockapps\RkLaravel\Transformers\JobRunTransformer
     * @queryParam id required The id of the payment.
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $payment = JobRun::filter()->findOrFail($id);

        return $this->showOne($payment, 200, JobRunTransformer::class);
    }

    /**
     * Delete JobRun
     *
     * @authenticated
     * @queryParam id required The id of the JobRun.
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     * @throws Exception
     * @response { "message" : "ok" }
     */
    public function destroy($id)
    {
        /** @var JobRun $JobRun */
        $JobRun = JobRun::filter()->findOrFail($id);

        $JobRun->delete();

        return $this->successDelete();
    }


}
