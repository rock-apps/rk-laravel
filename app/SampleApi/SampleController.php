<?php

namespace App\SampleApi;

use Illuminate\Http\JsonResponse;
use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\Helpers\Meta\MetaMessage;
use Rockapps\RkLaravel\Models\Banner;
use function collect;

class SampleController extends ControllerBase
{
    public function test(): JsonResponse
    {
        MetaMessage::addFlash('Title', 'body', 'danger');
        MetaMessage::addPopup('Title', 'body', 'danger');
        MetaMessage::addToast('Title', 'body', 'danger');

        return $this->showAll(Banner::all());
    }
    public function testPost(): JsonResponse
    {
        sleep(1);
        return $this->showData(collect(['teste'=>'beta']));
    }

    public function maintenanceOff(): JsonResponse
    {
        return $this->successResponseOk();
    }
    public function maintenanceOn(): JsonResponse
    {
        return $this->successResponseOk();
    }

}
