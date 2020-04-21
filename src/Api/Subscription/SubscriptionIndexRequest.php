<?php

namespace App\Api\V1\Requests;

/**
 *
 * @queryParamaaa roles string Comma separated values with roles (eg: admin,assessor)
 */
class SubscriptionIndexRequest extends RequestBase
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
            'status' => 'sometimes',
            'start_at' => 'sometimes',
            'end_at' => 'sometimes',
            'user_id' => 'sometimes',
        ];
    }
}
