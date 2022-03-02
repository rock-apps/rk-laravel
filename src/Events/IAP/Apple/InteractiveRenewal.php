<?php
namespace Rockapps\RkLaravel\Events\IAP\Apple;


use Rockapps\RkLaravel\Helpers\Sentry;

class InteractiveRenewal extends IAPAppleBaseEvent
{
    /**
     * @param \Imdhemy\Purchases\Events\AppStore\InteractiveRenewal $event
     */
    public function handle(\Imdhemy\Purchases\Events\AppStore\InteractiveRenewal $event)
    {
        $this->debug($event);
        // The following data can be retrieved from the event
        $notification = $event->getServerNotification();
        $subscription = $notification->getSubscription();
        $uniqueIdentifier = $subscription->getUniqueIdentifier();
        $expirationTime = $subscription->getExpiryTime();

    }
}
