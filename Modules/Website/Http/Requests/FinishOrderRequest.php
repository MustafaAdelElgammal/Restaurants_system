<?php

namespace Modules\Website\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FinishOrderRequest extends FormRequest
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
            'user_address_id' => 'required_if:region_id,null',
            'area_id' => 'required_if:user_address_id,null',
            'street' => 'required_if:user_address_id,null',
            'main_phone' => 'required_if:user_address_id,null',
            'phone' => 'required_if:user_address_id,null',
            'payment_method_id' => 'required|numeric',
            'special_requests' => 'nullable',
            'order_time' => 'nullable',
            'order_date' => 'nullable',
        ];
    }
}
