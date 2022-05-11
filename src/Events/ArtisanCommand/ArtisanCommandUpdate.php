<?php

namespace Rockapps\RkLaravel\Events\ArtisanCommand;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Rockapps\RkLaravel\Models\User;

class ArtisanCommandUpdate implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    private $command;
    private $lines;
    private $progress;

    public function __construct(User $user, array $lines, string $command, float $progress = 0)
    {
        $this->command = $command;
        $this->lines = $lines;
        $this->progress = $progress;
        $user->notify(new \Rockapps\RkLaravel\Notifications\ArtisanCommand\ArtisanCommandUpdate($command, $lines, $progress, $user));
    }

    public function broadcastWith(): array
    {
        return [
            'command' => $this->command,
            'progress' => $this->progress,
            'lines' => $this->lines,
        ];
    }

    public function broadcastAs(): string
    {
        return 'ArtisanCommandUpdate';
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('App.Dev'),
            new PrivateChannel('App.Admin'),
        ];
    }
}
