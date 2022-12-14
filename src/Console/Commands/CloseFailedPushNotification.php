<?php

namespace Rockapps\RkLaravel\Console\Commands;

use DB;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;
use Rockapps\RkLaravel\Models\PushMessage;
use Rockapps\RkLaravel\Models\PushNotification;

class CloseFailedPushNotification extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'push-notification:close-failed';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Close stuck push notification';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     * @throws Exception
     */
    public function handle(): int
    {
        $pushMessages = PushMessage::where('status', PushMessage::STATUS_WAITING)
            ->whereNull('sent_at')
            ->get();

        if ($pushMessages->count()) {
            DB::beginTransaction();
            foreach ($pushMessages as $message) {
                /** @var PushMessage $message */
                if ($message->created_at->diffInHours(now()) >= 24) {
                    $message->status = PushMessage::STATUS_ERROR;
                    $message->save();
                }
            }
            DB::commit();
        }

        $pns = PushNotification::query()
            ->where('status', PushNotification::STATUS_SENDING)
            ->whereNull('deleted_at')
            ->whereDoesntHave('pushMessages', function (Builder $query) {
                return $query->where('status', PushMessage::STATUS_WAITING);
            })
            ->get();

        if ($pns->count()) {
            DB::beginTransaction();
            foreach ($pns as $pn) {
                $pn->apply(PushNotification::STATUS_FINISHED);
                $pn->save();
            }
            DB::commit();
        }


        return 0;
    }
}
