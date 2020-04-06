<?php /** @noinspection PhpRedundantCatchClauseInspection */

namespace Rockapps\RkLaravel\Helpers;

use App\Exceptions\IntegrationException;
use App\Models\CreditCard;
use App\Models\PayableInterface;
use App\Models\Payment;
use App\Models\ReceivableInterface;
use App\Models\User;
use ArrayObject;
use Carbon\Carbon;
use Dingo\Api\Exception\ResourceException;
use Illuminate\Support\Str;
use PagarMe\Client;
use PagarMe\Exceptions\PagarMeException;

class PagarMe
{
    const EXCEPTION_ID_PGME_01 = 'PGME01';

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
     * @param $holder_name string Yoda
     * @param $number string 4242424242424242
     * @param $expiration_date string 1225
     * @param $cvv string 123
     * @param $user_id
     * @return ArrayObject
     */
    public static function createCreditCard($holder_name, $number, $expiration_date, $cvv, $user_id)
    {
        $card = null;
        $data = [
            'holder_name' => $holder_name,
            'number' => filter_var($number, FILTER_SANITIZE_NUMBER_INT),
            'expiration_date' => filter_var($expiration_date, FILTER_SANITIZE_NUMBER_INT),
            'cvv' => $cvv,
            'customer_id' => $user_id
        ];
        try {
            $card = self::initApi()->cards()->create($data);

        } catch (PagarMeException $e) {
            self::processException($e, $data);
        }

        return $card;
    }

    /**
     * @param PayableInterface|User $payable
     * @return string
     */
    public static function createCustomer(PayableInterface $payable)
    {
        if ($payable->pgm_customer_id) {
            return $payable->pgm_customer_id;
        }
        if (!$payable->document) throw new ResourceException('Favor preencher corretamente o documento (CPF ou CNPJ).');
        if (!$payable->birth_date) throw new ResourceException('Favor preencher corretamente a data de nascimento.');

        $phone_numbers = [];
        if ($payable->mobile) {
            $phone_numbers[] = '+55' . $payable->mobile;
        }
        if ($payable->telephone) {
            $phone_numbers[] = '+55' . $payable->telephone;
        }
        if (!count($phone_numbers)) {
            $phone_numbers[] = '+5521000000000';
        }

        $data = [
            'external_id' => $payable->id . '',
            'name' => $payable->name,
            'type' => 'individual',
            'country' => 'br',
            'email' => $payable->email,
            'documents' => [
                [
                    'type' => strlen($payable->document) === 11 ? 'cpf' : 'cnpj',
                    'number' => (string)$payable->document
                ]
            ],
            'phone_numbers' => $phone_numbers,
            'birthday' => Carbon::parse($payable->birth_date)->format('Y-m-d')
        ];


        try {
            $customer = self::initApi()->customers()->create($data);

            $payable->pgm_customer_id = $customer->id;
            $payable->saveOrException();

        } catch (PagarMeException $e) {
            self::processException($e, $data);
        }

        return $payable->pgm_customer_id;
    }

    /**
     * @param ReceivableInterface $receivable
     * @param $bank_code
     * @param $agencia
     * @param $agencia_dv
     * @param $conta
     * @param $conta_dv
     * @param $document_number
     * @param $legal_name
     * @param $type
     * @return ArrayObject|bool
     */
    public static function createBankAccount(ReceivableInterface $receivable, $bank_code, $agencia, $agencia_dv, $conta, $conta_dv, $document_number, $legal_name, $type)
    {
        if (!$bank_code) throw new ResourceException('Preencha o código do banco');
        if (!$agencia) throw new ResourceException('Preencha a agência');
//        if (!$agencia_dv) throw new ResourceException('Preencha o dígito verificador da agência');
        if (!$conta) throw new ResourceException('Preencha a conta');
//        if (!$conta_dv) throw new ResourceException('Preencha o dígito verificador da conta');
        if (!$document_number) throw new ResourceException('Preencha o número do documento CPF/CNPJ');
        if (!$legal_name) throw new ResourceException('Preencha o nome ou razão social');
        if (!$type) throw new ResourceException('Preencha o tipo de conta bancária');

        $data = [
            'bank_code' => $bank_code,
            'agencia' => $agencia,
            'conta' => $conta,
            'document_number' => $document_number,
            'legal_name' => $legal_name,
            'type' => $type,
        ];

        $agencia_dv ? $data['agencia_dv'] = $agencia_dv : null;
        $conta_dv ? $data['conta_dv'] = $conta_dv : null;

        try {
            $bankAccount = self::initApi()->bankAccounts()->create($data);

            self::createUpdateRecebedor($receivable, $bankAccount->id);

            return $bankAccount->id;

        } catch (PagarMeException $e) {
            self::processException($e, $data);
        }
        return false;
    }

