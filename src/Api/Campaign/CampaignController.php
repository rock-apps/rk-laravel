<?php

namespace Rockapps\RkLaravel\Api\Campaign;

use DB;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\Models\Campaign;
use Rockapps\RkLaravel\Models\CampaignElement;

/**
 * @group Campaign
 *
 * Campaign API Requests
 */
class CampaignController extends ControllerBase
{
    /**
     * Get All Campaign
     *
     * @param CampaignIndexRequest $request
     * @return JsonResponse
     * @throws ValidationException
     * @transformerCollection \Rockapps\Transformers\CampaignTransformer
     */
    public function index(CampaignIndexRequest $request)
    {
        $campaigns = Campaign::filter($request->all())->get();
        return $this->showAll($campaigns);
    }

    /**
     * Create new Campaign
     *
     * Create a new Campaign description
     *
     * @param CampaignSaveRequest $request
     * @return JsonResponse
     * @throws Exception
     * @transformer \Rockapps\Transformers\CampaignTransformer
     */
    public function store(CampaignSaveRequest $request)
    {
        DB::beginTransaction();
        $user = \Auth::getUser();

        $campaign = new Campaign($request->all());
        if ($user->company_id) $campaign->company_id = $user->company_id;
        $campaign->save();

        $campaign->syncRelationHasMany($request->get('elements'), 'elements',true);

        DB::commit();

        return $this->showOne($campaign, 201);
    }

    /**
     * Get specific Campaign
     *
     * @transformer \Rockapps\Transformers\CampaignTransformer
     * @queryParam Campaign required The id of the Campaign.
     * @param int $id
     * @return JsonResponse
     */
    public function show($id)
    {
        /** @varCampaign$campaign */
        $campaign = Campaign::filter()->findOrFail($id);
        return $this->showOne($campaign, 200);
    }

    /**
     * Update Campaign
     *
     * @transformer \Rockapps\Transformers\CampaignTransformer
     * @queryParam Campaign required The id of the Campaign.
     * @param CampaignSaveRequest $request
     * @param int $id
     * @return JsonResponse
     * @throws Exception
     */
    public function update(CampaignSaveRequest $request, $id)
    {
        DB::beginTransaction();
        /** @var Campaign $campaign */
        $campaign = Campaign::filter()->findOrFail($id);
        $campaign->fill($request->except('medias_upload'));
        $campaign->save();

        $campaign->syncRelationHasMany($request->get('elements'), 'elements',true);

        $this->addMedias($campaign, $request->get('medias_upload'));
        DB::commit();

        return $this->showOne($campaign, 200);
    }

    /**
     * Delete Campaign
     *
     * @param int $id
     * @queryParam Campaign required The id of the Campaign.
     * @return \Illuminate\Http\JsonResponse
     * @urlParam Campaign required CampaignID
     * @throws Exception
     */
    public function destroy($id)
    {
        /** @varCampaign$campaign */
        $campaign = Campaign::filter()->findOrFail($id);
        $campaign->delete();

        return $this->successDelete();
    }

}
