<?php

namespace Rockapps\RkLaravel\Api\Campaign;

use DB;
use Dingo\Api\Http\Request;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Models\Banner;
use Rockapps\RkLaravel\Models\Campaign;
use Rockapps\RkLaravel\Models\CampaignElement;
use Rockapps\RkLaravel\Models\CampaignHit;
use Rockapps\RkLaravel\Transformers\MediaTransformer;

/**
 * @group Campaign
 *
 * Campaign API Requests
 */
class CampaignController extends ControllerBase
{

    /**
     * Campaign View
     *
     * @bodyParam element_type
     * @bodyParam element_filters
     * @return JsonResponse
     * @throws Exception
     * @transformerCollection \Rockapps\RkLaravel\Transformers\CampaignTransformer
     */
    public function actionView(Request $request)
    {
        if (is_array($request->get('element_filters'))) {
            $filters = $request->get('element_filters');
        } else {
            $filters = json_decode($request->get('element_filters'), 1, 512, JSON_THROW_ON_ERROR);
        }

        if (!is_array($filters)) {
            $filters = $request->get('element_filters');
        }

        $campaign = Campaign::getRandomActive($request->get('element_type'));

        if (!$campaign) {
            return $this->showData(collect([]));
//            throw new ResourceException('Nenhuma campanha ativada');
        }

        /** @var CampaignElement $campaign_element */
        $campaign_element = $campaign->elements()->where('active', true)
            ->whereHasMorph('element', $request->get('element_type'), function (Builder $qq) use ($filters) {
                foreach ($filters as $key => $value) {
                    $qq->where($key, $value);
                }
                return $qq;
            })
            ->inRandomOrder()->first();
        if (!$campaign_element) {
            return $this->showData(collect([]));
//            throw new ResourceException('Nenhum elemento disponível na campanha');
        }

        $element = $campaign_element->element;
        if (!$element) {
            return $this->showData(collect([]));
        }

        DB::beginTransaction();

        $user = \Auth::getUser();
        $hit = new CampaignHit();
        $hit->user_id = $user->id ?? null;
        $hit->campaign_id = $campaign->id;
        $hit->method = CampaignHit::METHOD_VIEW;
        $hit->campaign_element_id = $campaign_element->id;
        $hit->element_id = $campaign_element->element_id;
        $hit->element_type = $campaign_element->element_type;
        $hit->ip = request()->ip();
        $hit->agent = request()->userAgent();
        $hit->save();

        DB::commit();

        $url_click = \App::make('url')->to("/v1/campaigns/action/click/{$campaign->id}/{$campaign_element->id}");
        $image = '';
        $position = '';
        $medias = '';

        if ($element instanceof Banner) {
            $image = (string)$element->image;
            $position = (string)$element->position;
            $medias = [];
            foreach ($element->media as $media) {
                $transformer = MediaTransformer::class;
                $medias[] = fractal($media, new $transformer())->toArray()['data'];
            }
        }

        return $this->showData(
            collect([
                'url_click' => $url_click,
                'image' => $image,
                'position' => $position,
                'medias' => $medias,
            ])
        );
    }

    /**
     * Campaign Click
     *
     * @queryParam campaign_id
     * @queryParam campaign_element_id
     * @return \Illuminate\Http\RedirectResponse
     * @transformerCollection \Rockapps\RkLaravel\Transformers\CampaignTransformer
     * @throws Exception
     */
    public function actionClick($campaign_id, $campaign_element_id)
    {
        DB::beginTransaction();

        /** @var Campaign $campaign */
        # TODO: Verificar se a campanha e elemento podem ser usados. Utilizar um service?
        $campaign = Campaign::findOrFail($campaign_id);

        /** @var CampaignElement $campaign_element */
        $campaign_element = CampaignElement::filter()->where('campaign_id', $campaign->id)->findOrFail(
            $campaign_element_id
        );

        $element = $campaign_element->element;
        if (!$element) {
            throw new ResourceException('O elemento não está disponível');
        }

        $user = \Auth::getUser();
        $hit = new CampaignHit();
        $hit->user_id = $user ? $user->id : null;
        $hit->campaign_id = $campaign->id;
        $hit->method = CampaignHit::METHOD_CLICK;
        $hit->campaign_element_id = $campaign_element->id;
        $hit->element_id = $campaign_element->element_id;
        $hit->element_type = $campaign_element->element_type;
        $hit->ip = request()->ip();
        $hit->agent = request()->userAgent();
        $hit->save();
        DB::commit();

        return \Redirect::away($campaign->url);
    }

    /**
     * Get All Campaign
     *
     * @param CampaignIndexRequest $request
     * @return JsonResponse
     * @throws ValidationException
     * @transformerCollection \Rockapps\RkLaravel\Transformers\CampaignTransformer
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
     * @transformer \Rockapps\RkLaravel\Transformers\CampaignTransformer
     */
    public function store(CampaignSaveRequest $request)
    {
        DB::beginTransaction();
        $user = \Auth::getUser();

        $campaign = new Campaign($request->all());
        if ($user->company_id) {
            $campaign->company_id = $user->company_id;
        }
        $campaign->save();

        $elements = collect($request->get('elements'))->map(function ($item) use ($campaign) {
            $item['campaign_id'] = $campaign->id;
            return $item;
        });
        $campaign->syncRelationHasMany($elements->toArray(), 'elements', true);

        DB::commit();

        return $this->showOne($campaign, 201);
    }

    /**
     * Get specific Campaign
     *
     * @transformer \Rockapps\RkLaravel\Transformers\CampaignTransformer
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
     * @transformer \Rockapps\RkLaravel\Transformers\CampaignTransformer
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

        $elements = collect($request->get('elements'))->map(function ($item) use ($campaign) {
            $item['campaign_id'] = $campaign->id;
            return $item;
        });
        $campaign->syncRelationHasMany($elements, 'elements', true);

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
