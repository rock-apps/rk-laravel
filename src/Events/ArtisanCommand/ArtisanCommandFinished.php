<?php

namespace Rockapps\RkLaravel\Events\ArtisanCommand;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Rockapps\RkLaravel\Models\User;

class ArtisanCommandFinished implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    private $command;
    private $lines;

    public function __construct(User $user, string $command, array $lines)
    {
        $this->command = $command;
        $this->lines = $lines;
        $user->notify(new \Rockapps\RkLaravel\Notifications\ArtisanCommand\ArtisanCommandFinished($command, $lines, $user));
    }

    public function broadcastWith(): array
    {
        return [
            'command' => $this->command,
            'lines' => $this->lines,
        ];
    }

    public function broadcastAs(): string
    {
        return 'ArtisanCommandFinished';
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('App.Dev'),
            new PrivateChannel('App.Admin'),
        ];
    }
}
