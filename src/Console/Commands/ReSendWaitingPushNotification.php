<?php

namespace Rockapps\RkLaravel\Console\Commands;

use DB;
use Illuminate\Console\Command;
use Rockapps\RkLaravel\Models\PushMessage;

class ReSendWaitingPushNotification extends Command
{
    protected $signature = 'rk:push-notification:re-send-waiting';

    protected $description = 'Re-Send waiting Push Notification Messages';

    public function handle(): int
    {
        /** @var PushMessage[] $pns */
        $pns = PushMessage::where('status', PushMessage::STATUS_WAITING)->get();

        foreach ($pns as $pn) {
            try {
                $pn->send();
            } catch (\Exception $e) {
                DB::rollBack();
                \Sentry::captureException($e);
            }
        }


        return 0;
    }
}
