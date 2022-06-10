<?php

namespace Rockapps\RkLaravel\Helpers\Meta;

use Illuminate\Support\Str;
use Rockapps\RkLaravel\Exceptions\ResourceException;

class MetaMessage
{
    public const CLASS_SUCCESS = 'success';
    public const CLASS_ERROR = 'error';
    public const CLASS_INFO = 'info';
    public const CLASS_WARNING = 'warning';
    public const TYPE_FLASH = 'flash';
    public const TYPE_TOAST = 'toast';
    public const TYPE_POPUP = 'popup';
    public const TYPE_SOCKET_CHANNELS = 'socket-channels';
    public const SOCKET_ACTION_URL_REFRESH = 'URL_REFRESH';
    public const SOCKET_ACTION_MODEL_UPDATE = 'MODEL_UPDATE';
    public const SOCKET_ACTION_ME_REFRESH = 'ME_REFRESH';
    public const SOCKET_ACTION_ME_UPDATE = 'ME_UPDATE';
    public const SOCKET_ACTION_TOAST = 'TOAST';
    public const SOCKET_ACTION_POPUP = 'POPUP';
    public string $title = '';
    public string $class = '';
    public string $body = '';
    public string $type = '';
    public string $id = '';
    public array $channels = [];
    public array $extra = [];

    /**
     * @param $title
     * @param $id
     * @param $body
     * @param $class
     * @param $closeable
     * @param $show
     * @param int|null $timeout In seconds
     * @return MetaMessage
     */
    public static function addFlash($title, $id, $body = '', $class = 'info', $closeable = true, ?int $timeout = null): MetaMessage
    {
        return self::addMetaMessage($title, $id, $body, $class, self::TYPE_FLASH, [
            'closeable' => (bool)$closeable,
            'timeout' => $timeout*1000,
        ]);
    }

    public static function addMetaMessage($title, $id, $body = '', $class = 'info', $type = self::TYPE_FLASH, $extra = []): MetaMessage
    {
        $message = self::createMetaMessage($title, $id, $body, $class, $type, $extra);
        app('meta-bag')->addMessage($message);
        return $message;
    }

    public static function createMetaMessage($title, $id, $body = '', $class = 'info', $type = self::TYPE_FLASH, $extra = []): MetaMessage
    {
        $message = new self();
        $message->title = $title;
        $message->body = $body;
        $message->class = $class;
        $message->type = $type;
        $message->id = $id;
        $message->extra = $extra;
        return $message;
    }

    public static function addPopup($title, $id, $body = '', $class = 'info'): MetaMessage
    {
        return self::addMetaMessage($title, $id, $body, $class, self::TYPE_POPUP);
    }

    public static function clear(): MetaMessage
    {
        $message = new self();
        $message->type = 'clear';
        app('meta-bag')->addMessage($message);
        return $message;
    }

    public static function addToast($title, $id, $body = '', $class = 'info'): MetaMessage
    {
        return self::addMetaMessage($title, $id, $body, $class, self::TYPE_TOAST);
    }

    /**
     * Para action SOCKET_ACTION_TOAST ou SOCKET_ACTION_POPUP é necessário colocar os dados do popup ou toast no evento
     *
     *
     * public function broadcastWith()
     * {
     *   return MetaMessage::createMetaMessage('Novos pedidos disponíveis!', 'Veja no final da lista', 'info', MetaMessage::TYPE_POPUP)->toArray();
     * }
     *
     *
     *
     * @param string $channel
     * @param string $event
     * @param array $actions
     * @param string|null $model
     * @param bool $is_collection
     * @param string|null $url
     * @param string|null $model_group
     * @return array
     */
    public static function createSocketChannel(string $channel, string $event, array $actions, string $model = null, bool $is_collection = false, string $url = null, string $model_group = null): array
    {
        foreach ($actions as $action) {
            if (!in_array($action, [
                self::SOCKET_ACTION_URL_REFRESH,
                self::SOCKET_ACTION_MODEL_UPDATE,
                self::SOCKET_ACTION_ME_REFRESH,
                self::SOCKET_ACTION_ME_UPDATE,
                self::SOCKET_ACTION_TOAST,
                self::SOCKET_ACTION_POPUP,
            ], true)) throw new ResourceException('Action inválida no Meta Message');
        }
        return [
            'channel' => $channel,
            'event' => $event,
            'actions' => $actions,
            'model' => Str::lower($model),
            'model_group' => Str::lower($model_group),
            'full_url' => str_replace(\Request::getSchemeAndHttpHost() . '/' . config('api.prefix'), '', \Request::fullUrl()),
            'url' => $url ?: str_replace(\Request::getSchemeAndHttpHost() . '/' . config('api.prefix'), '', \Request::url()),
            'query_params' => \Request::query(),
            'is_collection' => $is_collection
        ];
    }

    public static function addSocketChannel(array $channels): MetaMessage
    {
        $message = new self();
        $message->channels = $channels;
        $message->type = self::TYPE_SOCKET_CHANNELS;
        app('meta-bag')->addMessage($message);
        return $message;
    }

    public function toArray(): array
    {
        if ($this->type === self::TYPE_SOCKET_CHANNELS) {
            return [
                'channels' => $this->channels,
                'type' => $this->type,
            ];
        }
        return [
            'channels' => $this->channels,
            'title' => $this->title,
            'body' => $this->body,
            'class' => $this->class,
            'type' => $this->type,
            'id' => $this->id,
            'extra' => $this->extra,
        ];
    }
}
