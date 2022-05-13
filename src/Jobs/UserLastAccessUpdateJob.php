<?php

namespace Rockapps\RkLaravel\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Rockapps\RkLaravel\Models\User;

class UserLastAccessUpdateJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 1;
    /**
     * @var User
     */
    private $user;
    private \Illuminate\Support\Carbon $date;

    /**
     * Create a new job instance.
     *
     * @param $data
     * @throws \Throwable
     */
    public function __construct($data)
    {
//        $this->onQueue('default');

        $this->user = $data['user'];
        $this->date = now();
    }

    /**
     * Execute the job.
     *
     * @throws \Throwable
     */
    public function handle(): int
    {
        \DB::table('users')
            ->where('id', $this->user->id)
            ->update(['last_access_at' => $this->date->format('Y-m-d H:i:s')]);

        return 0;
    }

}
