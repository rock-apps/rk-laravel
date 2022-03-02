<?php

namespace Rockapps\RkLaravel\Api\LogRequest;

use Exception;
use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\Models\LogRequest;
use Rockapps\RkLaravel\Transformers\LogRequestTransformer;

/**
 * @resource LogRequest
 * @group LogRequests
 *
 * LogRequest API Requests
 */
class LogRequestController extends ControllerBase
{
    /**
     * Get All LogRequests
     *
     * @transformerCollection \Rockapps\RkLaravel\Transformers\LogRequestTransformer
     * @param LogRequestIndexRequest $request
     * @return \Illuminate\Http\JsonResponse
     * @throws \Illuminate\Validation\ValidationException
     * @authenticated
     */
    public function index(LogRequestIndexRequest $request)
    {
        $LogRequests = LogRequest::filter($request->all())->get();

        return $this->showAll($LogRequests, 200, LogRequestTransformer::class);
    }

    /**
     * Get specific LogRequest
     *
     * @authenticated
     * @transformer \Rockapps\RkLaravel\Transformers\LogRequestTransformer
     * @queryParam id required The id of the payment.
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $payment = LogRequest::filter()->whereId($id)->firstOrFail();

        return $this->showOne($payment, 200, LogRequestTransformer::class);
    }

    /**
     * Delete LogRequest
     *
     * @authenticated
     * @queryParam id required The id of the LogRequest.
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     * @throws Exception
     * @response { "message" : "ok" }
     */
    public function destroy($id)
    {
        /** @var LogRequest $LogRequest */
        $LogRequest = LogRequest::filter()->where('id', $id)->firstOrFail();

        $LogRequest->delete();

        return $this->successDelete();
    }


}
