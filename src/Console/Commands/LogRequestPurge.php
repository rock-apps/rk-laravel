<?php

namespace Rockapps\RkLaravel\Console\Commands;

use Illuminate\Console\Command;
use Rockapps\RkLaravel\Models\LogRequest;
use Rockapps\RkLaravel\Traits\CustomLogTrait;

class LogRequestPurge extends Command
{
    use CustomLogTrait;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'rk:log-request:purge {days?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Purge Log Request Data';

    /**
     * Execute the console command.
     *
     * @return int
     * @throws \Exception
     */
    public function handle(): int
    {
        $days = $this->argument('days');
        if (!$days) {
            $days = 10;
        }
        $date = now()->subDays($days)->format('Y-m-d');
        $this->comment("Limpando base de Log Requests dos últimos $days dias {$date}");

        $removals = LogRequest::whereDate('created_at', '<=', $date)->delete();

        $this->comment("Limpando base de Log Requests dos últimos $removals dias");


        return 0;
    }

}
