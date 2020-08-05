<?php

namespace Rockapps\RkLaravel\Helpers\Iap;

use Rockapps\RkLaravel\Exceptions\IntegrationException;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Helpers\Sentry;
use Rockapps\RkLaravel\Interfaces\PayerInterface;
use Rockapps\RkLaravel\Models\Plan;
use Rockapps\RkLaravel\Models\Subscription;

class IosSubscription
{
    /**
     * @return \ReceiptValidator\iTunes\Validator
     */
    public static function initApi()
    {
        $sharedSecret = env('APPLE_IAP_SECRET');
        if (!$sharedSecret) {
            throw new ResourceException('APPLE_IAP_SECRET não definido');
        }

        $sandbox = env('APPLE_IAP_SANDBOX', true);

        if ($sandbox) {
            $validator = new \ReceiptValidator\iTunes\Validator(\ReceiptValidator\iTunes\Validator::ENDPOINT_SANDBOX);
        } else {
            $validator = new \ReceiptValidator\iTunes\Validator(\ReceiptValidator\iTunes\Validator::ENDPOINT_PRODUCTION);
        }
        $validator->setSharedSecret($sharedSecret);

        return $validator;
    }

    public static function sync(Subscription $subscription)
    {
        $validator = self::initApi();

        try {
            $response = $validator->setReceiptData($subscription->iap_receipt_id)->validate();
            if ($response->isValid()) {
                $purchases = $response->getPurchases();
                $last_purchase = $purchases[count($purchases) - 1];

                $subscription->current_period_start = $last_purchase->getPurchaseDate()->subHours(3)->format('Y-m-d H:i:s');
                $subscription->current_period_end = $last_purchase->getExpiresDate()->subHours(3)->format('Y-m-d H:i:s');
                $subscription->save();

                if (now() > $last_purchase->getExpiresDate()) {
                    $subscription->apply(Subscription::STATUS_ENDED);
                    $subscription->save();
                }
            } else {
                throw new IntegrationException("O código do recibo IAP iOS não é válido. Código " . $response->getResultCode() . ".", $subscription->toArray());
            }
        } catch (\Exception $e) {
            throw new IntegrationException('Erro ao confirmar dados na Apple. ' . $e->getMessage(), $subscription->toArray(), null, $e);
        }

        return $subscription;
    }


    /**
     * @param $receiptBase64Data
     * @param PayerInterface $payer
     * @param $subscriber
     * @return Subscription
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \Illuminate\Container\EntryNotFoundException
     * @throws \SM\SMException
     * @noinspection PhpUndefinedClassInspection
     */
    public static function create($receiptBase64Data, $payer, $subscriber)
    {
        \DB::beginTransaction();

        $validator = self::initApi();

        try {
            $response = $validator->setReceiptData($receiptBase64Data)->validate();
        } catch (\Exception $e) {
            throw new \Rockapps\RkLaravel\Exceptions\ResourceException('Erro ao confirmar dados na Apple. ' . $e->getMessage());
        }

        if (!$response->isValid()) {
            throw new \Rockapps\RkLaravel\Exceptions\ResourceException("O código do recibo IAP iOS não é válido. Código " . $response->getResultCode() . ".");
        }

        $purchases = $response->getPurchases();
        $last_purchase = $purchases[count($purchases) - 1];

        /** @var Plan $plan */
        $plan = Plan::filter()->whereAppleProductId($last_purchase->getProductId())->firstOrFail();

        $subscription = new Subscription();
        $subscription->plan_id = $plan->id;
        $subscription->payment_method = Subscription::PAYMENT_METHOD_IAP;
        $subscription->iap_receipt_id = $receiptBase64Data;
        $subscription->mode = Subscription::MODE_RECURRENT;
        $subscription->gateway = Subscription::GATEWAY_APPLE;
        $subscription->payer_type = get_class($payer);
        $subscription->payer_id = $payer->id;
        $subscription->subscriber_type = get_class($subscriber);
        $subscription->subscriber_id = $subscriber->id;
        $subscription->current_period_start = $last_purchase->getPurchaseDate()->subHours(3)->format('Y-m-d H:i:s');
        $subscription->current_period_end = $last_purchase->getExpiresDate()->subHours(3)->format('Y-m-d H:i:s');
        $subscription->save();

        $subscription->apply(Subscription::STATUS_PAID);
        $subscription->save();
        \DB::commit();

        return $subscription;
    }
}
