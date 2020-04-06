<?php

namespace App\Transformers;

use App\Constants\ParameterKeys;
use App\Models\Role;
use App\Models\User;
use League\Fractal\TransformerAbstract;

class UserTransformer extends TransformerAbstract
{
    /**
     * A Fractal transformer.
     *
     * @param User $user
     * @return array
     */
    public function transform(User $user)
    {
        $return = [
            'id' => (int)$user->id,
            'value' => (int)$user->id,
            'fid' => 'USR-' . $user->id,
            'name' => (string)$user->name,
            'email' => (string)$user->email,
            'birth_date' => (string)$user->birth_date,
            'photo' => (string)$user->photo,
            'document' => (string)$user->document,
            'gender' => (string)$user->gender,
            'education_level' => (string)$user->education_level,
            'legal_responsible_name' => (string)$user->legal_responsible_name,
            'legal_responsible_document' => (string)$user->legal_responsible_document,
            'admin_comments' => (string)$user->admin_comments,
            'address_lng' => (string)$user->address_lng,
            'address_lat' => (string)$user->address_lat,
            'address_street' => (string)$user->address_street,
            'address_number' => (string)$user->address_number,
            'address_complement' => (string)$user->address_complement,
            'address_district' => (string)$user->address_district,
            'address_zipcode' => (string)$user->address_zipcode,
            'address_city' => (string)$user->address_city,
            'address_state' => (string)$user->address_state,
            'invitation_code' => (string)$user->invitation_code,
            'user_lng' => (float)$user->user_lng,
            'user_lat' => (float)$user->user_lat,
            'mobile' => (string)$user->mobile,
            'telephone' => (string)$user->telephone,
            'verified' => (int)$user->verified,
            'suspended' => (int)$user->suspended,
            'rating' => (float)$user->rating(),
            'created_at' => (string)$user->created_at,
            'updated_at' => (string)$user->updated_at,
            'deleted_at' => isset($user->deleted_at) ? (string)$user->deleted_at : null,
            'player' => $user->players,
        ];

//        foreach ($user->roles as $role) {
//            /** @var $role Role */
//            $return['roles'][] = $role->name;
//        }

        foreach (Role::all() as $role) {
            /** @var $role Role */
            $return['roles'][$role->name] = $user->hasRole($role->name);
        }

        $auth_user = \Auth::getUser(); // No signup o authuser ainda não existe e dispara um erro.

        if ($auth_user && ($auth_user->id === $user->id || $auth_user->hasRole(ParameterKeys::ROLE_ADMIN))) {
            $return['bank_code'] = $user->bank_code;
            $return['agencia'] = $user->agencia;
            $return['agencia_dv'] = $user->agencia_dv;
            $return['conta'] = $user->conta;
            $return['conta_dv'] = $user->conta_dv;
            $return['document_number'] = $user->document_number;
            $return['legal_name'] = $user->legal_name;
            $return['type'] = $user->type;
            $return['legal_responsible_document'] = $user->legal_responsible_document;
            $return['legal_responsible_name'] = $user->legal_responsible_name;
        }

        return $return;
    }
}
