<?php

namespace App\Api\V1\Controllers\System;

use App\Api\V1\Controllers\ApiController;
use App\Api\V1\Requests\Parameter\ParameterIndexRequest;
use App\Api\V1\Requests\Parameter\ParameterSaveRequest;
use App\Constants\ParameterKeys;
use App\Models\Parameter;
use Exception;
use Illuminate\Http\JsonResponse;
use ReflectionException;
use Request;

/**
 * @group Parameter
 *
 * System API Requests
 */
class ParameterController extends ApiController
{

    /**
     * Get All Parameters by Key
     *
     * [ADMIN]
     *
     * @return JsonResponse
     * @authenticated
     * @throws ReflectionException
     */
    public function indexKeys()
    {
        $return = [];

        foreach (ParameterKeys::ALL() as $item) {
            $return[] = [
                'key' => $item,
                'value' => $item,
                'label' => $item,
            ];
        }

        return $this->showAll(collect($return));
    }

    /**
     * Get All Parameters grouped by Key
     *
     * [ADMIN]
     *
     * @transformerCollection \App\Transformers\ParameterTransformer
     * @param Request $request
     * @param $key
     * @return JsonResponse
     * @authenticated
     */
    public function indexByKey(Request $request, $key)
    {
        $query = Parameter::query()->where('key', $key)->orderBy('value');
        $archived = $request::get('archived', 1);
        if ($archived !== null) {
            $query->where('archived', '=', (integer)$archived);
        }
        $parameters = $query->get();

        return $this->showAll($parameters, 200);
    }

    /**
     * Get All Parameters
     *
     * [ADMIN]
     *
     * @transformerCollection \App\Transformers\ParameterTransformer
     * @param ParameterIndexRequest $request
     * @return JsonResponse
     * @authenticated
     * @throws Exception
     */
    public function index(ParameterIndexRequest $request)
    {
        $keys = explode(',', $request->get('keys'));

        if ($keys && $keys[0]) {
            $parameters = Parameter::whereIn('key', $keys)->get();
        } else {
            $parameters = cache()->remember('parameters.all', ParameterKeys::CACHE_TTL, function () {
                return Parameter::all();
            });
        }



        return $this->showAll($parameters);
    }

    /**
     * Create new Parameter
     *
     * [ADMIN]
     * Create a new parameter description
     *
     * @transformer \App\Transformers\ParameterTransformer
     * @authenticated
     * @param ParameterSaveRequest $request
     * @return JsonResponse
     */
    public function store(ParameterSaveRequest $request)
    {
        $parameter = new Parameter($request->all());

        $parameter->save();

        return $this->showOne($parameter, 201);
    }

    /**
     * Get specific Parameter
     *
     * [ADMIN]
     *
     * @authenticated
     * @transformer \App\Transformers\ParameterTransformer
     * @queryParam id required The id of the parameter.
     * @param int $id
     * @return JsonResponse
     */
    public function show($id)
    {
        /** @var Parameter $parameter */
        $parameter = Parameter::findOrFail($id);

        if (!$parameter) Parameter::throwNotFound();

        return $this->showOne($parameter, 200);
    }

    /**
     * Update Parameter
     *
     * [ADMIN]
     *
     * @authenticated
     * @transformer \App\Transformers\ParameterTransformer
     * @param ParameterSaveRequest $request
     * @queryParam id required The id of the parameter.
     * @param int $id
     * @return JsonResponse
     */
    public function update(ParameterSaveRequest $request, $id)
    {
        /** @var Parameter $parameter */
        $parameter = Parameter::findOrFail($id);

        $parameter->fill($request->all());
        $parameter->save();

        return $this->showOne($parameter, 200);
    }

    /**
     * Delete Parameter
     *
     * [ADMIN]
     *
     * @authenticated
     * @queryParam id required The id of the parameter.
     * @param int $id
     * @return JsonResponse
     * @throws Exception
     * @response { "message" : "ok" }
     */
    public function destroy($id)
    {
        /** @var Parameter $parameter */
        $parameter = Parameter::findOrFail($id);

        $parameter->delete();

        return $this->successDelete();
    }

}
