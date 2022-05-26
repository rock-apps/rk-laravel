<?php

namespace Rockapps\RkLaravel\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Rockapps\RkLaravel\Services\PushNotificationService;
use Rockapps\RkLaravel\Models\PushMessage;
use Rockapps\RkLaravel\Models\PushNotification;
use Rockapps\RkLaravel\Models\User;
use Rockapps\RkLaravel\Traits\States\PushNotificationStateTrait;
use Rockapps\RkLaravel\Transformers\PushNotificationTransformer;

class PushNotificationFinished implements ShouldBroadcast, ShouldQueue
{
    use Dispatchable, InteractsWithSockets, SerializesModels, Queueable;

    /**
     * @var PushNotification
     */
    private $pushNotification;

    /**
     * PushNotificationSending constructor.
     * @param PushNotification|PushNotificationStateTrait $pushNotification
     */
    public function __construct(PushNotification $pushNotification)
    {
        $this->pushNotification = $pushNotification;
    }

    /**
     * Get the data to broadcast.
     *
     * @return array
     */
    public function broadcastWith(): array
    {
        return $this->pushNotification->transform(PushNotificationTransformer::class);
    }

    public function broadcastOn()
    {
        return new PrivateChannel('App.Admin');
    }

    public function broadcastAs(): string
    {
        return 'PushNotificationFinished';
    }

}
