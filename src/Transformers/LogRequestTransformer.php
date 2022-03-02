<?php

namespace Rockapps\RkLaravel\Transformers;

use League\Fractal\TransformerAbstract;
use Rockapps\RkLaravel\Helpers\Size;
use Rockapps\RkLaravel\Models\LogRequest;

class LogRequestTransformer extends TransformerAbstract
{
    /**
     * A Fractal transformer.
     *
     * @param LogRequest $LogRequest
     * @return array
     */
    public function transform(LogRequest $LogRequest)
    {
        return [
            'id' => (int)$LogRequest->id,
            'user_id' => $LogRequest->user_id,
            'level' => $LogRequest->level,
            'port' => $LogRequest->port,
            'url' => $LogRequest->url,
            'short_url' => str_replace(env('APP_URL'), '', $LogRequest->url),
            'method' => $LogRequest->method,
            'headers' => $LogRequest->headers,
            'querystring' => $LogRequest->querystring,
            'body' => $LogRequest->body,
            'response_code' => $LogRequest->response_code,
            'response_body' => $LogRequest->response_body,
            'request_size' => $LogRequest->request_size,
            'response_size' => $LogRequest->response_size,
            'request_size_format' => Size::formatBytes($LogRequest->request_size),
            'response_size_format' => Size::formatBytes($LogRequest->response_size),
            'duration' => $LogRequest->duration,
            'extra' => $LogRequest->extra,
            'curl' => $LogRequest->curl,
            'created_at' => (string)$LogRequest->created_at,
            'updated_at' => (string)$LogRequest->updated_at,
        ];
    }
}
