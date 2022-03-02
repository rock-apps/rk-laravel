<?php

namespace Rockapps\RkLaravel\Events\IAP\Google;

use Carbon\Carbon;
use Imdhemy\Purchases\Events\PurchaseEvent;
use Rockapps\RkLaravel\Helpers\Sentry;
use Rockapps\RkLaravel\Models\Subscription;
use Imdhemy\GooglePlay\Subscriptions\SubscriptionPurchase;
use Imdhemy\Purchases\Facades\Subscription as IapSubscription;

class IAPGoogleBaseEvent
{
    /**
     * @param PurchaseEvent $event
     * @param null $title
     */
    public function debug(PurchaseEvent $event, $title = null)
    {
        $notification = $event->getServerNotification();
        $subscription = $notification->getSubscription();
        $uniqueIdentifier = $subscription->getUniqueIdentifier();
        $expirationTime = $subscription->getExpiryTime();
        $receipt = $subscription->getProviderRepresentation();


        $request = request()->all();

        try {
            unset($request['unified_receipt']['latest_receipt']);
        }catch (\Exception $e){}

        Sentry::capture($title ?? get_class($this), [
            '_data' => [
                'Receipt' => [
                    'transaction_id' => $receipt->getTransactionId(),
                    'expiration' => (string)$receipt->getExpiresDate()->getCarbon()
                ],
                'Subscription' => [
                    'transaction_id' => $uniqueIdentifier,
                    'expiration' => (string)$expirationTime->getCarbon()
                ],
            ],
            'notification' => $notification,
            'subscription' => $subscription,
            'uniqueIdentifier' => $uniqueIdentifier,
            'expirationTime' => $expirationTime,
            'request' => $request,
        ]);

        dump($notification);
        dump($subscription);
        dump($uniqueIdentifier);
        dump($expirationTime);
    }

    /**
     * @param PurchaseEvent $event
     * @throws \Illuminate\Container\EntryNotFoundException
     * @throws \SM\SMException|\GuzzleHttp\Exception\GuzzleException
     */
    public function updateExpirationTime(PurchaseEvent $event)
    {
        $itemId = 'product_id';
        $token = 'purchase_token';

        IapSubscription::googlePlay()->id($itemId)->token($token)->acknowledge();
        // You can optionally submit a developer payload
        IapSubscription::googlePlay()->id($itemId)->token($token)->acknowledge("your_developer_payload");
        $subscriptionReceipt = IapSubscription::googlePlay()->id($itemId)->token($token)->get();


        $notification = $event->getServerNotification();
        $subscription = $notification->getSubscription();
        $uniqueIdentifier = $subscription->getUniqueIdentifier();
        $expirationTime = $subscription->getExpiryTime();

        /** @var Subscription $subscription */
        $subscription = Subscription::where('apple_transaction_id', $uniqueIdentifier)->first();

        if ($subscription) {

            $subscription->current_period_end = (string)$expirationTime->getCarbon();

            if($subscription->isExpired() && $subscription->canApply(Subscription::STATUS_ENDED)) {
                $subscription->apply(Subscription::STATUS_ENDED);
            }

            $subscription->save();

            Sentry::capture("Assinatura Google({$uniqueIdentifier}) #{$subscription->id} atualizada! ");

        } else {

            Sentry::capture("Assinatura Google({$uniqueIdentifier}) não encontrada!");
        }
    }
}
