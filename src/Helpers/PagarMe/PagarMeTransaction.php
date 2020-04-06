<?php
namespace Rockapps\RkLaravel\Helpers\PagarMe;

use App\Constants\Constant;
use App\Constants\ParameterKeys;
use Rockapps\RkLaravel\Exceptions\IntegrationException;
use App\Models\Company;
use App\Models\CreditCard;
use App\Models\Parameter;
use App\Models\PayableInterface;
use App\Models\Payment;
use App\Models\Order;
use App\Models\ReceivableInterface;
use App\Models\User;
use App\Traits\Payable;
use App\Traits\Receivable;
use Carbon\Carbon;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Illuminate\Support\Str;
use PagarMe\Exceptions\PagarMeException;

class PagarMeTransaction
{
    public $data = [];
    public $gateway = null;
    /** @var Payment */
    public $payment;
    /** @var Payable|PayableInterface */
    public $payable;

    public function __construct(Payment $payment)
    {
        $this->setPayment($payment);
        $this->gateway = $payment->gateway;

        if ($this->gateway === Payment::GATEWAY_PAGARME_CC) {
            $this->data['payment_method'] = 'credit_card';
        } else
            if ($this->gateway === Payment::GATEWAY_PAGARME_BOLETO) {
                $this->data['payment_method'] = 'boleto';
            }
        $this->data['soft_descriptor'] = Parameter::getByKey(ParameterKeys::PGM_SOFT_DESCRIPTOR)->value;
    }

    public function chargeBoleto($boleto_expiration_date = null, $boleto_instructions = null)
    {
        $payment = $this->payment;
        $payable = $this->payable;

        if ($this->gateway !== Payment::GATEWAY_PAGARME_BOLETO) {
            throw new ResourceException('Não é possível realizar a cobrança neste gateway. Foi instanciado um gateway diferente.');
        }
        if (!$payable->can_pay_with_bb) {
            throw new \App\Exceptions\ResourceException('O cliente não pode realizar pagamentos por boleto.');
        }

        if ($boleto_expiration_date) $this->data['boleto_expiration_date'] = $boleto_expiration_date;
        if ($boleto_instructions) $this->data['boleto_instructions'] = $boleto_instructions;

        $this->setWebhook();

        try {
            $pme_transaction = PagarMe::initApi()->transactions()->create($this->data);
            Sentry::capture('boleto novo', $pme_transaction);
            $payment->pgm_payment_id = $pme_transaction->id;
            $payment->status = $pme_transaction->status;
            $payment->boleto_barcode = $pme_transaction->boleto_barcode;
            $payment->boleto_url = $pme_transaction->boleto_url;
            $payment->boleto_expiration_date = Carbon::parse($pme_transaction->boleto_expiration_date)->format('Y-m-d H:i:s');
            $payment->saveOrException();

        } catch (PagarMeException $e) {
            PagarMe::processException($e, $this->data);
        }
        return $payment;
    }

    public function chargeCC(CreditCard $credit_card = null)
    {
        $payment = $this->payment;
        $payable = $this->payable;

        if ($this->gateway !== Payment::GATEWAY_PAGARME_CC) {
            throw new ResourceException('Não é possível realizar a cobrança neste gateway. Foi instanciado um gateway diferente.');
        }
        if (!$payable->can_pay_with_cc) {
            throw new \App\Exceptions\ResourceException('O cliente não pode realizar pagamentos por cartão de crédito.');
        }

        if (!$credit_card) {
            $credit_card = PagarMe::getCreditCardBd($payment, $payable);
        }
        if (!$credit_card->pgm_card_id) {
            throw new ResourceException('Castão de crédito não definido');
        }

        $this->data['card_id'] = $credit_card->pgm_card_id;
        $data['async'] = $payment->async;

        if ($payment->async) {
            $this->setWebhook();
        }

        try {
            $pme_transaction = PagarMe::initApi()->transactions()->create($this->data);
            $payment = $this->payment;
            $payment->pgm_payment_id = $pme_transaction->id;
            $payment->status = $pme_transaction->status;
            $payment->saveOrException();
            if (!$payment->async) {
                if ($payment->isPaid()) {
                    $payment->changeStatusToPaid();
                } else {
                    throw new ResourceException('Seu pagamento não foi aceito.');
                }
            }
        } catch (PagarMeException $e) {
            PagarMe::processException($e, $this->data);
        }
        return $payment;
    }

    private function setPayment(Payment $payment)
    {
        if (!$payment->payable_id || !$payment->payable_type) {
            throw new \App\Exceptions\ResourceException('Payable inválido!' . $payment->payable_id . '=' . $payment->payable_type);
        }

        $this->payment = $payment;
        $this->data['metadata'] = [
            'payment_id' => $payment->id,
            'relateable_id' => $payment->relateable_id,
            'relateable_type' => $payment->relateable_type,
            'payable_id' => $payment->payable_id,
            'payable_type' => $payment->payable_type
        ];
        $this->data['amount'] = $payment->getValueAsInt();

        $payable = $payment->payable;
        $this->payable = $payable;
        self::addressValid($payable);

        $this->data['billing'] = [
            'name' => $payable->name,
            'address' => [
                'country' => 'br',
                'street' => $payable->address_street,
                'street_number' => join(', ', [$payable->address_number, $payable->address_complement]),
                'state' => $payable->address_state,
                'city' => $payable->address_city,
                'neighborhood' => $payable->address_district,
                'zipcode' => $payable->address_zipcode,
            ]
        ];
        $this->data['customer'] = ['id' => PagarMe::createCustomer($payable)];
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

    private function setWebhook()
    {
        if (!env('PAGARME_WEBHOOK', false)) {
            throw new IntegrationException('É necessário definir um webhook para transações assíncronas ou boleto.', []);
        }
        $this->data['postback_url'] = env('PAGARME_WEBHOOK');
    }

    /**
     * @param Payment $payment
     * @return \ArrayObject|bool|ArrayObject
     */
    public static function cancelTransaction(Payment $payment)
    {
        $data = [
            'id' => $payment->pgm_payment_id,
        ];

        try {
            return PagarMe::initApi()->transactions()->refund($data);

        } catch (PagarMeException $e) {
            PagarMe::processException($e, $data);
        }
        return false;
    }


    /**
     * @param PayableInterface|User $payable
     * @return bool
     */
    public static function addressValid(PayableInterface $payable)
    {
        if (!$payable->address_street) throw new \Dingo\Api\Exception\ResourceException('O endereço é obrigatório');
        if (!$payable->address_number) throw new ResourceException('O número do endereço é obrigatório');
        if (!$payable->address_state) throw new ResourceException('O estado do endereço é obrigatório');
        if (!$payable->address_city) throw new ResourceException('A cidade do endereço é obrigatória');
        if (!$payable->address_district) throw new ResourceException('O bairro do endereço é obrigatório');
        if (!$payable->address_zipcode) throw new ResourceException('O CEP do endereço é obrigatório');

        return true;
    }


}
