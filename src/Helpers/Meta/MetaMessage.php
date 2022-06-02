<?php

namespace Rockapps\RkLaravel\Helpers\Meta;

class MetaMessage
{
    public string $title = '';
    public string $class = '';
    public string $body = '';
    public string $type = '';
    public array $channels = [];

    public const TYPE_FLASH = 'flash';
    public const TYPE_TOAST = 'toast';
    public const TYPE_POPUP = 'popup';
    public const TYPE_SOCKET_CHANNELS = 'socket-channels';

    public const SOCKET_ACTION_URL_REFRESH = 'URL_REFRESH';
    public const SOCKET_ACTION_FILL_REDUX_OBJECT = 'FILL_REDUX_OBJECT';
    public const SOCKET_ACTION_FILL_REDUX_LIST = 'FILL_REDUX_LIST';
    public const SOCKET_ACTION_TOAST = 'TOAST';
    public const SOCKET_ACTION_POPUP = 'POPUP';

    public static function addFlash($title, $body = '', $class = 'info'): MetaMessage
    {
        return self::addMetaMessage($title, $body, $class, self::TYPE_FLASH);
    }

    public static function createMetaMessage($title, $body = '', $class = 'info', $type = self::TYPE_FLASH): MetaMessage
    {
        $message = new self();
        $message->title = $title;
        $message->body = $body;
        $message->class = $class;
        $message->type = $type;
        return $message;
    }

    public static function addMetaMessage($title, $body = '', $class = 'info', $type = self::TYPE_FLASH): MetaMessage
    {
        $message = self::createMetaMessage($title, $body, $class, $type);
        app('meta-bag')->addMessage($message);
        return $message;
    }

    public static function addPopup($title, $body = '', $class = 'info'): MetaMessage
    {
        return self::addMetaMessage($title, $body, $class, self::TYPE_POPUP);
    }

    public static function clear(): MetaMessage
    {
        $message = new self();
        $message->type = 'clear';
        app('meta-bag')->addMessage($message);
        return $message;
    }

    public static function addToast($title, $body = '', $class = 'info'): MetaMessage
    {
        return self::addMetaMessage($title, $body, $class, self::TYPE_TOAST);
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
     * @return array
     */
    public static function createSocketChannel(string $channel, string $event, array $actions, bool $is_collection = false, string $url = null): array
    {
//        dd([
//            \Request::url(),
//            \Request::fullUrl(),
//            \Request::getBaseUrl(),
//            \Request::getHost(),
//            \Request::getHttpHost(),
//            \Request::getSchemeAndHttpHost(),
//
//            \Request::query(),
////                \Request::get(),
//            \Request::getQueryString(),
//            \Request::getRequestUri(),
//        ]);
        return [
            'channel' => $channel,
            'event' => $event,
            'actions' => $actions,
            'full_url' => str_replace(\Request::getSchemeAndHttpHost() . '/' . env('API_PREFIX'), '', \Request::fullUrl()),
            'url' => $url ?: str_replace(\Request::getSchemeAndHttpHost(), '', \Request::url()),
            'query_params' => \Request::query(),
            'is_collection' => $is_collection
        ];
    }

    public static function createSocketChannelFillReduxObject(string $channel, string $event, string $redux): array
    {
        return [
            'channel' => $channel,
            'event' => $event,
            'actions' => [self::SOCKET_ACTION_FILL_REDUX_OBJECT],
            'redux' => $redux,
        ];
    }

    public static function createSocketChannelFillReduxList(string $channel, string $event, string $redux): array
    {
        return [
            'channel' => $channel,
            'event' => $event,
            'actions' => [self::SOCKET_ACTION_FILL_REDUX_LIST],
            'redux' => $redux,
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
        ];
    }
}
