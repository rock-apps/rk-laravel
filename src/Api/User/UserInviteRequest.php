<?php

namespace App\Api\V1\Requests;



/**
 * @bodyParam name string required Nome do convidado
 * @bodyParam email email required Email do convidado
 */
class UserInviteRequest extends RequestBase
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required',
            'email' => 'required|email',
        ];
    }
}
