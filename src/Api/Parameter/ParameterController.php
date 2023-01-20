<?php

namespace Rockapps\RkLaravel\Api\Parameter;

use Exception;
use Illuminate\Http\JsonResponse;
use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Models\Parameter;
use Rockapps\RkLaravel\Transformers\ParameterTransformer;

/**
 * @group Parameter
 *
 * System API Requests
 */
class ParameterController extends ControllerBase
{
    /**
     * Get All Parameters
     *
     * @transformerCollection \Rockapps\RkLaravel\Transformers\ParameterTransformer
     * @param ParameterIndexRequest $request
     * @return JsonResponse
     * @authenticated
     * @throws Exception
     */
    public function index(ParameterIndexRequest $request)
    {
        /** @var $parameters Parameter[] */
        if (count($request->all())) {
            $parameters = Parameter::filter($request->all())->get();
        } else {
            $parameters = cache()->remember(
                'parameters.all',
                config('rk-laravel.cache.parameters.ttl', 60),
                function () use ($request) {
                    return Parameter::filter($request->all())->get();
                }
            );
        }

        if ($request->get('as_key_value')) {
//            dd(1);
            $return = ['id' => 1];
            foreach ($parameters as $parameter) {
                $return[$parameter->key] = $parameter->getCastedValue();
            }
            return $this->showData(collect($return));
        }

        return $this->showAll($parameters, 200, ParameterTransformer::class);
    }

    /**
     * Get All Parameters
     *
     * @transformerCollection \Rockapps\RkLaravel\Transformers\ParameterTransformer
     * @param ParameterIndexRequest $request
     * @return JsonResponse
     * @authenticated
     * @throws Exception
     */
    public function indexKv(ParameterIndexRequest $request)
    {
        /** @var $parameters Parameter[] */
        if (count($request->all())) {
            $parameters = Parameter::filter($request->all())->get();
        } else {
            $parameters = cache()->remember(
                'parameters.all',
                config('rk-laravel.cache.parameters.ttl', 60),
                function () use ($request) {
                    return Parameter::filter($request->all())->get();
                }
            );
        }

        $return = ['id' => 1];
        foreach ($parameters as $parameter) {
            $return[$parameter->key] = $parameter->getCastedValue();
        }
        return $this->showData(collect($return));
    }

    /**
     * Update Parameter
     *
     * @authenticated
     * @transformer \Rockapps\RkLaravel\Transformers\ParameterTransformer
     * @param ParameterSaveRequest $request
     * @param int $id
     * @return JsonResponse
     * @queryParam id required The id of the parameter.
     */
    public function update(ParameterSaveRequest $request, $id)
    {
        /** @var Parameter $parameter */
        $parameter = Parameter::findOrFail($id);

        $parameter->fill($request->all());
        $parameter->save();

        return $this->showOne($parameter, 200, ParameterTransformer::class);
    }

    public function updateKv(ParameterSaveRequest $request)
    {
        foreach ($request->all() as $k => $value) {
            /** @var Parameter $parameter */
            $parameter = Parameter::where('key', $k)->firstOrFail();
//            if(!$parameter) throw new ResourceException("Parâmetro $k não encontrado");
            $parameter->fillCasted($value);
            $parameter->save();
        }

        $return = ['id' => 1];
        foreach (Parameter::all() as $parameter) {
            $return[$parameter->key] = $parameter->getCastedValue();
        }
        return $this->showData(collect($return));
    }

    /**
     * Get specific Parameter
     *
     * @authenticated
     * @transformer \Rockapps\RkLaravel\Transformers\ParameterTransformer
     * @queryParam id required The id of the payment.
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $parameter = Parameter::filter()->whereId($id)->firstOrFail();

        return $this->showOne($parameter, 200, ParameterTransformer::class);
    }

}
