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

    public static function addFlash($title, $body = '', $class = 'info'): MetaMessage
    {
        return self::addMetaMessage($title, $body, $class, self::TYPE_FLASH);
    }

    public static function addMetaMessage($title, $body = '', $class = 'info', $type = self::TYPE_FLASH): MetaMessage
    {
        $message = new self();
        $message->title = $title;
        $message->body = $body;
        $message->class = $class;
        $message->type = $type;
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

    public static function createSocketChannelUrlRefresh(string $channel, string $event): array
    {
        return [
            'channel' => $channel,
            'event' => $event,
            'action' => self::SOCKET_ACTION_URL_REFRESH,
        ];
    }

    public static function createSocketChannelFillReduxObject(string $channel, string $event, string $redux): array
    {
        return [
            'channel' => $channel,
            'event' => $event,
            'action' => self::SOCKET_ACTION_FILL_REDUX,
            'redux' => $redux,
        ];
    }

    public static function createSocketChannelFillReduxList(string $channel, string $event, string $redux): array
    {
        return [
            'channel' => $channel,
            'event' => $event,
            'action' => self::SOCKET_ACTION_FILL_REDUX,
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
