<?php

namespace Modules\Website\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ClientReviewRequest extends FormRequest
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
            'branch_id' => 'required',
            'client_name' => 'required',
            'client_phone' => 'required',
            'cleanliness' => 'required',
            'service_speed' => 'required',
            'food_quality' => 'required',
            'hospitality' => 'required',
            //'worker_appearance' => 'required',
            //'place_design' => 'required',
            //'temperature' => 'required',
            'ordered_received' => 'required',
            'visit_count' => 'required',
            'friends_suggestion' => 'required'
        ];
    }
}
