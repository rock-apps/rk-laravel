<?php

namespace Rockapps\RkLaravel\Helpers\PagarMe;

use Illuminate\Support\Str;
use PagarMe\Client;
use PagarMe\Exceptions\PagarMeException;
use Rockapps\RkLaravel\Exceptions\IntegrationException;
use Rockapps\RkLaravel\Helpers\Sentry;
use Rockapps\RkLaravel\Models\Payment;

class PagarMe
{
    const EXCEPTION_ID_PGME_01 = 'PGME01';

    /**
     * @param $request
     * @param null $test
     */
    public static function webhook($request, $test = null)
    {
        if (!$test) {
            $postbackPayload = file_get_contents('php://input');
            $signature = $_SERVER['HTTP_X_HUB_SIGNATURE'];
            $postbackIsValid = self::initApi()->postbacks()->validate($postbackPayload, $signature);
            if (!$postbackIsValid) {
                $msg = 'Erro de comunicação com o sistema de pagamento. O postback não é válido.';
                throw new IntegrationException($msg);
            }

            $pgm_transaction_id = $_POST['id'];
            $current_status = Str::upper($_POST['current_status']);
        } else {
            $pgm_transaction_id = $request['pgm_transaction_id'];
            $current_status = Str::upper($request['current_status']);
        }
        Sentry::capture('Webhook', $request);

        /** @var Payment $payment */
        $payment = Payment::query()
            ->where('pgm_transaction_id', $pgm_transaction_id)
            ->whereIn('gateway', [Payment::GATEWAY_PAGARME_CC, Payment::GATEWAY_PAGARME_BOLETO])
            ->get()->first();

        if (!$payment) return;

        $transactions = self::initApi()->transactions()->get([
            'id' => $payment->pgm_transaction_id
        ]);

        if ($transactions->authorized_amount) {
            $payment->value = $transactions->authorized_amount / 100;
            $payment->save();
        }

        if ($payment->status != $current_status) {
            if ($payment->canApply($current_status)) {
                $payment->apply($current_status);
                $payment->save();
            } else {
                Sentry::capture("Tentativa Inválida de Trocar de State Atual($payment->status) Futuro($current_status)", $payment->getAttributes());
            }
        }
    }

    /**
     * @return Client
     */
    public static function initApi()
    {
        $sandbox = filter_var(env('PAGARME_SANDBOX'), FILTER_VALIDATE_BOOLEAN);

        if ($sandbox) {
            $pagarme = new Client(env('PAGARME_API_KEY_DEV'));
        } else {
            $pagarme = new Client(env('PAGARME_API_KEY_PROD'));
        }

        return $pagarme;
    }

    /**
     * @param PagarMeException $e
     * @param $data
     */
    public static function processException(PagarMeException $e, $data)
    {
        $errors['error'] = [
            'type' => $e->getType(),
            'parameter_name' => $e->getParameterName(),
            'message' => $e->getMessage(),
            'data' => $data
        ];
        $gateway_parameter = $e->getParameterName();
        $gateway_message = explode('MESSAGE: ', $e->getMessage());
        $msg = 'Erro de comunicação com o sistema de pagamento.';


        if ($gateway_parameter === 'document_number') {
            $msg .= ' Verifique o seu documento. ';
        } elseif ($gateway_parameter === 'legal_name') {
            if ($gateway_message[1] === 'Value too long') {
                $msg .= ' Verifique o nome da empresa. ';
            } else {
                $msg .= ' Nome da empresa muito longo. ';
            }
        } elseif ($gateway_parameter === 'bank_code') {
            if ($gateway_message[1] === 'Value too short') {
                $msg .= ' Código do banco muito curto. ';
            } else {
                $msg .= ' Erro no código bancário. ';
            }
        } else {
            $msg .= " {$gateway_parameter} ";
        }

        if ($gateway_message[1]) {
            $msg .= "{$gateway_message[1]}";
        }
        throw new IntegrationException($msg, $errors, null, $e);
    }


}
