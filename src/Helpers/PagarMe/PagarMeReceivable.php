<?php

namespace Rockapps\RkLaravel\Helpers\PagarMe;


use PagarMe\Exceptions\PagarMeException;
use Rockapps\RkLaravel\Interfaces\PayableInterface;
use Rockapps\RkLaravel\Models\CreditCard;
use Rockapps\RkLaravel\Tests\Models\Customer;

class PagarMeReceivable
{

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
}
