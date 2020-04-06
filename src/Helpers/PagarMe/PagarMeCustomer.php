<?php

namespace Rockapps\RkLaravel\Helpers\PagarMe;


use Carbon\Carbon;
use Dingo\Api\Exception\ResourceException;
use PagarMe\Exceptions\PagarMeException;
use Rockapps\RkLaravel\Interfaces\PayableInterface;
use Rockapps\RkLaravel\Models\User;

class PagarMeCustomer
{

    /**
     * @param PayableInterface|User $payable
     * @return string
     */
    public static function save(PayableInterface $payable)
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
            $customer = PagarMe::initApi()->customers()->create($data);

            $payable->pgm_customer_id = $customer->id;
            $payable->saveOrException();

        } catch (PagarMeException $e) {
            PagarMe::processException($e, $data);
        }

        return $payable->pgm_customer_id;
    }
}
