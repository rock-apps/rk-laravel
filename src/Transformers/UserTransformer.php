<?php

namespace Rockapps\RkLaravel\Transformers;


use Rockapps\RkLaravel\Constants\Constants;
use Rockapps\RkLaravel\Models\Role;
use Rockapps\RkLaravel\Models\User;

class UserTransformer extends TransformerBase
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
            ###### REPLACE-TRANSFORMER-START ######
		'admin_comments' => $user->admin_comments,
		'birth_date' => (string) $user->birth_date,
		'can_pay_with_balance' => $user->can_pay_with_balance,
		'can_pay_with_bank' => $user->can_pay_with_bank,
		'can_pay_with_boleto' => $user->can_pay_with_boleto,
		'can_pay_with_cash' => $user->can_pay_with_cash,
		'can_pay_with_cc' => $user->can_pay_with_cc,
		'can_pay_with_pix' => $user->can_pay_with_pix,
		'created_at' => (string) $user->created_at,
		'description' => $user->description,
		'description_internal' => $user->description_internal,
		'document' => $user->document,
		'education' => $user->education,
		'email' => $user->email,
		'gender' => $user->gender,
		'handcap' => $user->handcap,
            'id' => $user->id,
            'invitation_code' => $user->invitation_code,
            'invited_by' => $user->invited_by,
            'is_support' => $user->is_support,
            'last_access_at' => (string)$user->last_access_at,
            'latitude' => $user->latitude,
            'longitude' => $user->longitude,
            'mobile' => $user->mobile,
            'name' => $user->name,
            'online_status' => $user->online_status,
            'password' => $user->password,
            'pgm_customer_id' => $user->pgm_customer_id,
            'photo' => $user->photo,
            'remember_token' => $user->remember_token,
            'reputation' => $user->reputation,
            'show_online_status' => $user->show_online_status,
            'signup_token' => $user->signup_token,
            'suspended' => $user->suspended,
            'telephone' => $user->telephone,
            'two_factor_token' => $user->two_factor_token,
            'updated_at' => (string)$user->updated_at,
            'username' => $user->username,
            'verification_token' => $user->verification_token,
            'verified' => $user->verified,
            'virtual_unit_balance' => $user->virtual_unit_balance,
            'medias' => $this->transformMedias($user),
            ###### REPLACE-TRANSFORMER-END ######
            'online_status' => (string)($user->show_online_status ? $user->online_status : User::ONLINE_STATUS_DISABLED),
        ];

        unset($return['password']);

        foreach (Role::all() as $role) {
            /** @var $role Role */
            $return['roles'][$role->name] = $user->hasRole($role->name);
        }

        $logged_user = \Auth::getUser();
        if ($logged_user && ($logged_user->id === $user->id || $logged_user->hasRole(Constants::ROLE_ADMIN))) {
            $return['show_online_status'] = $user->show_online_status;
            $return['virtual_unit_balance'] = (int)$user->virtual_unit_balance;
            $return['last_access_at'] = (string)$user->last_access_at;
        }

        return $return;
    }
}
