<?php

namespace Rockapps\RkLaravel\Events\ArtisanCommand;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Rockapps\RkLaravel\Models\User;

class ArtisanCommandStarted implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    private $command;

    public function __construct(User $user, string $command)
    {
        $this->command = $command;
        $user->notify(new \Rockapps\RkLaravel\Notifications\ArtisanCommand\ArtisanCommandStarted($command, $user));
    }

    public function broadcastWith(): array
    {
        return [
            'command' => $this->command
        ];
    }

    public function broadcastAs(): string
    {
        return 'ArtisanCommandStarted';
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('App.Dev'),
            new PrivateChannel('App.Admin'),
        ];
    }
}
