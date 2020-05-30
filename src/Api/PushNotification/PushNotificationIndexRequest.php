<?php

namespace Rockapps\RkLaravel\Api\PushNotification;

use Rockapps\RkLaravel\Api\RequestBase;

/**
 * @queryParam is_active integer
 */
class PushNotificationIndexRequest extends RequestBase
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'is_active' => 'sometimes|bool',
        ];
    }
}
