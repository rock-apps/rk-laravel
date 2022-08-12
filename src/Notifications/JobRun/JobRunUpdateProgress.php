<?php
/** @noinspection PhpMissingFieldTypeInspection */

namespace Rockapps\RkLaravel\Notifications\JobRun;

use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Rockapps\RkLaravel\Models\JobRun;

class JobRunUpdateProgress extends Notification implements ShouldQueue
{
    use Queueable;

    private $jobRun;

    public function __construct(JobRun $jobRun)
    {
        $this->jobRun = $jobRun;
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toArray($notifiable): array
    {
        $date = now();
        $job = $this->jobRun;
        return [
            'title' => "Job $job->name Iniciado",
            'body' => '',
            'created_at' => (string)Carbon::now()
        ];
    }

}
