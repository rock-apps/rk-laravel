<?php

namespace Rockapps\RkLaravel\Helpers\PagarMe;

use Carbon\Carbon;
use Exception;
use Illuminate\Support\Str;
use PagarMe\Exceptions\PagarMeException;
use Rockapps\RkLaravel\Constants\Constant;
use Rockapps\RkLaravel\Constants\Constants;
use Rockapps\RkLaravel\Constants\ParameterKeys;
use Rockapps\RkLaravel\Exceptions\IntegrationException;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Helpers\Sentry;
use Rockapps\RkLaravel\Interfaces\PayerInterface;
use Rockapps\RkLaravel\Models\Address;
use Rockapps\RkLaravel\Models\Company;
use Rockapps\RkLaravel\Models\Order;
use Rockapps\RkLaravel\Models\Parameter;
use Rockapps\RkLaravel\Models\Payment;
use Rockapps\RkLaravel\Models\ReceivableInterface;
use Rockapps\RkLaravel\Models\User;
use Rockapps\RkLaravel\Traits\Payer;
use Rockapps\RkLaravel\Traits\Receivable;

class PagarMeTransaction
{
    public $data = [];
    public $gateway = null;
    /** @var Payment */
    public $payment;
    /** @var Payer|PayerInterface */
    public $payer;

    /**
     * PagarMeTransaction constructor.
     * @param Payment $payment
     * @throws Exception
     */
    public function __construct(Payment $payment)
    {
        $this->payment = $payment;
        $this->data['metadata'] = [
            'payment_id' => $payment->id,
            'purchaseable_id' => $payment->purchaseable_id,
            'purchaseable_type' => $payment->purchaseable_type,
            'payer_id' => $payment->payer_id,
            'payer_type' => $payment->payer_type
        ];
        $this->data['amount'] = $payment->getValueAsInt();

        $payer = $payment->payer;
        $this->payer = $payer;
        $address = $payment->address;
        self::addressValid($address);

        $this->data['billing'] = [
            'name' => $payer->name,
            'address' => [
                'country' => 'br',
                'street' => $address->street,
                'street_number' => join(', ', [$payer->number, $payer->complement]),
                'state' => $address->state,
                'city' => $address->city,
                'neighborhood' => $address->district,
                'zipcode' => $address->zipcode,
            ]
        ];
        $this->data['customer'] = ['id' => PagarMeCustomer::save($payer)];

        $this->gateway = $payment->gateway;

        if ($this->gateway === Payment::GATEWAY_PAGARME_CC) {
            $this->data['payment_method'] = 'credit_card';
        } else
            if ($this->gateway === Payment::GATEWAY_PAGARME_BOLETO) {
                $this->data['payment_method'] = 'boleto';
            }
        $this->data['soft_descriptor'] = Parameter::getByKey(Constants::PGM_SOFT_DESCRIPTOR)->value;
    }


    /**
     * @param PayerInterface|User $address
     * @return bool
     */
    public static function addressValid(Address $address)
    {
        if (!$address->street) throw new ResourceException('O endereço é obrigatório');
        if (!$address->number) throw new ResourceException('O número do endereço é obrigatório');
        if (!$address->state) throw new ResourceException('O estado do endereço é obrigatório');
        if (!$address->city) throw new ResourceException('A cidade do endereço é obrigatória');
        if (!$address->district) throw new ResourceException('O bairro do endereço é obrigatório');
        if (!$address->zipcode) throw new ResourceException('O CEP do endereço é obrigatório');

        return true;
    }

    /**
     * @param Payment $payment
     * @return \ArrayObject|bool
     */
    public static function refundTransaction(Payment $payment)
    {
        $transaction = PagarMe::initApi()->transactions()->get([
            'id' => $payment->pgm_transaction_id,
        ]);
        if ($transaction->status === 'refunded') {
            return $transaction;
        }

        $data = [
            'id' => $payment->pgm_transaction_id,
        ];

        try {
            return PagarMe::initApi()->transactions()->refund($data);

        } catch (PagarMeException $e) {
            PagarMe::processException($e, $data);
        }
        return false;
    }

