<?php

namespace Rockapps\RkLaravel\Api\Audit;

use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\Models\Audit;

/**
 * @group Audit
 *
 * Audit API Requests
 */
class AuditController extends ControllerBase
{
    /**
     * Get All Audit
     *
     * @param AuditIndexRequest $request
     * @return JsonResponse
     * @throws ValidationException
     * @transformerCollection \Rockapps\RkLaravel\Transformers\AuditTransformer
     */
    public function index(AuditIndexRequest $request): JsonResponse
    {
        $audits = Audit::filter($request->all())->get();
        return $this->showAll($audits);
    }


    /**
     * Get specific Audit
     *
     * @transformer \Rockapps\RkLaravel\Transformers\AuditTransformer
     * @queryParam Audit required The id of the Audit.
     * @param int $id
     * @return JsonResponse
     */
    public function show($id): JsonResponse
    {
        /** @varAudit$audit */
        $audit = Audit::filter()->findOrFail($id);
        return $this->showOne($audit, 200);
    }

}
