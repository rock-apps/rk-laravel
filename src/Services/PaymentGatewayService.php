<?php

namespace Rockapps\RkLaravel\Services;

use Illuminate\Support\Arr;
use OwenIt\Auditing\Contracts\Auditable;
use OwenIt\Auditing\Models\Audit;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Models\Company;
use Rockapps\RkLaravel\Models\Payment;
use Rockapps\RkLaravel\Models\PaymentMethod;

class PaymentGatewayService
{
    /**
     * @param Company $company
     * @param $gateway
     */
    public static function setCredentials($company, $gateway)
    {
        if(!$company) return;

        if(!in_array($gateway,Payment::GATEWAYS)){
            throw new ResourceException("Gateway inválido");
        }

        switch ($gateway) {
            case Payment::GATEWAY_PAGARME_CC:
            case Payment::GATEWAY_PAGARME_BOLETO:
            case Payment::GATEWAY_PAGARME_PIX:

                /** @var PaymentMethod $paymentMethod */
                $paymentMethod = $company->paymentMethods()
                    ->where('method', $gateway)
                    ->where('gateway', PaymentMethod::GATEWAY_PGM)
                    ->first();
                if(!$paymentMethod) throw new ResourceException("Método de pagamento Pagar.Me não configurado ({$gateway})");


                config([
                    'PAGARME_SANDBOX' => $paymentMethod->gateway_sandbox,
                    'PAGARME_API_KEY_DEV' => $paymentMethod->gateway_key,
                    'PAGARME_API_KEY_PROD' => $paymentMethod->gateway_key,
                ]);

                break;
            case Payment::GATEWAY_FATURA:
            case Payment::GATEWAY_CASH:
            case Payment::GATEWAY_BANK_TRANSFER:
            case Payment::GATEWAY_BALANCE:
            case Payment::GATEWAY_METHOD_IAP_APPLE:
            case Payment::GATEWAY_METHOD_IAP_GOOGLE:
            case Payment::GATEWAY_MANUAL:
            case Payment::GATEWAY_VOUCHER:
            default:
        }
    }
}
