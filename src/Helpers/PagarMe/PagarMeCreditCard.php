<?php

namespace Rockapps\RkLaravel\Helpers\PagarMe;


use PagarMe\Exceptions\PagarMeException;
use Rockapps\RkLaravel\Interfaces\PayableInterface;
use Rockapps\RkLaravel\Models\CreditCard;
use Rockapps\RkLaravel\Tests\Models\Customer;

class PagarMeCreditCard
{
    /**
     * @param $holder_name string Yoda
     * @param $number string 4242424242424242
     * @param $expiration_date string 1225
     * @param $cvv string 123
     * @param PayableInterface $payable
     * @return CreditCard
     */
    public static function create($holder_name, $number, $expiration_date, $cvv, PayableInterface $payable)
    {
        $card = null;
        $data = [
            'holder_name' => $holder_name,
            'number' => filter_var($number, FILTER_SANITIZE_NUMBER_INT),
            'expiration_date' => filter_var($expiration_date, FILTER_SANITIZE_NUMBER_INT),
            'cvv' => $cvv,
            'customer_id' => $payable->pgm_customer_id
        ];
        try {
            $pgm_card = PagarMe::initApi()->cards()->create($data);
            $card = new CreditCard([
                'pgm_card_id' => $pgm_card->id,
                'brand' => $pgm_card->brand,
                'last_digits' => $pgm_card->last_digits,
                'valid' => $pgm_card->valid,
                'holder_name' => $pgm_card->holder_name,
                'expiration_date' => $pgm_card->expiration_date,
                'default' => 1,
                'owner_id' => $payable->id,
                'owner_type' => get_class($payable),
            ]);
            $card->saveOrException();

        } catch (PagarMeException $e) {
            PagarMe::processException($e, $data);
        }

        return $card;
    }
}
