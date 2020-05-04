<?php

namespace Rockapps\RkLaravel\Transformers;

use League\Fractal\TransformerAbstract;
use Rockapps\RkLaravel\Models\BankAccount;

class BankAccountTransformer extends TransformerAbstract
{
    /**
     * A Fractal transformer.
     *
     * @param BankAccount $creditCard
     * @return array
     */
    public function transform(BankAccount $creditCard)
    {
        return [
            'id' => (int)$creditCard->id,
            'bank_code' => (string)$creditCard->bank_code,
            'agencia' => (string)$creditCard->agencia,
            'agencia_dv' => (string)$creditCard->agencia_dv,
            'conta' => (string)$creditCard->conta,
            'conta_dv' => (bool)$creditCard->conta_dv,
            'document_number' => (bool)$creditCard->document_number,
            'legal_name' => (bool)$creditCard->legal_name,
            'type' => (bool)$creditCard->type,
            'owner_type' => (bool)$creditCard->owner_type,
            'owner_id' => (bool)$creditCard->owner_id,
            'created_at' => (string)$creditCard->created_at,
            'updated_at' => (string)$creditCard->updated_at,
            'deleted_at' => isset($creditCard->deleted_at) ? (string)$creditCard->deleted_at : null,
        ];
    }
}
