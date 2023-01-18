<?php

namespace Rockapps\RkLaravel\Events\ModelBase;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Rockapps\RkLaravel\Helpers\ClassManipulation;
use Rockapps\RkLaravel\Models\ModelBase;

use Rockapps\RkLaravel\Models\User;

use function Rockapps\RkLaravel\Events\config;

class ModelCreated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $modelBase;
    public $as;
    public $channel;
    public $transformer;

    /**
     * @param ModelBase|User $modelBase
     * @param mixed|array|string|null $channel
     * @param string|null $as
     * @param string|null $transformer
     */
    public function __construct(
        $modelBase,
        $channel = null,
        string $as = null,
        string $transformer = null
    ) {
        $this->modelBase = $modelBase;
        $this->transformer = $transformer;

        $className = ClassManipulation::extractClassName($modelBase);

        if (!$as) {
            $as = "{$className}Updated";
        }
        $this->as = $as;

        if (is_array($channel)) {
            $arr = [];
            foreach ($channel as $c) {
                $arr[] = new PrivateChannel($c);
            }
            $channel = $arr;
        } elseif (is_string($channel)) {
            $channel = [
                new PrivateChannel($channel)
            ];
        } else {
            $channel = [
                new PrivateChannel("App.{$className}.{$modelBase->id}"),
                new PrivateChannel("App.{$className}.Created")
            ];
        }
        $this->channel = $channel;
    }

    public function broadcastWith()
    {
        if ($this->transformer) {
            return $this->modelBase->transform($this->transformer);
        }
        return [
            'id' => $this->modelBase->id
        ];
    }

    public function broadcastAs()
    {
        return $this->as;
    }

    public function broadcastOn()
    {
        return $this->channel;
    }
}
