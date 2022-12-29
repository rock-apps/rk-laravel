<?php

namespace Rockapps\RkLaravel\Api\JobRun;

use Exception;
use Illuminate\Http\JsonResponse;
use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Table;
use Rockapps\RkLaravel\Metrics\MetricsTable;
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
     * @return JsonResponse
     * @authenticated
     */
    public function index(JobRunIndexRequest $request): JsonResponse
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
     * @return JsonResponse
     */
    public function show($id): JsonResponse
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
     * @return JsonResponse
     * @throws Exception
     * @response { "message" : "ok" }
     */
    public function destroy($id): JsonResponse
    {
        /** @var JobRun $JobRun */
        $JobRun = JobRun::filter()->findOrFail($id);

        $JobRun->delete();

        return $this->successDelete();
    }


}
