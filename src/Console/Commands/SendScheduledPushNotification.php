<?php

namespace Rockapps\RkLaravel\Console\Commands;

use DB;
use Illuminate\Console\Command;
use Rockapps\RkLaravel\Models\PushMessage;
use Rockapps\RkLaravel\Models\PushNotification;

class SendScheduledPushNotification extends Command
{
    protected $signature = 'rk:push-notification:send-scheduled';

    protected $description = 'Send scheduled Push Notification';

    public function handle(): int
    {
        $pns = PushNotification::isPast()->where('status', PushNotification::STATUS_SENDING)->get();

        foreach ($pns as $pn) {
            $count = $pn->pushMessages()->where('status', PushMessage::STATUS_WAITING)->count();

            if ($count === 0 && $pn->canApply(PushNotification::STATUS_FINISHED)) {
                try {
                    DB::beginTransaction();
                    $pn->apply(PushNotification::STATUS_FINISHED);
                    $pn->save();

                    DB::commit();
                } catch (\Exception $e) {
                    DB::rollBack();
                    \Sentry::captureException($e);
                }
            }
        }


        $pns = PushNotification::isPast()
            ->where('status', PushNotification::STATUS_SCHEDULED)
            ->whereNull('deleted_at')
            ->get();

        foreach ($pns as $push_notification) {
            try {
                DB::beginTransaction();
                $this->info("Notificação enviada: " . $push_notification->name);
                $push_notification->apply(PushNotification::STATUS_SENDING);
                $push_notification->save();
                $this->info("Mensagens: " . $push_notification->pushMessages()->count());

                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
                \Sentry::captureException($e);
            }
        }

        return 0;
    }
}
