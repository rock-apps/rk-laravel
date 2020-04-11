<?php

namespace Rockapps\RkLaravel\Helpers\PagarMe;

use Carbon\Carbon;
use Illuminate\Support\Str;
use PagarMe\Exceptions\PagarMeException;
use Rockapps\RkLaravel\Exceptions\IntegrationException;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Helpers\Sentry;
use Rockapps\RkLaravel\Interfaces\PayerInterface;
use Rockapps\RkLaravel\Models\Payment;
use Rockapps\RkLaravel\Models\Subscription;

class PagarMeSubscription
{
    /**
     * @param Subscription $subscription
     * @return bool|Subscription
     */
    public static function save(Subscription $subscription)
    {
        if ($subscription->pgm_subscription_id) {
            throw new ResourceException('Esta assinatura já foi criada no PagarMe');
        }
        if ($subscription->gateway !== Subscription::GATEWAY_PAGARME) {
            throw new ResourceException('O gateway seleciona não é o Pagar.Me');
        }
        if (!\in_array($subscription->payment_method, [Subscription::PAYMENT_METHOD_CREDIT_CARD, Subscription::PAYMENT_METHOD_CREDIT_CARD])) {
            throw new ResourceException('Método de pagamento inválido para o gateway Pagar.Me');
        }
        try {
            $data = self::buildCreateData($subscription);
            $pgm_subscription = PagarMe::initApi()->subscriptions()->create($data);
            return self::saveData($pgm_subscription, $subscription);

        } catch (PagarMeException $e) {
            PagarMe::processException($e, $data);
        }
        return false;
    }

    private static function buildCreateData(Subscription $subscription)
    {
        if (!env('PAGARME_WEBHOOK', false)) {
            throw new IntegrationException('É necessário definir um webhook para transações assíncronas ou boleto.', []);
        }
        /** @var PayerInterface $payer */
        $payer = $subscription->payer;

        $data = [
            'plan_id' => $subscription->plan->pgm_plan_id,
            'payment_method' => Str::lower($subscription->payment_method),
            'postback_url' => env('PAGARME_WEBHOOK'),

            /*
             * A API do PagarMe não aceitou a documentação cadastrada no cliente. Precisou ser enviada novamente na requisição
             * Precisamos acompanhar e verificar se os demais dados serão necessário para aprovação
             */
            'customer_id' => $payer->pgm_customer_id,
            'customer' => [
                'document_type' => strlen($payer->document) === 11 ? 'cpf' : 'cnpj',
                'document_number' => (string)$payer->document,
//                'email' => 'time@unix.com',
//                'name' => 'Unix Time',
//                'address' => [
//                    'street' => 'Rua de Teste',
//                    'street_number' => '100',
//                    'complementary' => 'Apto 666',
//                    'neighborhood' => 'Bairro de Teste',
//                    'zipcode' => '22775033'
//                ],
//                'phone' => [
//                    'ddd' => '01',
//                    'number' => '923456780'
//                ],
//                'sex' => 'other',
//                'born_at' => '1970-01-01',
            ],

            'metadata' => [
                'plan_id' => $subscription->plan_id,
                'subscription_id' => $subscription->id,
                'payer_id' => $subscription->payer_id,
                'payer_type' => $subscription->payer_type,
                'subscriber_id' => $subscription->subscriber_id,
                'subscriber_type' => $subscription->subscriber_type,
            ]
        ];

        if ($subscription->payment_method === Subscription::PAYMENT_METHOD_CREDIT_CARD) {
            $data['card_id'] = $subscription->creditCard->pgm_card_id;
        }

        return $data;
    }

    /**
     * @param $pgm_subscription
     * @param Subscription $subscription
     * @return Subscription
     * @throws \Illuminate\Container\EntryNotFoundException
     * @throws \SM\SMException
     */
    public static function saveData($pgm_subscription, Subscription $subscription)
    {
        $subscription->pgm_subscription_id = $pgm_subscription->id;
        $subscription->current_period_start = Carbon::parse($pgm_subscription->current_period_start)->subHours(3);
        $subscription->current_period_end = Carbon::parse($pgm_subscription->current_period_end)->subHours(3);
        $new_status = Str::upper($pgm_subscription->status);
        if ($subscription->status !== $new_status) {
            $subscription->apply($new_status);
        }
        $subscription->save();
        return $subscription;
    }

    /**
     * @param Subscription $subscription
     * @return bool|Subscription
     * @throws \Illuminate\Container\EntryNotFoundException
     * @throws \SM\SMException
     */
    public static function cancel(Subscription $subscription)
    {
        if ($subscription->gateway !== Subscription::GATEWAY_PAGARME) return $subscription;

        try {
            $pgm_subscription = PagarMe::initApi()->subscriptions()->get(['id' => $subscription->pgm_subscription_id]);
            if ($pgm_subscription->status !== 'canceled') {
                $pgm_subscription = PagarMe::initApi()->subscriptions()->cancel(['id' => $subscription->pgm_subscription_id]);
                return self::saveData($pgm_subscription, $subscription);
            }
            return $subscription;

        } catch (PagarMeException $e) {
            PagarMe::processException($e, $subscription->getAttributes());
        }
        return false;
    }

    public static function sync(Subscription $subscription)
    {
        $pgm_subscription = PagarMe::initApi()->subscriptions()->get(['id' => $subscription->pgm_subscription_id]);
        $current_status = Str::upper($pgm_subscription->current_status);

        if ($subscription->status != $current_status) {
            if ($subscription->canApply($current_status)) {
                $subscription->apply($current_status);
                $subscription->save();
            } else {
                Sentry::capture("Tentativa Inválida de Trocar de State Atual($subscription->status) Futuro($current_status)", $subscription->getAttributes());
            }
        }

        return $subscription;
    }
}
