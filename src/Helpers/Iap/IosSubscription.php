<?php

namespace Rockapps\RkLaravel\Helpers\Iap;

use Imdhemy\Purchases\Facades\Subscription as IAPSubscription;
use Rockapps\RkLaravel\Exceptions\IntegrationException;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Interfaces\PayerInterface;
use Rockapps\RkLaravel\Models\Plan;
use Rockapps\RkLaravel\Models\Subscription;

class IosSubscription
{
    public static function sync(Subscription $subscription)
    {
        $validator = self::initApi();

        try {
            $response = $validator->setReceiptData($subscription->iap_receipt_id)->validate();
            if ($response->isValid()) {

                foreach ($response->getPurchases() as $purchase) {

                    /** @var Subscription $subscription_child */
                    $subscription_child = Subscription::where('apple_transaction_id', $purchase->getTransactionId())->first();
                    if ($subscription_child) {
                        $subscription_child->current_period_start = $purchase->getPurchaseDate()->subHours(3)->format('Y-m-d H:i:s');
                        $subscription_child->current_period_end = $purchase->getExpiresDate()->subHours(3)->format('Y-m-d H:i:s');
                        $subscription_child->save();

                        if (now() > $purchase->getExpiresDate() && $subscription_child->status !== Subscription::STATUS_ENDED) {
                            $subscription_child->apply(Subscription::STATUS_ENDED);
                            $subscription_child->save();
                        }
                    }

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

    /**
     * @param $iap_receipt_id_b64_data
     * @param PayerInterface $payer
     * @param $subscriber
     * @param $apple_transaction_id
     * @return bool|Subscription
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \Illuminate\Container\EntryNotFoundException
     * @throws \Imdhemy\AppStore\Exceptions\InvalidReceiptException
     * @throws \SM\SMException
     */
    public static function create($iap_receipt_id_b64_data, $payer, $subscriber, $apple_transaction_id)
    {
        $validator = self::initApi();

        try {
            $response = $validator->setReceiptData($iap_receipt_id_b64_data)->validate();
        } catch (\Exception $e) {
            throw new \Rockapps\RkLaravel\Exceptions\ResourceException('Erro ao confirmar dados na Apple. ' . $e->getMessage());
        }

        if (!$response->isValid())
            throw new \Rockapps\RkLaravel\Exceptions\ResourceException("O código do recibo IAP iOS não é válido. Código " . $response->getResultCode() . ".");


        $receiptResponse = IAPSubscription::appStore()->receiptData($iap_receipt_id_b64_data)->verifyRenewable();

        $originalTransactionId = $receiptResponse->getReceipt()->getInApp()[0]->getOriginalTransactionId();
        $apple_product_id = $receiptResponse->getReceipt()->getInApp()[0]->getProductId();

        $date_expiration = $receiptResponse->getLatestReceiptInfo()[0]->getExpiresDate()->getCarbon();
        $date_purchase = $receiptResponse->getLatestReceiptInfo()[0]->getOriginalPurchaseDate()->getCarbon();

        /** @var Plan $plan */
        $plan = Plan::filter()->whereAppleProductId($apple_product_id)->first();
        if (!$plan)
            throw new ResourceException("Erro ao assinar IAP iOS. O plano {$apple_product_id} não está cadastrado no backend");

        \DB::beginTransaction();

        /** @var Subscription $subscription */
        $class = config('rk-laravel.subscription.model', Subscription::class);
        $subscription = $class::query()->where('apple_transaction_id', $originalTransactionId)->first();

        $new = false;
        if (!$subscription) {
            $subscription = new $class();
            $new = true;
        }

        $subscription->plan_id = $plan->id;
        $subscription->payment_method = Subscription::PAYMENT_METHOD_IAP;
        $subscription->iap_receipt_id = $iap_receipt_id_b64_data;
        $subscription->apple_transaction_id = $originalTransactionId;
        $subscription->mode = Subscription::MODE_RECURRENT;
        $subscription->gateway = Subscription::GATEWAY_APPLE;
        $subscription->payer_type = get_class($payer);
        $subscription->payer_id = $payer->id;
        $subscription->subscriber_type = get_class($subscriber);
        $subscription->subscriber_id = $subscriber->id;
        $subscription->current_period_start = $date_purchase->format('Y-m-d H:i:s');
        $subscription->current_period_end = $date_expiration->format('Y-m-d H:i:s');
        $subscription->save();
        if ($new) {
            $subscription->apply(Subscription::STATUS_PAID);
            $subscription->save();
        }
        \DB::commit();

        return $subscription;

    }
}
