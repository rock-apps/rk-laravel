<?php

namespace Rockapps\RkLaravel\Events\ModelBase;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Musonza\Chat\Models\Message;
use Musonza\Chat\Models\MessageNotification;
use Rockapps\RkLaravel\Helpers\ClassManipulation;
use Rockapps\RkLaravel\Models\ModelBase;
use Rockapps\RkLaravel\Models\User;
use Rockapps\RkLaravel\Transformers\ChatMessageTransformer;

use function Rockapps\RkLaravel\Events\config;

class ModelUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $modelBase;
    public $as;
    public $channel;
    public $transformer;

    /**
     * @param ModelBase|User $modelBase
     * @param string|null $channel
     * @param string|null $as
     * @param string|null $transformer
     */
    public function __construct($modelBase, string $channel = null, string $as = null,string $transformer = null)
    {
        $this->modelBase = $modelBase;
        $this->transformer = $transformer;

        $className = ClassManipulation::extractClassName($modelBase);

        if(!$as) {
            $as = "{$className}Updated";
        }
        $this->as = $as;

        if(!$channel) {
            $channel = "App.{$className}.{$modelBase->id}";
        }
        $this->channel = $channel;
    }

    public function broadcastWith()
    {
        if($this->transformer) {
            return $this->modelBase->transform($this->transformer);
        }
        return [
            'id'=>$this->modelBase->id
        ];
    }

    public function broadcastAs()
    {
        return $this->as;
    }

    public function broadcastOn()
    {
        return new PrivateChannel($this->channel);
    }
}
