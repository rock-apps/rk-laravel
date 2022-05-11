<?php

namespace Rockapps\RkLaravel\Notifications\ArtisanCommand;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;
use Rockapps\RkLaravel\Models\User;

class ArtisanCommandUpdate extends Notification implements ShouldQueue
{
    use Queueable;

    private $command;
    private $lines;
    private $user;
    private $progress;

    public function __construct(string $command, array $lines, float $progress = 0, User $user = null)
    {
        $this->command = $command;
        $this->lines = $lines;
        $this->user = $user;
        $this->progress = $progress;
    }

    public function via($notifiable): array
    {
        return ['broadcast'];
    }

    public function toBroadcast(): BroadcastMessage
    {
        return new BroadcastMessage($this->toArray());
    }

    public function toArray(): array
    {
        return [
            'command' => $this->command,
            'lines' => $this->lines,
            'progress' => $this->progress,
            'created_at' => (string)\Carbon\Carbon::now()
        ];
    }

    public function broadcastOn()
    {
        if ($this->user) {
            return new PrivateChannel('App.User.' . $this->user->id);
        }
        return [];
    }

}
