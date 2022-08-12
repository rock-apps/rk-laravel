<?php
/** @noinspection PhpMissingFieldTypeInspection */

namespace Rockapps\RkLaravel\Events\JobRun;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Rockapps\RkLaravel\Models\JobRun;
use Rockapps\RkLaravel\Models\PushNotification;
use Rockapps\RkLaravel\Traits\States\PushNotificationStateTrait;
use Rockapps\RkLaravel\Transformers\JobRunTransformer;

class JobRunUpdateProgress implements ShouldBroadcast, ShouldQueue
{
    use Dispatchable, InteractsWithSockets, SerializesModels, Queueable;

    /**
     * @var JobRun
     */
    private $jobRun;

    /**
     * PushNotificationSending constructor.
     * @param PushNotification|PushNotificationStateTrait $pushNotification
     */
    public function __construct(JobRun $jobRun)
    {
        $this->jobRun = $jobRun;

        $notification = config(
            'rk-laravel.job_run.notification_update_progress',
            \Rockapps\RkLaravel\Notifications\JobRun\JobRunUpdateProgress::class
        );

        if ($notification && $jobRun->owner && method_exists($jobRun->owner, 'notify')) {
            $jobRun->owner->notify(new $notification($jobRun));
        }
        if ($notification && $jobRun->related && method_exists($jobRun->related, 'notify')) {
            $jobRun->related->notify(new $notification($jobRun));
        }
    }

    /**
     * Get the data to broadcast.
     *
     * @return array
     */
    public function broadcastWith(): array
    {
        return $this->jobRun->transform(JobRunTransformer::class);
    }

    public function broadcastOn()
    {
        $return = [
//            new PrivateChannel('App.Admin'),
//            new PrivateChannel('App.JobRun'),
            new PrivateChannel('App.JobRun.' . $this->jobRun->id),
        ];

        if ($this->jobRun->owner_type) {
            $type = explode('\\', $this->jobRun->owner_type);
            $class = $type[count($type) - 1];
            $return[] = new PrivateChannel('App.' . $class . '.' . $this->jobRun->owner_id);
        }

        if ($this->jobRun->related_type) {
            $type = explode('\\', $this->jobRun->related_type);
            $class = $type[count($type) - 1];
            $return[] = new PrivateChannel('App.' . $class . '.' . $this->jobRun->related_id);
        }

        return $return;
    }

    public function broadcastAs(): string
    {
        return 'JobRunUpdateProgress';
    }

}
