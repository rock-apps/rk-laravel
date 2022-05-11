<?php

namespace Rockapps\RkLaravel\Notifications\ArtisanCommand;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;
use Rockapps\RkLaravel\Models\User;

class ArtisanCommandStarted extends Notification implements ShouldQueue
{
    use Queueable;

    private $command;
    private $user;

    public function __construct(string $command, User $user = null)
    {
        $this->command = $command;
        $this->user = $user;
    }

    public function via($notifiable): array
    {
        return ['database', 'broadcast'];
    }

    public function toBroadcast(): BroadcastMessage
    {
        return new BroadcastMessage($this->toArray());
    }

    public function toArray(): array
    {
        return [
            'command' => $this->command,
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