    /**
     * @param ReceivableInterface|User $receivable
     * @param $bank_account_id
     * @return string
     */
    public static function createUpdateRecebedor(ReceivableInterface $receivable, $bank_account_id)
    {
        $data = [
            'anticipatable_volume_percentage' => '100',
            'automatic_anticipation_enabled' => 'true',
            'bank_account_id' => $bank_account_id,
            'transfer_day' => '5',
            'transfer_enabled' => 'true',
            'transfer_interval' => 'monthly',
            'metadata' => [
                'receivable_id' => $receivable->id,
                'receivable_name' => $receivable->name,
                'receivable' => get_class($receivable),
            ]
        ];

        try {

            if ($receivable->pgm_recipient_id) {
                $data['id'] = $receivable->pgm_recipient_id;
                $pgm_receivable = self::initApi()->recipients()->update($data);
            } else {
                $pgm_receivable = self::initApi()->recipients()->create($data);
            }
            $receivable->pgm_bank_account_id = $bank_account_id;
            $receivable->pgm_recipient_id = $pgm_receivable->id;
            $receivable->saveOrException();
            return $receivable->pgm_recipient_id;

        } catch (PagarMeException $e) {
            self::processException($e, $data);
        }
        return false;
    }

    /**
     * @param $id
     * @return ArrayObject|bool
     */
    public static function getCreditCard($id)
    {
        $data = ['id' => $id];
        try {
            return self::initApi()->cards()->get($data);
        } catch (PagarMeException $e) {
            self::processException($e, $data);
        }
        return false;
    }

    /**
     * @param Payment $payment
     * @return ArrayObject|bool
     */
    public static function cancelTransaction(Payment $payment)
    {
        $data = [
            'id' => $payment->gateway_token,
        ];

        try {
            return self::initApi()->transactions()->refund($data);

        } catch (PagarMeException $e) {
            self::processException($e, $data);
        }
        return false;
    }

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

            $gateway_token = $_POST['id'];
            $current_status = Str::upper($_POST['current_status']);
        } else {
            $gateway_token = $request['gateway_token'];
            $current_status = Str::upper($request['current_status']);
        }
        Sentry::capture('Webhook', $request);
//        $data = [
//            'gateway_token' => $gateway_token,
//            'current_status' => $current_status,
//        ];
        /** @var Payment $payment */
        $payment = Payment::query()
            ->where('gateway_token', $gateway_token)
            ->whereIn('gateway', [Payment::GATEWAY_PAGARME_CC, Payment::GATEWAY_PAGARME_BOLETO])
            ->get()->first();
        if (!$payment) {
            return;
//            Payment::throwNotFound(`Pagamento não encontrado - $gateway_token`);
        }

        $transactions = self::initApi()->transactions()->get([
            'id' => $payment->gateway_token
        ]);

        if ($transactions->authorized_amount) {
            $payment->value = $transactions->authorized_amount / 100;
            $payment->saveOrException();
        }
        if ($payment->status != $current_status) {
            $payment->changeStatusAndNotify($current_status);
        }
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

    /**
     * @param PayableInterface|User $payable
     * @return bool
     */
    public static function addressValid(PayableInterface $payable)
    {
        if (!$payable->address_street) throw new ResourceException('O endereço é obrigatório');
        if (!$payable->address_number) throw new ResourceException('O número do endereço é obrigatório');
        if (!$payable->address_state) throw new ResourceException('O estado do endereço é obrigatório');
        if (!$payable->address_city) throw new ResourceException('A cidade do endereço é obrigatória');
        if (!$payable->address_district) throw new ResourceException('O bairro do endereço é obrigatório');
        if (!$payable->address_zipcode) throw new ResourceException('O CEP do endereço é obrigatório');

        return true;
    }

    /**
     * @param Payment $payment
     * @param PayableInterface|User $payable
     * @return CreditCard
     */
    public static function getCreditCardBd(Payment $payment, PayableInterface $payable): CreditCard
    {
        /** @var CreditCard $card */
        $card = CreditCard::query()
            ->where('id', $payment->credit_card_id)
            ->where('payable_id', $payable->id)
            ->first();

        //Provavelmente o cartão foi excluído. Vamos pegar o default.
        if (!$card) {
            $card = CreditCard::whereDefault(1)->ofPayable($payable->id)->first();
            if (!$card) CreditCard::throwNotFound('Nenhum cartão encontrado para o cliente');
        }
        return $card;
    }

}
