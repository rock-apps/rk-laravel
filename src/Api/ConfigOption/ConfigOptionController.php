<?php

namespace Rockapps\RkLaravel\Api\ConfigOption;

use DB;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\Models\ConfigOption;

/**
 * @group ConfigOption
 *
 * ConfigOption API Requests
 */
class ConfigOptionController extends ControllerBase
{
    /**
     * Get All ConfigOption
     *
     * @param ConfigOptionIndexRequest $request
     * @return JsonResponse
     * @throws ValidationException
     * @transformerCollection \Rockapps\RkLaravel\Transformers\ConfigOptionTransformer
     */
    public function index(ConfigOptionIndexRequest $request)
    {
        $config_options = ConfigOption::filter($request->all())->get();
        return $this->showAll($config_options);
    }

    /**
     * Create new ConfigOption
     *
     * Create a new ConfigOption description
     *
     * @param ConfigOptionSaveRequest $request
     * @return JsonResponse
     * @throws Exception
     * @transformer \Rockapps\RkLaravel\Transformers\ConfigOptionTransformer
     */
    public function store(ConfigOptionSaveRequest $request)
    {
        DB::beginTransaction();
        $user = \Auth::getUser();

        $config_option = new ConfigOption($request->except('medias_upload'));
        $config_option->save();
        $this->addMedias($config_option, $request->get('medias_upload'));
        DB::commit();

        return $this->showOne($config_option, 201);
    }

    /**
     * Get specific ConfigOption
     *
     * @transformer \Rockapps\RkLaravel\Transformers\ConfigOptionTransformer
     * @queryParam ConfigOption required The id of the ConfigOption.
     * @param int $id
     * @return JsonResponse
     */
    public function show($id)
    {
        /** @varConfigOption$config_option */
        $config_option = ConfigOption::filter()->findOrFail($id);
        return $this->showOne($config_option);
    }

    /**
     * Update ConfigOption
     *
     * @transformer \Rockapps\RkLaravel\Transformers\ConfigOptionTransformer
     * @queryParam ConfigOption required The id of the ConfigOption.
     * @param ConfigOptionSaveRequest $request
     * @param int $id
     * @return JsonResponse
     * @throws Exception
     */
    public function update(ConfigOptionSaveRequest $request, $id)
    {
        DB::beginTransaction();
        /** @var ConfigOption $config_option */
        $config_option = ConfigOption::filter()->findOrFail($id);
        $config_option->fill($request->except('medias_upload'));
        $config_option->save();
        $this->addMedias($config_option, $request->get('medias_upload'));
        DB::commit();

        return $this->showOne($config_option);
    }

    /**
     * Delete ConfigOption
     *
     * @param int $id
     * @queryParam ConfigOption required The id of the ConfigOption.
     * @return JsonResponse
     * @urlParam ConfigOption required ConfigOption ID
     * @throws Exception
     */
    public function destroy($id)
    {
        /** @varConfigOption$config_option */
        $config_option = ConfigOption::filter()->findOrFail($id);
        $config_option->delete();

        return $this->successDelete();
    }

}
