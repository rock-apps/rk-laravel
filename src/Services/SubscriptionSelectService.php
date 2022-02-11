<?php

namespace Rockapps\RkLaravel\Services;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Models\Subscription;

class SubscriptionSelectService
{
    /**
     * @return Collection
     */
    public static function run(): Collection
    {

        $response = collect([]);
        foreach (Subscription::GATEWAYS as $gateway) {
            $data = [
                'value' => $gateway,
                'label' => Subscription::GATEWAY_NAME[$gateway],
                'disabled' => true,
                'modes_disabled' => true,
                'modes' => [],
                'payment_methods' => self::buildPaymentMethods($gateway),
            ];

            switch ($gateway) {
                case Subscription::GATEWAY_APPLE:
                case Subscription::GATEWAY_GOOGLE:
                case Subscription::GATEWAY_PAGARME:
                case Subscription::GATEWAY_BALANCE:
                    $data = array_merge($data, [
                        'modes' => [
                            self::buildMode(Subscription::MODE_RECURRENT, false),
                            self::buildMode(Subscription::MODE_SINGLE, false),
                            self::buildMode(Subscription::MODE_LIFETIME, false),
                        ],
                        'disabled' => true,
                        'modes_disabled' => true,
                        'payment_methods_disabled' => true,
                    ]);
                    break;

                case Subscription::GATEWAY_MANUAL:
                    $data = array_merge($data, [
                        'modes' => [
                            self::buildMode(Subscription::MODE_RECURRENT, false),
                            self::buildMode(Subscription::MODE_SINGLE, true),
                            self::buildMode(Subscription::MODE_LIFETIME, true),
                        ],
                        'disabled' => false,
                        'modes_disabled' => false,
                        'payment_methods_disabled' => false,
                    ]);

            }
            $response->add($data);
        }

        return $response;
    }

    public static function buildPaymentMethods($gateway, $enabled = true)
    {
        $payment_methods = [];
        switch ($gateway) {
            case Subscription::GATEWAY_MANUAL:
                $payment_methods[] = self::buildPaymentMethod(Subscription::PAYMENT_METHOD_FREE, true);
                $payment_methods[] = self::buildPaymentMethod(Subscription::PAYMENT_METHOD_BANK_TRANSFER, true);
                break;
            case Subscription::GATEWAY_APPLE:
            case Subscription::GATEWAY_GOOGLE:
                $payment_methods[] = self::buildPaymentMethod(Subscription::PAYMENT_METHOD_IAP, false);
                break;
            case Subscription::GATEWAY_PAGARME:
                $payment_methods[] = self::buildPaymentMethod(Subscription::PAYMENT_METHOD_PIX, false);
                $payment_methods[] = self::buildPaymentMethod(Subscription::PAYMENT_METHOD_BOLETO, false);
                $payment_methods[] = self::buildPaymentMethod(Subscription::PAYMENT_METHOD_CREDIT_CARD, false);
                break;
            case Subscription::GATEWAY_BALANCE:
                $payment_methods = [
                    self::buildPaymentMethod(Subscription::PAYMENT_METHOD_BALANCE, false),
                ];
        }

        return $payment_methods;
    }

    public static function buildPaymentMethod($method, $enabled = true)
    {
        return [
            'value' => $method,
            'label' => Subscription::PAYMENT_METHOD_NAME[$method],
            'disabled' => !$enabled,
        ];
    }

    public static function buildMode($mode, $enabled = true)
    {
        return [
            'value' => $mode,
            'label' => Subscription::MODE_NAME[$mode],
            'disabled' => !$enabled,
            'current_period' => self::buildCurrentPeriod($mode)
        ];
    }

    public static function buildCurrentPeriod($mode)
    {
        switch ($mode) {
            case Subscription::MODE_LIFETIME:
                return [
                    'start' => [
                        'disabled' => false
                    ],
                    'end' => [
                        'disabled' => true
                    ]
                ];
                break;
            case Subscription::MODE_SINGLE:
            case Subscription::MODE_RECURRENT:
                return [
                    'start' => [
                        'disabled' => false
                    ],
                    'end' => [
                        'disabled' => false
                    ]
                ];

            default:
                break;
        }
    }
}
