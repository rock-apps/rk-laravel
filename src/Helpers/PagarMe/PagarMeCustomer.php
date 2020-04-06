<?php

namespace Rockapps\RkLaravel\Helpers\PagarMe;


use Carbon\Carbon;
use Dingo\Api\Exception\ResourceException;
use PagarMe\Exceptions\PagarMeException;
use Rockapps\RkLaravel\Interfaces\PayerInterface;
use Rockapps\RkLaravel\Models\User;

class PagarMeCustomer
{

    /**
     * @param PayerInterface|User $payer
     * @return string
     */
    public static function save(PayerInterface $payer)
    {
        if ($payer->pgm_customer_id) {
            return $payer->pgm_customer_id;
        }
        if (!$payer->document) throw new ResourceException('Favor preencher corretamente o documento (CPF ou CNPJ).');
        if (!$payer->birth_date) throw new ResourceException('Favor preencher corretamente a data de nascimento.');

        $phone_numbers = [];
        if ($payer->mobile) {
            $phone_numbers[] = '+55' . $payer->mobile;
        }
        if ($payer->telephone) {
            $phone_numbers[] = '+55' . $payer->telephone;
        }
        if (!count($phone_numbers)) {
            $phone_numbers[] = '+5521000000000';
        }

        $data = [
            'external_id' => $payer->id . '',
            'name' => $payer->name,
            'type' => 'individual',
            'country' => 'br',
            'email' => $payer->email,
            'documents' => [
                [
                    'type' => strlen($payer->document) === 11 ? 'cpf' : 'cnpj',
                    'number' => (string)$payer->document
                ]
            ],
            'phone_numbers' => $phone_numbers,
            'birthday' => Carbon::parse($payer->birth_date)->format('Y-m-d')
        ];

        try {
            $customer = PagarMe::initApi()->customers()->create($data);

            $payer->pgm_customer_id = $customer->id;
            $payer->saveOrException();

        } catch (PagarMeException $e) {
            PagarMe::processException($e, $data);
        }

        return $payer->pgm_customer_id;
    }
}