    public function chargeBoleto($boleto_expiration_date = null, $boleto_instructions = null)
    {
        $payment = $this->payment;
        $payer = $this->payer;

        if ($this->gateway !== Payment::GATEWAY_PAGARME_BOLETO) {
            throw new ResourceException('Não é possível realizar a cobrança neste gateway. Foi instanciado um gateway diferente.');
        }
        if (!$payer->can_pay_with_boleto) {
            throw new ResourceException('O cliente não pode realizar pagamentos por boleto.');
        }

        if ($boleto_expiration_date) $this->data['boleto_expiration_date'] = $boleto_expiration_date;
        if ($boleto_instructions) $this->data['boleto_instructions'] = $boleto_instructions;

        $this->setWebhook();

        try {
            $pme_transaction = PagarMe::initApi()->transactions()->create($this->data);
            Sentry::capture('boleto novo', $pme_transaction);
            $payment->pgm_transaction_id = $pme_transaction->id;
            $payment->status = $pme_transaction->status;
            $payment->boleto_barcode = $pme_transaction->boleto_barcode;
            $payment->boleto_url = $pme_transaction->boleto_url;
            $payment->boleto_expiration_date = Carbon::parse($pme_transaction->boleto_expiration_date)->format('Y-m-d H:i:s');
            $payment->save();

        } catch (PagarMeException $e) {
            PagarMe::processException($e, $this->data);
        }
        return $payment;
    }

    private function setWebhook()
    {
        if (!env('PAGARME_WEBHOOK', false)) {
            throw new IntegrationException('É necessário definir um webhook para transações assíncronas ou boleto.', []);
        }
        $this->data['postback_url'] = env('PAGARME_WEBHOOK');
    }

    public function chargeCC()
    {
        $payment = $this->payment;
        $payer = $this->payer;

        if ($this->gateway !== Payment::GATEWAY_PAGARME_CC) {
            throw new ResourceException('Não é possível realizar a cobrança neste gateway. Foi instanciado um gateway diferente.');
        }
        if (!$payer->can_pay_with_cc) {
            throw new ResourceException('O cliente não pode realizar pagamentos por cartão de crédito.');
        }
        if (!$payment->creditCard->pgm_card_id) {
            throw new ResourceException('Cartão não encontrado.');
        }

        $this->data['card_id'] = $payment->creditCard->pgm_card_id;

        $this->data['async'] = $payment->async;

        if ($payment->async) {
            $this->setWebhook();
        }

        try {
            $pgm_transaction = PagarMe::initApi()->transactions()->create($this->data);
            $payment = $this->payment;
            $payment->pgm_transaction_id = $pgm_transaction->id;
            $payment->apply(Str::upper($pgm_transaction->status));
            $payment->save();
            if (!$payment->async) {
                if (!$payment->isPaid()) {
                    throw new ResourceException('Seu pagamento não foi aceito.');
                }
            }
        } catch (PagarMeException $e) {
            PagarMe::processException($e, $this->data);
        }
        return $payment;
    }

    public function addItem(string $id, $title, $quantity = 1, $unit_price = null, $tangible = false)
    {
        $this->data['items'][] = [
            'id' => $id,
            'title' => $title,
            'unit_price' => $unit_price ? $unit_price : $this->payment->getValueAsInt(),
            'quantity' => $quantity,
            'tangible' => $tangible
        ];
    }

    /**
     * @param ReceivableInterface $receivable
     * @param array $data
     * @return array
     */
    public function setReceivable(ReceivableInterface $receivable): array
    {
        # TODO: Adicionar paramentro "PGM_PRINCIPAL_RECEBEDOR_ID" para que volte a funcionar, utilizado somente para modo split
        throw new ResourceException('Receivable não implementado/testado.');
        if (!$receivable->pgm_recipient_id) throw new ResourceException('O recebedor não possui conta bancária associada.');

        if ($receivable->pgm_receivable_tax) {
            $tax = $receivable->pgm_receivable_tax;
        } else {
            $tax = Parameter::getByKey(ParameterKeys::PGM_RECEIVABLE_DEFAULT_TAX)->value_float;
        }

        $this->data['split_rules'] = [
            [
                'recipient_id' => $receivable->pgm_recipient_id,
                'percentage' => $tax,
                'amount' => 1,
                'liable' => true,
                'charge_processing_fee' => Parameter::getByKey(ParameterKeys::PGM_PRINCIPAL_RECEBEDOR_ID)->value_bool,
            ],
            [
                'recipient_id' => Parameter::getByKey(ParameterKeys::PGM_MARKETPLACE_RECEBEDOR_ID)->value,
                'percentage' => 1 - $tax,
                'amount' => 1,
                'liable' => true,
                'charge_processing_fee' => Parameter::getByKey(ParameterKeys::PGM_MARKETPLACE_PAGA_TAXAS)->value_bool,
            ]
        ];
        return $data;
    }


}
