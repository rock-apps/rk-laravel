<?php

namespace Rockapps\RkLaravel\Api\Develop;

use Dingo\Api\Http\Request;
use Exception;
use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\Services\FakerService;

/**
 * @resource Artisan
 * @group Artisan
 *
 * Artisan API Requests
 */
class ArtisanController extends ControllerBase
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
    public function getImage(Request $request)
    {
        $type = $request->get('type');

        return $this->successResponse([
            'image' => FakerService::getImageBase64($type)
        ]);
    }


}
