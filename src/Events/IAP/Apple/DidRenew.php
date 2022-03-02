<?php

namespace Rockapps\RkLaravel\Events\IAP\Apple;


use Imdhemy\Purchases\ServerNotifications\AppStoreServerNotification;
use Imdhemy\Purchases\Subscriptions\AppStoreSubscription;

class DidRenew extends IAPAppleBaseEvent
{
    public function handle(\Imdhemy\Purchases\Events\AppStore\DidRenew $event)
    {
        $this->debug($event);

        $this->updateExpirationTime($event);
    }
}
