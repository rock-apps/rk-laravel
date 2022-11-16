<?php

namespace Rockapps\RkLaravel\Api\Faker;

use Dingo\Api\Http\Request;
use Exception;
use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\Models\ModelBase;
use Rockapps\RkLaravel\Services\FakerService;

/**
 * @resource Faker
 * @group Faker
 *
 * Faker API Requests
 */
class FakerController extends ControllerBase
{
    /**
     * Get Image in Base64
     *
     * @authenticated
     * @queryParam type optional
     * @return \Illuminate\Http\JsonResponse
     * @throws Exception
     * @response { "image" : "base64" }
     */
    public function getImage(Request $request): \Illuminate\Http\JsonResponse
    {
        $type = $request->get('type');

        return $this->successResponse([
            'image' => FakerService::getImageBase64($type)
        ]);
    }

    /**
     * @param Request $request
     * @queryParam model string Nome do objeto Ex.: \App\Models\Product
     * @queryParam states string Nome dos states que serão utilizados na factory. Utilizar ',' para separar os states. Ex.: physical,iap
     * @queryParam create bool Opção para criar o modelo na base
     * @queryParam attributes array Atributos do modelo. Ex: attributes[name] = Nome do Produto
     * @return \Illuminate\Http\JsonResponse
     */
    public function getModel(Request $request): \Illuminate\Http\JsonResponse
    {
        $model = $request->get('model');
        $attributes = $request->get('attributes', []);
        $create = $request->get('create', false);
        $states = array_filter(explode(',', $request->get('states')));

        /** @var ModelBase $model */
        return $this->showData(collect($model::factory($attributes, 1, $states, $create)->toArray()));
    }

}
