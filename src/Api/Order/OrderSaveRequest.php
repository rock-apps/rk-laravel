<?php

namespace App\Api\V1\Requests;

use App\Models\Order;

/**
 * @bodyParam $id int required
 * @bodyParam $user_id int required
 * @bodyParam $ordered_at Carbon required
 * @bodyParam $description string required
 * @bodyParam $type string required
 * @bodyParam $value string required
 * @bodyParam $priority string required
 * @bodyParam $channel string required
 * @bodyParam $price_mode string required
 * @bodyParam $biker_id int required
 * @bodyParam $status int required
 * @bodyParam $review_biker_rating int required
 * @bodyParam $review_biker_description int required
 * @bodyParam $review_user_rating int required
 * @bodyParam $review_user_description int required
 * @bodyParam $started_at Carbon required
 * @bodyParam $completed_at Carbon required
 * @bodyParam $reviewed_at Carbon required
 * @bodyParam $credit_card_id int required
 *
 */
class OrderSaveRequest extends RequestBase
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
//            'type' => 'required',
            'type_payment' => 'required',
            'credit_card_id' => 'sometimes',
            'order_traps' => 'required',
        ];
    }
}
