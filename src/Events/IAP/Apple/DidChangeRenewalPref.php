<?php
namespace Rockapps\RkLaravel\Events\IAP\Apple;


class DidChangeRenewalPref extends IAPAppleBaseEvent
{
    /**
     * @param \Imdhemy\Purchases\Events\AppStore\DidChangeRenewalPref $event
     */
    public function handle(\Imdhemy\Purchases\Events\AppStore\DidChangeRenewalPref $event)
    {
        $this->debug($event);
        // The following data can be retrieved from the event
        $notification = $event->getServerNotification();
        $subscription = $notification->getSubscription();
        $uniqueIdentifier = $subscription->getUniqueIdentifier();
        $expirationTime = $subscription->getExpiryTime();
    }
}
