<?php

namespace Rockapps\RkLaravel\Helpers\PagarMe;


use Dingo\Api\Exception\ResourceException;
use PagarMe\Exceptions\PagarMeException;
use Rockapps\RkLaravel\Exceptions\IntegrationException;
use Rockapps\RkLaravel\Models\BankAccount;

class PagarMeReceiver
{

    /**
     * @param BankAccount $bankAccount
     * @param string $transfer_interval
     * @param bool $transfer_enabled
     * @param int $transfer_day
     * @param array $data
     * @return bool|BankAccount
     */
    public static function create(BankAccount $bankAccount, $transfer_interval = 'monthly', $transfer_enabled = true, $transfer_day = 5, $data = [])
    {
        if (!$bankAccount) throw new ResourceException('Preencha a conta bancária');
        if (!$transfer_interval) throw new ResourceException('Preencha o intervalo de transferência');
        if (!$transfer_day) throw new ResourceException('Preencha a data de transferência');
        if (!$transfer_enabled) throw new ResourceException('Preencha a a ativação de transferência');

        if (!env('PAGARME_WEBHOOK', false))
            throw new IntegrationException('É necessário definir um webhook para recebedor.');

        $data['bank_account_id'] = $bankAccount->pgm_bank_id;
        $data['transfer_day'] = $transfer_day; //'5',
        $data['transfer_enabled'] = $transfer_enabled; //'true',
        $data['transfer_interval'] = $transfer_interval; // daily, weekly, monthly
        $data['postback_url'] = env('PAGARME_WEBHOOK');
        $data['metadata'] = [
            'owner_id' => $bankAccount->owner_id,
            'owner_type' => $bankAccount->owner_type,
        ];


        try {

            if ($bankAccount->pgm_recipient_id) {
                $data['id'] = $bankAccount->pgm_recipient_id;
                $pgm_receivable = PagarMe::initApi()->recipients()->update($data);
            } else {
                $pgm_receivable = PagarMe::initApi()->recipients()->create($data);
            }

            $bankAccount->pgm_recipient_id = $pgm_receivable->id;
            $bankAccount->transfer_interval = $pgm_receivable->transfer_interval;
            $bankAccount->transfer_day = $pgm_receivable->transfer_day;
            $bankAccount->transfer_enabled = $pgm_receivable->transfer_enabled;
            $bankAccount->anticipatable_volume_percentage = $pgm_receivable->anticipatable_volume_percentage;
            $bankAccount->automatic_anticipation_enabled = $pgm_receivable->automatic_anticipation_enabled;
            $bankAccount->automatic_anticipation_type = $pgm_receivable->automatic_anticipation_type;
            $bankAccount->automatic_anticipation_days = $pgm_receivable->automatic_anticipation_days;
            $bankAccount->automatic_anticipation_1025_delay = $pgm_receivable->automatic_anticipation_1025_delay;

            $bankAccount->save();

            return $bankAccount;

        } catch (PagarMeException $e) {
            PagarMe::processException($e, $data);
        }
        return false;
    }

}
