<?php

namespace Rockapps\RkLaravel\Events\IAP\Google;

class SubscriptionPauseScheduleChanged extends IAPGoogleBaseEvent
{
    public function handle(\Imdhemy\Purchases\Events\GooglePlay\SubscriptionPauseScheduleChanged $event)
    {
        $this->debug($event);

        $this->updateExpirationTime($event);
    }
}
