<?php

namespace Rockapps\RkLaravel\Helpers\Meta;

class MetaMessage
{
    public string $title = '';
    public string $class = '';
    public string $body = '';
    public string $type = '';

    public static function addFlash($title, $body ='', $class = 'info'): MetaMessage
    {
        return self::addMetaMessage($title, $body, $class, 'flash');
    }

    public static function addMetaMessage($title, $body ='', $class = 'info', $type = 'flash'): MetaMessage
    {
        $message = new self();
        $message->title = $title;
        $message->body = $body;
        $message->class = $class;
        $message->type = $type;
        app('meta-bag')->addMessage($message);
        return $message;
    }

    public static function addPopup($title, $body ='', $class = 'info'): MetaMessage
    {
        return self::addMetaMessage($title, $body, $class, 'popup');
    }

    public static function clear(): MetaMessage
    {
        $message = new self();
        $message->type = 'clear';
        app('meta-bag')->addMessage($message);
        return $message;
    }

    public static function addToast($title, $body ='', $class = 'info'): MetaMessage
    {
        return self::addMetaMessage($title, $body, $class, 'toast');
    }

    public function toArray(): array
    {
        return [
            'title' => $this->title,
            'body' => $this->body,
            'class' => $this->class,
            'type' => $this->type,
        ];
    }
}
